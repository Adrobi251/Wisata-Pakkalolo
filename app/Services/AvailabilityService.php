<?php

namespace App\Services;

use App\Models\Booking;
use App\Models\BookingItem;
use App\Models\DailyQuota;
use App\Models\Facility;
use App\Models\Setting;
use App\Models\TicketType;
use Illuminate\Support\Collection;

class AvailabilityService
{
    /**
     * Hitung ketersediaan tiket dan fasilitas untuk satu tanggal kunjungan.
     *
     * @return array<string, mixed>
     */
    public function forDate(string $date): array
    {
        $quota = DailyQuota::query()->where('date', $date)->first();

        $ticketQuota = $quota?->ticket_quota ?? (int) Setting::get('default_ticket_quota', '200');

        $ticketsUsed = $this->usedQuantities($date, 'ticket', 'ticket_type_id');
        $facilitiesUsed = $this->usedQuantities($date, 'facility', 'facility_id');

        return [
            'date' => $date,
            'is_open' => ! ($quota?->is_closed ?? false),
            'close_note' => $quota?->close_note,
            'ticket_quota' => $ticketQuota,
            'ticket_remaining' => max(0, $ticketQuota - $ticketsUsed->sum()),
            'ticket_types' => TicketType::query()->where('is_active', true)->orderBy('id')->get()
                ->map(fn (TicketType $type) => [
                    'id' => $type->id,
                    'name' => $type->name,
                    'price' => $type->price,
                    'used' => (int) $ticketsUsed->get($type->id, 0),
                ]),
            'facilities' => Facility::query()->where('is_active', true)->orderBy('id')->get()
                ->map(fn (Facility $facility) => [
                    'id' => $facility->id,
                    'name' => $facility->name,
                    'type' => $facility->type,
                    'price' => $facility->price,
                    'capacity' => $facility->capacity,
                    'used' => (int) $facilitiesUsed->get($facility->id, 0),
                    'remaining' => $facility->availableUnits() - (int) $facilitiesUsed->get($facility->id, 0),
                ]),
        ];
    }

    /**
     * Total quantity item yang dipesan pada satu tanggal, dikelompokkan per target.
     */
    private function usedQuantities(string $date, string $itemType, string $groupBy): Collection
    {
        return BookingItem::query()
            ->selectRaw("{$groupBy}, SUM(quantity) AS used")
            ->where('item_type', $itemType)
            ->whereHas('booking', fn ($query) => $query
                ->where('visit_date', $date)
                ->whereIn('status', Booking::ACTIVE_STATUSES))
            ->groupBy($groupBy)
            ->pluck('used', $groupBy);
    }
}
