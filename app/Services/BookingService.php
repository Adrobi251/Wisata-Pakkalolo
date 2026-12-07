<?php

namespace App\Services;

use App\Models\Booking;
use App\Models\BookingItem;
use App\Models\DailyQuota;
use App\Models\Facility;
use App\Models\Payment;
use App\Models\Setting;
use App\Models\TicketType;
use App\Models\User;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class BookingService
{
    /**
     * Buat booking baru dalam satu transaksi DB (anti double-booking).
     *
     * @param  array<string, mixed>  $data
     */
    public function create(array $data): Booking
    {
        return DB::transaction(function () use ($data) {
            $date = $data['visit_date'];

            // Kunci baris kuota tanggal agar booking bersamaan saling menunggu.
            $quota = DailyQuota::query()->where('date', $date)->lockForUpdate()->first();
            if (! $quota) {
                DailyQuota::create(['date' => $date]);
                $quota = DailyQuota::query()->where('date', $date)->lockForUpdate()->first();
            }

            $tickets = $this->collectQuantities($data['tickets'] ?? []);
            $facilities = $this->collectQuantities($data['facilities'] ?? []);

            if ($tickets->isEmpty() && $facilities->isEmpty()) {
                throw ValidationException::withMessages(['tickets' => 'Pilih minimal satu tiket atau fasilitas.']);
            }

            if ($quota->is_closed) {
                throw ValidationException::withMessages(['visit_date' => 'Kawasan ditutup pada tanggal tersebut.']);
            }

            $this->assertTicketsAvailable($date, $quota, $tickets);
            $this->assertFacilitiesAvailable($date, $facilities);

            $booking = Booking::create([
                'code' => $this->generateCode(),
                'user_id' => auth()->id(),
                'visit_date' => $date,
                'customer_name' => $data['customer_name'],
                'customer_phone' => $data['customer_phone'],
                'customer_email' => $data['customer_email'] ?? null,
                'total_amount' => 0,
                'status' => 'pending',
            ]);

            $total = 0;
            foreach ($tickets as $ticketTypeId => $quantity) {
                $type = TicketType::query()->findOrFail($ticketTypeId);
                BookingItem::create([
                    'booking_id' => $booking->id,
                    'item_type' => 'ticket',
                    'ticket_type_id' => $type->id,
                    'quantity' => $quantity,
                    'unit_price' => $type->price,
                    'subtotal' => $type->price * $quantity,
                ]);
                $total += $type->price * $quantity;
            }

            foreach ($facilities as $facilityId => $quantity) {
                $facility = Facility::query()->findOrFail($facilityId);
                BookingItem::create([
                    'booking_id' => $booking->id,
                    'item_type' => 'facility',
                    'facility_id' => $facility->id,
                    'quantity' => $quantity,
                    'unit_price' => $facility->price,
                    'subtotal' => $facility->price * $quantity,
                ]);
                $total += $facility->price * $quantity;
            }

            $booking->update(['total_amount' => $total]);

            return $booking->refresh();
        });
    }

    /**
     * Tandai pembayaran terverifikasi; booking menjadi paid.
     */
    public function verifyPayment(Payment $payment, User $verifier): void
    {
        DB::transaction(function () use ($payment, $verifier) {
            $payment = Payment::query()->whereKey($payment->id)->lockForUpdate()->firstOrFail();

            if ($payment->status === 'verified') {
                return; // sudah diverifikasi, tidak diulang
            }

            $payment->update([
                'status' => 'verified',
                'verified_by' => $verifier->id,
                'verified_at' => now(),
            ]);

            Booking::query()->whereKey($payment->booking_id)->lockForUpdate()->firstOrFail()
                ->update(['status' => 'paid']);
        });
    }

    /**
     * Tolak bukti pembayaran; booking tetap pending agar bisa unggah ulang.
     */
    public function rejectPayment(Payment $payment, User $verifier, ?string $note = null): void
    {
        $payment->update([
            'status' => 'rejected',
            'verified_by' => $verifier->id,
            'verified_at' => now(),
            'note' => $note,
        ]);
    }

    /**
     * Check-in tiket di gerbang: token valid, status paid, kunjungan hari ini.
     * Idempoten: tiket yang sudah check-in dikembalikan tanpa perubahan.
     */
    public function checkIn(string $payload, User $operator): Booking
    {
        return DB::transaction(function () use ($payload, $operator) {
            $booking = TicketToken::verify($payload);

            if (! $booking) {
                if (str_contains($payload, '|')) {
                    throw ValidationException::withMessages(['payload' => 'QR tidak valid.']);
                }

                $booking = Booking::query()->where('code', strtoupper(trim($payload)))->first();

                if (! $booking) {
                    throw ValidationException::withMessages(['payload' => 'Kode booking tidak ditemukan.']);
                }
            }

            $booking = Booking::query()->whereKey($booking->id)->lockForUpdate()->firstOrFail();

            if ($booking->status === 'checked_in') {
                return $booking;
            }

            if ($booking->status !== 'paid') {
                throw ValidationException::withMessages(['payload' => 'Booking belum dibayar (status: '.$booking->status.').']);
            }

            if (! $booking->visit_date->isToday()) {
                throw ValidationException::withMessages(['payload' => 'Tanggal kunjungan bukan hari ini ('.$booking->visit_date->isoFormat('D MMMM Y').').']);
            }

            $booking->update([
                'status' => 'checked_in',
                'checked_in_at' => now(),
                'checked_in_by' => $operator->id,
            ]);

            return $booking;
        });
    }

    /**
     * Pindahkan tanggal kunjungan booking lunas, maksimal sekali sebelum hari kunjungan.
     */
    public function reschedule(Booking $booking, string $date): Booking
    {
        return DB::transaction(function () use ($booking, $date) {
            $booking = Booking::query()->with('items')->whereKey($booking->id)->lockForUpdate()->firstOrFail();

            if ($booking->status !== 'paid') {
                throw ValidationException::withMessages(['visit_date' => 'Hanya booking yang sudah lunas yang dapat dijadwalkan ulang.']);
            }

            if ($booking->rescheduled_at) {
                throw ValidationException::withMessages(['visit_date' => 'Jadwal kunjungan hanya dapat diubah satu kali.']);
            }

            if (! $booking->visit_date->isFuture()) {
                throw ValidationException::withMessages(['visit_date' => 'Jadwal hanya dapat diubah sebelum tanggal kunjungan.']);
            }

            $window = (int) Setting::get('booking_window_days', '30');
            if ($date < now()->toDateString() || $date > now()->addDays($window)->toDateString()) {
                throw ValidationException::withMessages(['visit_date' => 'Tanggal baru di luar jendela pemesanan.']);
            }

            if ($date === $booking->visit_date->toDateString()) {
                throw ValidationException::withMessages(['visit_date' => 'Pilih tanggal yang berbeda dari jadwal saat ini.']);
            }

            $quota = DailyQuota::query()->where('date', $date)->lockForUpdate()->first();
            if (! $quota) {
                DailyQuota::create(['date' => $date]);
                $quota = DailyQuota::query()->where('date', $date)->lockForUpdate()->first();
            }

            if ($quota->is_closed) {
                throw ValidationException::withMessages(['visit_date' => 'Kawasan ditutup pada tanggal tersebut.']);
            }

            $tickets = $booking->items->where('item_type', 'ticket')
                ->groupBy('ticket_type_id')
                ->map(fn (Collection $items) => (int) $items->sum('quantity'));
            $facilities = $booking->items->where('item_type', 'facility')
                ->groupBy('facility_id')
                ->map(fn (Collection $items) => (int) $items->sum('quantity'));

            $this->assertTicketsAvailable($date, $quota, $tickets);
            $this->assertFacilitiesAvailable($date, $facilities);

            $booking->update([
                'visit_date' => $date,
                'rescheduled_at' => now(),
            ]);

            return $booking;
        });
    }

    /**
     * Validasi sisa kuota tiket harian (booking pending ikut mengurangi).
     *
     * @param  Collection<int, int>  $tickets
     */
    private function assertTicketsAvailable(string $date, DailyQuota $quota, Collection $tickets): void
    {
        if ($tickets->isEmpty()) {
            return;
        }

        $quotaValue = $quota->ticket_quota ?? (int) Setting::get('default_ticket_quota', '200');

        $used = (int) BookingItem::query()
            ->where('item_type', 'ticket')
            ->whereHas('booking', fn ($query) => $query
                ->where('visit_date', $date)
                ->whereIn('status', Booking::ACTIVE_STATUSES))
            ->sum('quantity');

        $requested = $tickets->sum();

        if ($used + $requested > $quotaValue) {
            throw ValidationException::withMessages([
                'tickets' => 'Sisa kuota tiket untuk tanggal tersebut tinggal '.max(0, $quotaValue - $used).'.',
            ]);
        }
    }

    /**
     * Validasi sisa unit fasilitas per tanggal.
     *
     * @param  Collection<int, int>  $facilities
     */
    private function assertFacilitiesAvailable(string $date, Collection $facilities): void
    {
        if ($facilities->isEmpty()) {
            return;
        }

        $rows = Facility::query()->whereIn('id', $facilities->keys())->lockForUpdate()->get()->keyBy('id');

        $used = BookingItem::query()
            ->selectRaw('facility_id, SUM(quantity) AS used')
            ->where('item_type', 'facility')
            ->whereIn('facility_id', $facilities->keys())
            ->whereHas('booking', fn ($query) => $query
                ->where('visit_date', $date)
                ->whereIn('status', Booking::ACTIVE_STATUSES))
            ->groupBy('facility_id')
            ->pluck('used', 'facility_id');

        foreach ($facilities as $facilityId => $quantity) {
            $facility = $rows->get($facilityId);

            if (! $facility || ! $facility->is_active) {
                throw ValidationException::withMessages(['facilities' => 'Fasilitas tidak tersedia.']);
            }

            $free = $facility->availableUnits() - (int) $used->get($facilityId, 0);

            if ($quantity > $free) {
                throw ValidationException::withMessages([
                    'facilities.'.$facilityId => $facility->name.': sisa unit tinggal '.max(0, $free).'.',
                ]);
            }
        }
    }

    /**
     * Bersihkan input kuantitas: kunci integer, nilai > 0.
     *
     * @param  array<mixed, mixed>  $raw
     * @return Collection<int, int>
     */
    private function collectQuantities(array $raw): Collection
    {
        return collect($raw)
            ->mapWithKeys(fn ($quantity, $id) => [(int) $id => (int) $quantity])
            ->filter(fn ($quantity) => $quantity > 0);
    }

    /**
     * Kode booking unik: PKL-YYYYMMDD-XXXXX (tanpa 0/O/1/I agar mudah diketik manual).
     */
    private function generateCode(): string
    {
        $alphabet = '23456789ABCDEFGHJKLMNPQRSTUVWXYZ';

        do {
            $suffix = '';
            for ($i = 0; $i < 5; $i++) {
                $suffix .= $alphabet[random_int(0, strlen($alphabet) - 1)];
            }
            $code = 'PKL-'.now()->format('Ymd').'-'.$suffix;
        } while (Booking::query()->where('code', $code)->exists());

        return $code;
    }
}
