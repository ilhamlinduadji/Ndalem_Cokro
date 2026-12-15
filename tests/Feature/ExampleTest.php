<?php

namespace Tests\Feature;

use App\Models\Admin;
use App\Models\Rumah;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    use RefreshDatabase;

    /**
     * A basic test example.
     */
    public function test_the_application_returns_a_successful_response(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
    }

    public function test_homepage_displays_the_featured_units_and_public_sections(): void
    {
        $admin = Admin::query()->create([
            'username' => 'homepage-admin',
            'email' => 'homepage-admin@example.com',
            'password' => bcrypt('password'),
            'role' => 'owner',
        ]);

        Rumah::query()->create([
            'id_admin' => $admin->id_admin,
            'nama_rumah' => 'Paviliun Utama',
            'harga_per_malam' => 450000,
            'kapasitas_tamu' => 4,
            'status_aktif' => true,
            'foto_utama' => 'rumah/paviliun.jpg',
            'deskripsi' => 'Paviliun privat untuk keluarga.',
        ]);

        $this->get(route('home'))
            ->assertOk()
            ->assertSee('Nikmati Kehangatan')
            ->assertSee('Fasilitas')
            ->assertSee('Pilihan Unit')
            ->assertSee('Paviliun Utama')
            ->assertSee('Rp 450.000')
            ->assertSee('Tentang')
            ->assertSee('Kontak');
    }
}
