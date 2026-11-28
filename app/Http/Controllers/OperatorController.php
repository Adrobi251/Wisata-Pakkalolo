<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Facility;
use App\Models\User;
use App\Services\AvailabilityService;
use App\Services\BookingService;
use App\Services\TicketToken;
use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class OperatorController extends Controller
{
    /**
     * Halaman gerbang: pemindai QR, input manual, status fasilitas.
     */
    public function index(AvailabilityService $availability): View
    {
        return view('operator.index', [
            'status' => $availability->forDate(now()->toDateString()),
            'facilities' => Facility::query()->where('is_active', true)->orderBy('id')->get(),
            'verifyKey' => TicketToken::key(),
            'checkedInHariIni' => Booking::query()
                ->whereDate('visit_date', now()->toDateString())
                ->where('status', 'checked_in')
                ->count(),
        ]);
    }

    /**
     * Sinkronisasi antrean hasil scan offline; server memvalidasi ulang semua item.
     */
    public function scanSync(Request $request, BookingService $service): JsonResponse
    {
        $validated = $request->validate([
            'scans' => ['required', 'array', 'max:500'],
            'scans.*' => ['required', 'string'],
        ]);

        $results = [];

        foreach ($validated['scans'] as $payload) {
            $results[] = $this->process($payload, $service, $request->user());
        }

        return response()->json(['results' => $results]);
    }

    /**
     * Proses satu payload scan; dipakai ulang oleh scanSync.
     *
     * @return array<string, mixed>
     */
    private function process(string $payload, BookingService $service, User $user): array
    {
        try {
            $booking = $service->checkIn($payload, $user);

            return [
                'payload' => $payload,
                'status' => 'checked_in',
                'code' => $booking->code,
                'name' => $booking->customer_name,
            ];
        } catch (ValidationException $e) {
            return [
                'payload' => $payload,
                'status' => 'rejected',
                'message' => $e->errors()['payload'][0] ?? 'Tiket ditolak.',
            ];
        }
    }

    /**
     * Operator menandai jumlah unit fasilitas yang sedang diperbaiki.
     */
    public function updateFasilitas(Request $request, Facility $facility): RedirectResponse
    {
        $validated = $request->validate([
            'units_maintenance' => ['required', 'integer', 'min:0', 'max:'.$facility->total_units],
        ]);

        $facility->update($validated);

        return back()->with('status', $facility->name.': '.$validated['units_maintenance'].' unit ditandai perbaikan.');
    }
}
