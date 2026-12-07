<?php

namespace Tests\Feature;

use App\Models\Booking;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AccountTest extends TestCase
{
    use RefreshDatabase;

    public function test_guests_are_redirected_to_login(): void
    {
        $this->get('/akun')->assertRedirect(route('login'));
    }

    public function test_customers_only_see_their_own_bookings(): void
    {
        $customer = User::factory()->customer()->create();
        $otherCustomer = User::factory()->customer()->create();

        $ownBooking = Booking::factory()->create([
            'user_id' => $customer->id,
            'customer_name' => 'Pemilik Akun',
        ]);
        $otherBooking = Booking::factory()->create([
            'user_id' => $otherCustomer->id,
            'customer_name' => 'Akun Lain',
        ]);

        $this->actingAs($customer)
            ->get('/akun')
            ->assertOk()
            ->assertSee($ownBooking->code)
            ->assertDontSee($otherBooking->code);
    }

    public function test_admins_cannot_open_the_customer_account_page(): void
    {
        $this->actingAs(User::factory()->admin()->create())
            ->get('/akun')
            ->assertForbidden();
    }
}
