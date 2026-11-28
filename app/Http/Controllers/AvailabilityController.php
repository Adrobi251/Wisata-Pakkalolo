<?php

namespace App\Http\Controllers;

use App\Models\Setting;
use App\Services\AvailabilityService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class AvailabilityController extends Controller
{
    /**
     * Ketersediaan tiket & fasilitas untuk satu tanggal kunjungan.
     */
    public function show(Request $request, AvailabilityService $availability): JsonResponse
    {
        $window = (int) Setting::get('booking_window_days', '30');

        $validated = $request->validate([
            'tanggal' => 'required|date|after_or_equal:today|before_or_equal:'.now()->addDays($window)->toDateString(),
        ]);

        return response()->json($availability->forDate($validated['tanggal']));
    }
}
