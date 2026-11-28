<?php

namespace Tests\Feature;

use App\Models\Booking;
use App\Models\User;
use App\Notifications\BookingReminder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;
use NotificationChannels\WebPush\PushSubscription;
use NotificationChannels\WebPush\WebPushChannel;
use Tests\TestCase;

class PushReminderTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Pengguna terdaftar bisa menyimpan subscription push.
     */
    public function test_subscribe_saves_subscription(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        $this->postJson('/push/subscribe', [
            'endpoint' => 'https://fcm.googleapis.com/fcm/send/test-endpoint',
            'keys' => ['p256dh' => 'key-p256dh', 'auth' => 'key-auth'],
        ])->assertOk();

        $this->assertDatabaseHas('push_subscriptions', [
            'endpoint' => 'https://fcm.googleapis.com/fcm/send/test-endpoint',
            'public_key' => 'key-p256dh',
            'auth_token' => 'key-auth',
            'subscribable_id' => $user->id,
            'subscribable_type' => User::class,
        ]);
    }

    /**
     * Subscription hanya untuk pengguna terdaftar.
     */
    public function test_subscribe_requires_auth(): void
    {
        $this->postJson('/push/subscribe', [
            'endpoint' => 'https://fcm.googleapis.com/fcm/send/test-endpoint',
            'keys' => ['p256dh' => 'key', 'auth' => 'auth'],
        ])->assertUnauthorized();
    }

    /**
     * Subscription bisa dihapus berdasarkan endpoint.
     */
    public function test_unsubscribe_removes_subscription(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        $endpoint = 'https://fcm.googleapis.com/fcm/send/test-endpoint';

        $this->postJson('/push/subscribe', [
            'endpoint' => $endpoint,
            'keys' => ['p256dh' => 'key', 'auth' => 'auth'],
        ])->assertOk();

        $this->postJson('/push/unsubscribe', ['endpoint' => $endpoint])->assertOk();

        $this->assertDatabaseMissing('push_subscriptions', ['endpoint' => $endpoint]);
    }

    /**
     * Command H-1 mengirim pengingat ke booking besok yang punya akun.
     */
    public function test_remind_sends_to_tomorrow_bookings(): void
    {
        Notification::fake();

        $user = User::factory()->create();

        $paid = Booking::factory()->for($user)->create(['status' => 'paid', 'visit_date' => now()->addDay()->toDateString()]);
        $pending = Booking::factory()->for($user)->create(['status' => 'pending', 'visit_date' => now()->addDay()->toDateString()]);
        Booking::factory()->for($user)->create(['status' => 'paid', 'visit_date' => now()->toDateString()]); // bukan H-1
        Booking::factory()->create(['status' => 'paid', 'visit_date' => now()->addDay()->toDateString()]); // tamu tanpa akun

        $this->artisan('bookings:remind')->assertSuccessful();

        Notification::assertSentToTimes($user, BookingReminder::class, 2);
        Notification::assertSentTo($user, BookingReminder::class, function (BookingReminder $notification) use ($paid, $user) {
            return $notification->booking->id === $paid->id
                && $notification->via($user) === [WebPushChannel::class];
        });
    }

    /**
     * Payload notifikasi memuat judul, isi, dan tautan e-ticket.
     */
    public function test_reminder_payload(): void
    {
        $booking = Booking::factory()->for(User::factory()->create())->create([
            'status' => 'paid',
            'visit_date' => now()->addDay()->toDateString(),
        ]);

        $message = (new BookingReminder($booking))->toWebPush($booking->user, new PushSubscription);

        $payload = $message->toArray();

        $this->assertStringContainsString($booking->code, $payload['title']);
        $this->assertNotEmpty($payload['body']);
        $this->assertSame(route('ticket.show', $booking), $payload['data']['url']);
    }
}
