<?php

namespace Tests\Feature;

use App\Models\DailyQuota;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminQuotaTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Admin menetapkan kuota khusus untuk satu tanggal.
     */
    public function test_sets_custom_quota_for_a_date(): void
    {
        $this->seed(DatabaseSeeder::class);
        $this->actingAs(User::factory()->admin()->create());

        $date = now()->addDays(5)->toDateString();

        $this->post('/admin/kuota', ['date' => $date, 'ticket_quota' => 50])->assertRedirect();

        $this->assertDatabaseHas('daily_quotas', ['date' => $date, 'ticket_quota' => 50]);

        $this->getJson("/api/ketersediaan?tanggal={$date}")
            ->assertOk()
            ->assertJsonPath('ticket_quota', 50);
    }

    /**
     * Admin menutup tanggal dengan catatan; ketersediaan terkunci.
     */
    public function test_closes_a_date(): void
    {
        $this->seed(DatabaseSeeder::class);
        $this->actingAs(User::factory()->admin()->create());

        $date = now()->addDays(5)->toDateString();

        $this->post('/admin/kuota', ['date' => $date, 'is_closed' => '1', 'close_note' => 'Hujan deras'])
            ->assertRedirect();

        $this->assertDatabaseHas('daily_quotas', ['date' => $date, 'is_closed' => true, 'close_note' => 'Hujan deras']);

        $this->getJson("/api/ketersediaan?tanggal={$date}")
            ->assertOk()
            ->assertJsonPath('is_open', false);
    }

    /**
     * Halaman kalender kuota menampilkan 14 hari ke depan.
     */
    public function test_quota_page_lists_upcoming_dates(): void
    {
        $this->seed(DatabaseSeeder::class);
        $this->actingAs(User::factory()->admin()->create());

        DailyQuota::create(['date' => now()->addDays(3)->toDateString(), 'ticket_quota' => 75]);

        $this->get('/admin/kuota')
            ->assertOk()
            ->assertSee(now()->addDays(3)->toDateString())
            ->assertSee(now()->addDays(13)->toDateString());
    }
}
