<?php

namespace App\Services;

use App\Models\Booking;

class TicketToken
{
    /**
     * Kunci derived untuk tanda tangan QR; aman dibagikan ke browser operator (bukan APP_KEY).
     */
    public static function key(): string
    {
        return hash_hmac('sha256', 'operator-verify', (string) config('app.key'));
    }

    /**
     * Isi QR e-ticket: kode|tanggal|HMAC.
     */
    public static function forBooking(Booking $booking): string
    {
        $payload = $booking->code.'|'.$booking->visit_date->toDateString();

        return $payload.'|'.self::sign($payload);
    }

    /**
     * Tanda tangan HMAC untuk satu payload.
     */
    public static function sign(string $payload): string
    {
        return hash_hmac('sha256', $payload, self::key());
    }

    /**
     * Verifikasi payload QR lalu ambil booking-nya; null bila tidak valid.
     */
    public static function verify(string $payload): ?Booking
    {
        $parts = explode('|', $payload);

        if (count($parts) !== 3) {
            return null;
        }

        [$code, $date, $token] = $parts;

        if (! hash_equals(self::sign($code.'|'.$date), $token)) {
            return null;
        }

        return Booking::query()->where('code', $code)->where('visit_date', $date)->first();
    }
}
