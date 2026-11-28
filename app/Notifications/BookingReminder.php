<?php

namespace App\Notifications;

use App\Models\Booking;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use NotificationChannels\WebPush\WebPushChannel;
use NotificationChannels\WebPush\WebPushMessage;

class BookingReminder extends Notification
{
    use Queueable;

    public function __construct(public Booking $booking)
    {
        //
    }

    /**
     * Pengingat hanya dikirim via webpush.
     *
     * @return array<int, class-string>
     */
    public function via(object $notifiable): array
    {
        return [WebPushChannel::class];
    }

    public function toWebPush(object $notifiable, mixed $subscription): WebPushMessage
    {
        return (new WebPushMessage)
            ->title('Kunjungan besok: '.$this->booking->code)
            ->body('Jangan lupa kunjungan ke Wisata Pakkalolo besok. Tunjukkan e-ticket Anda di gerbang.')
            ->icon('/icons/icon-192.png')
            ->data(['url' => route('ticket.show', $this->booking)]);
    }
}
