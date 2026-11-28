<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\BookingItem;
use App\Models\DailyQuota;
use App\Models\Setting;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class QuotaController extends Controller
{
    /**
     * Kalender kuota: 14 hari ke depan dengan terpakai, override, dan status tutup.
     */
    public function index(): View
    {
        $dates = collect(range(0, 13))->map(fn ($i) => now()->addDays($i)->format('Y-m-d'));

        $quotas = DailyQuota::query()->whereIn('date', $dates)->get()->keyBy(fn (DailyQuota $quota) => $quota->date->format('Y-m-d'));

        $used = BookingItem::query()
            ->selectRaw('DATE(bookings.visit_date) AS visit_date, SUM(booking_items.quantity) AS used')
            ->join('bookings', 'bookings.id', '=', 'booking_items.booking_id')
            ->where('booking_items.item_type', 'ticket')
            ->whereIn('bookings.status', Booking::ACTIVE_STATUSES)
            ->whereRaw('DATE(bookings.visit_date) BETWEEN ? AND ?', [$dates->first(), $dates->last()])
            ->groupBy('visit_date')
            ->pluck('used', 'visit_date');

        $default = (int) Setting::get('default_ticket_quota', '200');

        $rows = $dates->map(fn (string $date) => [
            'date' => $date,
            'quota' => $quotas->get($date)?->ticket_quota,
            'used' => (int) $used->get($date, 0),
            'is_closed' => (bool) $quotas->get($date)?->is_closed,
            'close_note' => $quotas->get($date)?->close_note,
        ]);

        return view('admin.kuota', ['rows' => $rows, 'default' => $default]);
    }

    /**
     * Simpan kuota/status tutup untuk satu tanggal.
     */
    public function update(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'date' => ['required', 'date'],
            'ticket_quota' => ['nullable', 'integer', 'min:0'],
            'is_closed' => ['nullable', 'boolean'],
            'close_note' => ['nullable', 'string', 'max:255'],
        ]);

        DailyQuota::updateOrCreate(
            ['date' => $validated['date']],
            [
                'ticket_quota' => $validated['ticket_quota'] ?? null,
                'is_closed' => $request->boolean('is_closed'),
                'close_note' => $validated['close_note'] ?? null,
            ],
        );

        return back()->with('status', 'Kuota '.$validated['date'].' disimpan.');
    }
}
