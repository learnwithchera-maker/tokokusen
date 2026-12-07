<?php

namespace Tests\Feature;

use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthAndNavigationTest extends TestCase
{
    use RefreshDatabase;

    public function test_public_customer_pages_load_in_bahasa_indonesia(): void
    {
        $this->seed(DatabaseSeeder::class);

        $this->get('/')
            ->assertOk()
            ->assertSee('Katalog Desain Kusen')
            ->assertSee('Kusen Pintu Minimalis');

        $this->get('/katalog')
            ->assertOk()
            ->assertSee('Pesan Desain Ini');

        $this->get('/pesan-kusen')
            ->assertOk()
            ->assertSee('Pesan Kusen Custom')
            ->assertSee('Kirim Pesanan ke WhatsApp');

        $this->get('/cek-status?kode=KSN-261110-M2PCD')
            ->assertOk()
            ->assertSee('KSN-261110-M2PCD')
            ->assertSee('Proses Pemotongan');

        $this->get('/panduan')
            ->assertOk()
            ->assertSee('Panduan Pemesanan Kusen');
    }

    public function test_customer_can_register_login_and_logout(): void
    {
        $registerResponse = $this->post('/daftar', [
            'name' => 'Raya Fauziyyah',
            'email' => 'raya@example.test',
            'phone' => '0812-9988-7766',
            'address' => 'Subang',
            'password' => 'rahasia123',
            'password_confirmation' => 'rahasia123',
        ]);

        $registerResponse->assertRedirect('/katalog');
        $this->assertAuthenticated();
        $this->assertDatabaseHas('users', [
            'email' => 'raya@example.test',
            'role' => 'pelanggan',
        ]);

        $this->post('/keluar')->assertRedirect('/katalog');
        $this->assertGuest();

        $this->post('/masuk', [
            'email' => 'raya@example.test',
            'password' => 'rahasia123',
        ])->assertRedirect('/katalog');
        $this->assertAuthenticated();
    }

    public function test_admin_routes_are_protected_and_accessible_to_admin(): void
    {
        $this->seed(DatabaseSeeder::class);

        $this->get('/admin/dashboard')->assertRedirect('/masuk');

        $customer = User::factory()->create(['role' => 'pelanggan']);
        $this->actingAs($customer)
            ->get('/admin/dashboard')
            ->assertForbidden();

        $admin = User::factory()->admin()->create();
        $this->actingAs($admin);

        foreach ([
            '/admin/dashboard',
            '/admin/pesanan',
            '/admin/katalog-stok',
            '/admin/kayu-harga',
            '/admin/laporan-keuangan',
            '/admin/ukuran-standar',
            '/admin/pelanggan',
            '/admin/pengaturan',
        ] as $route) {
            $this->get($route)->assertOk();
        }
    }
}
