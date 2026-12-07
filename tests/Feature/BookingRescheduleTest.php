<?php

namespace Tests\Feature;

use App\Models\Booking;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BookingRescheduleTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->freezeTime();
    }

    protected function tearDown(): void
    {
        $this->travelBack();

        parent::tearDown();
    }

    /**
     * Pemilik melihat formulir perubahan jadwal pada tiket lunas.
     */
    public function test_owner_sees_reschedule_form_on_paid_ticket(): void
    {
        $owner = User::factory()->customer()->create();
        $booking = Booking::factory()->paid()->create([
            'user_id' => $owner->id,
            'visit_date' => now()->addDays(3)->toDateString(),
        ]);

        $this->actingAs($owner)
            ->get("/ticket/{$booking->code}")
            ->assertOk()
            ->assertSee('Ubah Jadwal Kunjungan');
    }

    /**
     * Pemilik booking lunas bisa memindahkan tanggal kunjungan satu kali.
     */
    public function test_owner_can_reschedule_paid_booking_once(): void
    {
        $owner = User::factory()->customer()->create();
        $oldDate = now()->addDays(3)->toDateString();
        $newDate = now()->addDays(5)->toDateString();

        $booking = Booking::factory()->paid()->create([
            'user_id' => $owner->id,
            'visit_date' => $oldDate,
        ]);

        $this->actingAs($owner)
            ->post("/ticket/{$booking->code}/jadwal-ulang", ['visit_date' => $newDate])
            ->assertRedirect(route('ticket.show', $booking))
            ->assertSessionHas('status', 'Jadwal kunjungan berhasil diubah.');

        $booking->refresh();

        $this->assertSame($newDate, $booking->visit_date->toDateString());
        $this->assertNotNull($booking->rescheduled_at);
    }

    /**
     * Perubahan kedua ditolak dan pesan aturannya sampai ke pengguna.
     */
    public function test_second_reschedule_is_rejected_with_message(): void
    {
        $owner = User::factory()->customer()->create();
        $oldDate = now()->addDays(3)->toDateString();

        $booking = Booking::factory()->paid()->create([
            'user_id' => $owner->id,
            'visit_date' => $oldDate,
            'rescheduled_at' => now()->subDay(),
        ]);

        $this->actingAs($owner)
            ->post("/ticket/{$booking->code}/jadwal-ulang", ['visit_date' => now()->addDays(5)->toDateString()])
            ->assertSessionHasErrors(['visit_date' => 'Jadwal kunjungan hanya dapat diubah satu kali.']);

        $this->assertSame($oldDate, $booking->refresh()->visit_date->toDateString());
    }

    /**
     * Tanggal kosong ditolak validasi dan jadwal tidak berubah.
     */
    public function test_reschedule_requires_visit_date(): void
    {
        $owner = User::factory()->customer()->create();
        $oldDate = now()->addDays(3)->toDateString();

        $booking = Booking::factory()->paid()->create([
            'user_id' => $owner->id,
            'visit_date' => $oldDate,
        ]);

        $this->actingAs($owner)
            ->post("/ticket/{$booking->code}/jadwal-ulang")
            ->assertSessionHasErrors('visit_date');

        $this->assertSame($oldDate, $booking->refresh()->visit_date->toDateString());
    }

    /**
     * Tamu diarahkan ke login dan jadwal tidak berubah.
     */
    public function test_guest_cannot_reschedule_booking(): void
    {
        $oldDate = now()->addDays(3)->toDateString();
        $booking = Booking::factory()->paid()->create([
            'user_id' => User::factory()->customer()->create()->id,
            'visit_date' => $oldDate,
        ]);

        $this->post("/ticket/{$booking->code}/jadwal-ulang", ['visit_date' => now()->addDays(5)->toDateString()])
            ->assertRedirect(route('login'));

        $this->assertSame($oldDate, $booking->refresh()->visit_date->toDateString());
    }

    /**
     * Wisatawan lain tidak bisa mengubah jadwal booking orang lain.
     */
    public function test_non_owner_cannot_reschedule_booking(): void
    {
        $oldDate = now()->addDays(3)->toDateString();
        $booking = Booking::factory()->paid()->create([
            'user_id' => User::factory()->customer()->create()->id,
            'visit_date' => $oldDate,
        ]);

        $this->actingAs(User::factory()->customer()->create())
            ->post("/ticket/{$booking->code}/jadwal-ulang", ['visit_date' => now()->addDays(5)->toDateString()])
            ->assertForbidden();

        $this->assertSame($oldDate, $booking->refresh()->visit_date->toDateString());
    }

    /**
     * Formulir perubahan jadwal tidak terlihat oleh bukan pemilik.
     */
    public function test_ticket_page_hides_reschedule_form_from_non_owner(): void
    {
        $booking = Booking::factory()->paid()->create([
            'user_id' => User::factory()->customer()->create()->id,
            'visit_date' => now()->addDays(3)->toDateString(),
        ]);

        $this->actingAs(User::factory()->customer()->create())
            ->get("/ticket/{$booking->code}")
            ->assertOk()
            ->assertDontSee('Ubah Jadwal Kunjungan');
    }
}
