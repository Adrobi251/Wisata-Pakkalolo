<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminUserTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Admin dapat melihat halaman daftar pengguna terurut berdasarkan peran dan nama.
     */
    public function test_admin_can_view_users_page_ordered_by_role_and_name(): void
    {
        $admin = User::factory()->admin()->create(['name' => 'Zaki Admin']);
        User::factory()->customer()->create(['name' => 'Budi Wisatawan']);
        User::factory()->operator()->create(['name' => 'Andi Operator']);

        $this->actingAs($admin)
            ->get('/admin/pengguna')
            ->assertOk()
            ->assertSeeInOrder(['Zaki Admin', 'Andi Operator', 'Budi Wisatawan']);
    }

    /**
     * Admin dapat membuat akun operator baru.
     */
    public function test_admin_creates_operator_account(): void
    {
        $this->actingAs(User::factory()->admin()->create());

        $this->post('/admin/pengguna', [
            'name' => 'Operator Bua',
            'email' => 'operator.bua@pakkalolo.test',
            'phone' => '0812345678',
            'role' => 'operator',
            'password' => 'rahasia123',
            'password_confirmation' => 'rahasia123',
        ])->assertRedirect();

        $this->assertDatabaseHas('users', [
            'email' => 'operator.bua@pakkalolo.test',
            'role' => 'operator',
            'phone' => '0812345678',
        ]);
    }

    /**
     * Peran tidak boleh diisi nilai di luar admin/operator saat pembuatan.
     */
    public function test_store_rejects_invalid_role(): void
    {
        $this->actingAs(User::factory()->admin()->create());

        $this->post('/admin/pengguna', [
            'name' => 'Coba',
            'email' => 'coba@pakkalolo.test',
            'role' => 'customer',
            'password' => 'rahasia123',
            'password_confirmation' => 'rahasia123',
        ])->assertSessionHasErrors('role');
    }

    /**
     * Update akun tanpa sandi baru tidak mengubah sandi lama.
     */
    public function test_update_without_password_keeps_existing_hash(): void
    {
        $this->actingAs(User::factory()->admin()->create());
        $operator = User::factory()->operator()->create(['name' => 'Lama']);
        $oldHash = $operator->password;

        $this->post("/admin/pengguna/{$operator->id}", [
            'name' => 'Nama Baru',
            'email' => $operator->email,
            'role' => 'operator',
        ])->assertRedirect();

        $operator->refresh();

        $this->assertSame('Nama Baru', $operator->name);
        $this->assertSame($oldHash, $operator->password);
    }

    /**
     * Update dengan sandi baru mengganti hash sandi.
     */
    public function test_update_with_password_changes_hash(): void
    {
        $this->actingAs(User::factory()->admin()->create());
        $operator = User::factory()->operator()->create();
        $oldHash = $operator->password;

        $this->post("/admin/pengguna/{$operator->id}", [
            'name' => $operator->name,
            'email' => $operator->email,
            'role' => 'operator',
            'password' => 'sandibaru123',
            'password_confirmation' => 'sandibaru123',
        ])->assertRedirect();

        $this->assertNotSame($oldHash, $operator->refresh()->password);
    }

    /**
     * Admin tidak dapat menurunkan perannya sendiri (mencegah terkunci).
     */
    public function test_admin_cannot_demote_self(): void
    {
        $admin = User::factory()->admin()->create();
        $this->actingAs($admin);

        $this->post("/admin/pengguna/{$admin->id}", [
            'name' => $admin->name,
            'email' => $admin->email,
            'role' => 'operator',
        ])->assertSessionHasErrors('role');

        $this->assertSame('admin', $admin->refresh()->role);
    }

    /**
     * Admin tidak dapat menghapus akunnya sendiri.
     */
    public function test_admin_cannot_delete_self(): void
    {
        $admin = User::factory()->admin()->create();
        $this->actingAs($admin);

        $this->post("/admin/pengguna/{$admin->id}/hapus")->assertSessionHasErrors('hapus');

        $this->assertDatabaseHas('users', ['id' => $admin->id]);
    }

    /**
     * Admin dapat menghapus akun lain.
     */
    public function test_admin_deletes_other_account(): void
    {
        $this->actingAs(User::factory()->admin()->create());
        $operator = User::factory()->operator()->create();

        $this->post("/admin/pengguna/{$operator->id}/hapus")->assertRedirect();

        $this->assertDatabaseMissing('users', ['id' => $operator->id]);
    }

    /**
     * Operator tidak boleh mengakses manajemen akun (hanya admin).
     */
    public function test_operator_cannot_access_user_management(): void
    {
        $this->actingAs(User::factory()->operator()->create());

        $this->get('/admin/pengguna')->assertForbidden();
    }

    /**
     * Registrasi publik selalu menghasilkan akun wisatawan (customer).
     */
    public function test_public_registration_creates_customer(): void
    {
        $this->post('/register', [
            'name' => 'Wisatawan Baru',
            'email' => 'wisatawan@pakkalolo.test',
            'password' => 'rahasia123',
            'password_confirmation' => 'rahasia123',
        ])->assertRedirect();

        $this->assertDatabaseHas('users', [
            'email' => 'wisatawan@pakkalolo.test',
            'role' => 'customer',
        ]);
    }
}
