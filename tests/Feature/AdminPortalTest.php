<?php

namespace Tests\Feature;

use App\Models\Admin;
use App\Models\BlokirJadwal;
use App\Models\InformasiWeb;
use App\Models\LogMidtrans;
use App\Models\Pembayaran;
use App\Models\Penyewa;
use App\Models\Reservasi;
use App\Models\Rumah;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AdminPortalTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_sign_in_with_username_or_email(): void
    {
        $admin = $this->createAdmin();

        $this->post(route('admin.login.store'), [
            'identifier' => $admin->username,
            'password' => 'secret-password',
        ])->assertRedirect(route('admin.dashboard'));

        $this->assertSame($admin->getKey(), auth('admin')->id());

        $this->post(route('admin.logout'))->assertRedirect(route('admin.login'));

        $this->post(route('admin.login.store'), [
            'identifier' => $admin->email,
            'password' => 'secret-password',
        ])->assertRedirect(route('admin.dashboard'));
    }

    public function test_invalid_admin_credentials_do_not_authenticate(): void
    {
        $this->createAdmin();

        $this->post(route('admin.login.store'), [
            'identifier' => 'admin',
            'password' => 'wrong-password',
        ])->assertSessionHasErrors('identifier');

        $this->assertGuest('admin');
    }

    public function test_admin_can_view_calendar_reservations_and_midtrans_logs(): void
    {
        $admin = $this->createAdmin();
        $house = $this->createHouse($admin);
        $tenant = Penyewa::query()->create([
            'nama' => 'Budi Santoso',
            'email' => 'budi@example.com',
            'no_hp' => '081234567890',
            'alamat' => 'Sleman',
            'google_id' => 'google-budi',
        ]);
        $reservation = Reservasi::query()->create([
            'id_penyewa' => $tenant->id_penyewa,
            'id_rumah' => $house->id_rumah,
            'kode_booking' => 'NC-TEST-004',
            'tanggal_ci' => today()->addDays(3)->toDateString(),
            'tanggal_co' => today()->addDays(5)->toDateString(),
            'jumlah_tamu' => 2,
            'total_bayar' => 900000,
            'harga_per_malam_snapshot' => 450000,
            'nominal_diskon_snapshot' => 0,
            'status_reservasi' => 'Lunas',
        ]);
        $payment = Pembayaran::query()->create([
            'id_reservasi' => $reservation->id_reservasi,
            'order_id_midtrans' => 'MIDTRANS-TEST-004',
            'jumlah_bayar' => 900000,
            'metode_pembayaran' => 'bank_transfer',
            'status_bayar' => 'settlement',
            'waktu_transaksi' => now(),
            'expired_at' => now()->addHour(),
        ]);
        LogMidtrans::query()->create([
            'id_pembayaran' => $payment->id_pembayaran,
            'transaction_id_midtrans' => 'SIM-TRANSACTION-004',
            'status_notifikasi' => 'settlement',
            'payload_response' => ['transaction_status' => 'settlement'],
            'waktu_diterima' => now(),
        ]);

        $this->actingAs($admin, 'admin')
            ->get(route('admin.kalender.index'))
            ->assertOk()
            ->assertSee('Atur ketersediaan');

        $this->get(route('admin.reservasi.index'))
            ->assertOk()
            ->assertSee('NC-TEST-004');

        $this->get(route('admin.reservasi.show', $reservation))
            ->assertOk()
            ->assertSee('Belum tiba')
            ->assertSee('MIDTRANS-TEST-004');

        $this->get(route('admin.pembayaran.index'))
            ->assertOk()
            ->assertSee('MIDTRANS-TEST-004');

        $this->get(route('admin.pembayaran.show', $payment))
            ->assertOk()
            ->assertSee('SIM-TRANSACTION-004')
            ->assertDontSee('transaction_status');
    }

    public function test_dashboard_redirects_guests_to_admin_login(): void
    {
        $this->get(route('admin.dashboard'))->assertRedirect(route('admin.login'));
    }

    public function test_admin_login_no_longer_uses_the_old_public_admin_stylesheet(): void
    {
        $this->get(route('admin.login'))
            ->assertOk()
            ->assertDontSee('/css/admin.css')
            ->assertDontSee('/build/manifest.json');
    }

    public function test_website_information_page_shows_existing_content_and_unit_prices(): void
    {
        $admin = $this->createAdmin();
        $this->createHouse($admin, 'Paviliun Utama');
        InformasiWeb::query()->create([
            'id_admin' => $admin->id_admin,
            'kode_halaman' => 'home',
            'judul_halaman' => 'Nyaman di Yogyakarta',
            'konten_halaman' => 'Nikmati suasana penginapan yang asri.',
            'gambar' => null,
        ]);
        InformasiWeb::query()->create([
            'id_admin' => $admin->id_admin,
            'kode_halaman' => 'location',
            'judul_halaman' => 'Lokasi Kami',
            'konten_halaman' => 'Banyuraden, Gamping, Sleman, DIY',
            'gambar' => null,
        ]);

        $this->actingAs($admin, 'admin')
            ->get(route('admin.informasi.index'))
            ->assertOk()
            ->assertSee('Informasi Website')
            ->assertSee('Nyaman di Yogyakarta')
            ->assertSee('Nikmati suasana penginapan yang asri.')
            ->assertSee('Paviliun Utama')
            ->assertSee('Rp 450.000')
            ->assertSee('Simpan draf')
            ->assertDontSee('nav-mark');
    }

    public function test_dashboard_displays_database_aggregates_and_latest_reservations(): void
    {
        $admin = $this->createAdmin();
        $house = $this->createHouse($admin);
        $tenant = Penyewa::query()->create([
            'nama' => 'Budi Santoso',
            'email' => 'budi@example.com',
            'no_hp' => '081234567890',
            'alamat' => 'Sleman',
            'google_id' => 'google-budi',
        ]);
        $reservation = Reservasi::query()->create([
            'id_penyewa' => $tenant->id_penyewa,
            'id_rumah' => $house->id_rumah,
            'kode_booking' => 'NC-TEST-001',
            'tanggal_ci' => today()->toDateString(),
            'tanggal_co' => today()->addDay()->toDateString(),
            'jumlah_tamu' => 2,
            'total_bayar' => 900000,
            'harga_per_malam_snapshot' => 450000,
            'nominal_diskon_snapshot' => 0,
            'status_reservasi' => 'Lunas',
        ]);
        Pembayaran::query()->create([
            'id_reservasi' => $reservation->id_reservasi,
            'order_id_midtrans' => 'MIDTRANS-TEST-001',
            'jumlah_bayar' => 900000,
            'metode_pembayaran' => 'bank_transfer',
            'status_bayar' => 'settlement',
            'waktu_transaksi' => now(),
            'expired_at' => now()->addHour(),
        ]);

        $this->actingAs($admin, 'admin')
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('NC-TEST-001')
            ->assertSee('Budi Santoso')
            ->assertSee('1 dari 1 unit')
            ->assertSee('Rp 900.000');
    }

    public function test_calendar_creates_a_closure_for_every_active_house(): void
    {
        $admin = $this->createAdmin();
        $this->createHouse($admin, 'Ndalem Cokro Utama');
        $this->createHouse($admin, 'Paviliun Cokro');

        $this->actingAs($admin, 'admin')
            ->post(route('admin.kalender.store'), [
                'mode' => 'range',
                'status' => 'close',
                'id_rumah' => 'all',
                'tanggal_mulai' => today()->addDays(3)->toDateString(),
                'tanggal_selesai' => today()->addDays(4)->toDateString(),
                'alasan_blokir' => 'Perawatan rutin',
            ])
            ->assertRedirect();

        $this->assertDatabaseCount('blokir_jadwal', 2);
        $this->assertDatabaseHas('blokir_jadwal', [
            'id_admin' => $admin->id_admin,
            'alasan_blokir' => 'Perawatan rutin',
        ]);
    }

    public function test_full_month_mode_displays_a_twelve_month_selector(): void
    {
        $admin = $this->createAdmin();
        $this->createHouse($admin);

        $this->actingAs($admin, 'admin')
            ->post(route('admin.kalender.store'), [
                'mode' => 'month',
                'status' => 'close',
                'id_rumah' => 'all',
                'bulan_mulai' => '2026-12',
                'bulan_selesai' => '2027-01',
                'alasan_blokir' => 'Penutupan operasional tahunan',
            ])
            ->assertSessionHas('schedule_mode', 'month')
            ->assertRedirect();

        $this->get(route('admin.kalender.index', ['month' => '2026-12', 'mode' => 'month']))
            ->assertOk()
            ->assertSee('Pilih rentang bulan')
            ->assertSee('Desember')
            ->assertSee('Januari')
            ->assertSee('Pratinjau tutup')
            ->assertSee('Status ketersediaan')
            ->assertSee('Buka check-in')
            ->assertSee('Tutup / libur')
            ->assertSee('Semua unit')
            ->assertDontSee('Ndalem Cokro Unit');
    }

    public function test_calendar_rejects_selection_of_one_house(): void
    {
        $admin = $this->createAdmin();
        $house = $this->createHouse($admin);

        $this->actingAs($admin, 'admin')
            ->post(route('admin.kalender.store'), [
                'mode' => 'range',
                'status' => 'close',
                'id_rumah' => (string) $house->id_rumah,
                'tanggal_mulai' => today()->addDays(3)->toDateString(),
                'tanggal_selesai' => today()->addDays(4)->toDateString(),
                'alasan_blokir' => 'Tidak boleh per unit',
            ])
            ->assertSessionHasErrors('id_rumah');

        $this->assertDatabaseCount('blokir_jadwal', 0);
    }

    public function test_open_check_in_removes_matching_blocked_schedules(): void
    {
        $admin = $this->createAdmin();
        $house = $this->createHouse($admin);
        $start = today()->addDays(3);

        BlokirJadwal::query()->create([
            'id_rumah' => $house->id_rumah,
            'id_admin' => $admin->id_admin,
            'tanggal_mulai' => $start->toDateString(),
            'tanggal_selesai' => $start->addDay()->toDateString(),
            'alasan_blokir' => 'Perawatan',
        ]);

        $this->actingAs($admin, 'admin')
            ->post(route('admin.kalender.store'), [
                'mode' => 'range',
                'status' => 'open',
                'id_rumah' => 'all',
                'tanggal_mulai' => $start->toDateString(),
                'tanggal_selesai' => $start->addDay()->toDateString(),
            ])
            ->assertRedirect()
            ->assertSessionHas('success', 'Check-in berhasil dibuka untuk rentang yang dipilih.');

        $this->assertDatabaseCount('blokir_jadwal', 0);
    }

    public function test_close_schedule_uses_default_reason_when_reason_is_empty(): void
    {
        $admin = $this->createAdmin();
        $this->createHouse($admin);

        $this->actingAs($admin, 'admin')
            ->post(route('admin.kalender.store'), [
                'mode' => 'range',
                'status' => 'close',
                'id_rumah' => 'all',
                'tanggal_mulai' => today()->addDays(3)->toDateString(),
                'tanggal_selesai' => today()->addDays(4)->toDateString(),
                'alasan_blokir' => '',
            ])
            ->assertRedirect();

        $this->assertDatabaseHas('blokir_jadwal', [
            'id_admin' => $admin->id_admin,
            'alasan_blokir' => 'Libur operasional',
        ]);
    }

    public function test_past_month_cannot_be_used_to_close_schedule(): void
    {
        $admin = $this->createAdmin();
        $this->createHouse($admin);
        $pastMonth = today()->subMonth()->format('Y-m');

        $this->from(route('admin.kalender.index'))
            ->actingAs($admin, 'admin')
            ->post(route('admin.kalender.store'), [
                'mode' => 'month',
                'status' => 'close',
                'id_rumah' => 'all',
                'bulan_mulai' => $pastMonth,
                'bulan_selesai' => $pastMonth,
                'alasan_blokir' => 'Libur lama',
            ])
            ->assertSessionHasErrors('bulan_mulai');

        $this->assertDatabaseCount('blokir_jadwal', 0);
    }

    public function test_calendar_does_not_close_dates_with_an_active_reservation(): void
    {
        $admin = $this->createAdmin();
        $house = $this->createHouse($admin);
        $tenant = Penyewa::query()->create([
            'nama' => 'Budi Santoso',
            'email' => 'budi@example.com',
            'no_hp' => '081234567890',
            'alamat' => 'Sleman',
            'google_id' => 'google-budi',
        ]);
        $checkIn = today()->addDays(3);
        Reservasi::query()->create([
            'id_penyewa' => $tenant->id_penyewa,
            'id_rumah' => $house->id_rumah,
            'kode_booking' => 'NC-TEST-002',
            'tanggal_ci' => $checkIn->toDateString(),
            'tanggal_co' => $checkIn->copy()->addDay()->toDateString(),
            'jumlah_tamu' => 2,
            'total_bayar' => 450000,
            'harga_per_malam_snapshot' => 450000,
            'nominal_diskon_snapshot' => 0,
            'status_reservasi' => 'Pending',
        ]);

        $this->from(route('admin.kalender.index'))
            ->actingAs($admin, 'admin')
            ->post(route('admin.kalender.store'), [
                'mode' => 'range',
                'status' => 'close',
                'id_rumah' => 'all',
                'tanggal_mulai' => $checkIn->toDateString(),
                'tanggal_selesai' => $checkIn->toDateString(),
                'alasan_blokir' => 'Penutupan operasional',
            ])
            ->assertSessionHasErrors('tanggal_mulai');

        $this->assertDatabaseCount('blokir_jadwal', 0);
    }

    public function test_expired_pending_payment_no_longer_blocks_a_date_in_the_calendar(): void
    {
        $admin = $this->createAdmin();
        $house = $this->createHouse($admin);
        $tenant = Penyewa::query()->create([
            'nama' => 'Budi Santoso',
            'email' => 'budi@example.com',
            'no_hp' => '081234567890',
            'alamat' => 'Sleman',
            'google_id' => 'google-budi',
        ]);
        $checkIn = today()->addDays(3);
        $reservation = Reservasi::query()->create([
            'id_penyewa' => $tenant->id_penyewa,
            'id_rumah' => $house->id_rumah,
            'kode_booking' => 'NC-TEST-005',
            'tanggal_ci' => $checkIn->toDateString(),
            'tanggal_co' => $checkIn->copy()->addDay()->toDateString(),
            'jumlah_tamu' => 2,
            'total_bayar' => 450000,
            'harga_per_malam_snapshot' => 450000,
            'nominal_diskon_snapshot' => 0,
            'status_reservasi' => 'Pending',
        ]);
        Pembayaran::query()->create([
            'id_reservasi' => $reservation->id_reservasi,
            'order_id_midtrans' => 'MIDTRANS-TEST-005',
            'jumlah_bayar' => 450000,
            'metode_pembayaran' => 'bank_transfer',
            'status_bayar' => 'pending',
            'expired_at' => now()->subMinute(),
        ]);

        $this->actingAs($admin, 'admin')
            ->post(route('admin.kalender.store'), [
                'mode' => 'range',
                'status' => 'close',
                'id_rumah' => 'all',
                'tanggal_mulai' => $checkIn->toDateString(),
                'tanggal_selesai' => $checkIn->toDateString(),
                'alasan_blokir' => 'Perawatan setelah transaksi kedaluwarsa',
            ])
            ->assertRedirect();

        $this->assertDatabaseHas('blokir_jadwal', [
            'id_rumah' => $house->id_rumah,
            'tanggal_mulai' => $checkIn->toDateString(),
        ]);
    }

    public function test_pending_reservation_with_active_gateway_payment_cannot_be_cancelled_locally(): void
    {
        $admin = $this->createAdmin();
        $house = $this->createHouse($admin);
        $tenant = Penyewa::query()->create([
            'nama' => 'Budi Santoso',
            'email' => 'budi@example.com',
            'no_hp' => '081234567890',
            'alamat' => 'Sleman',
            'google_id' => 'google-budi',
        ]);
        $reservation = Reservasi::query()->create([
            'id_penyewa' => $tenant->id_penyewa,
            'id_rumah' => $house->id_rumah,
            'kode_booking' => 'NC-TEST-003',
            'tanggal_ci' => today()->addDays(3)->toDateString(),
            'tanggal_co' => today()->addDays(4)->toDateString(),
            'jumlah_tamu' => 2,
            'total_bayar' => 450000,
            'harga_per_malam_snapshot' => 450000,
            'nominal_diskon_snapshot' => 0,
            'status_reservasi' => 'Pending',
        ]);
        Pembayaran::query()->create([
            'id_reservasi' => $reservation->id_reservasi,
            'order_id_midtrans' => 'MIDTRANS-TEST-003',
            'jumlah_bayar' => 450000,
            'metode_pembayaran' => 'bank_transfer',
            'status_bayar' => 'pending',
            'expired_at' => now()->addHour(),
        ]);

        $this->from(route('admin.reservasi.show', $reservation))
            ->actingAs($admin, 'admin')
            ->post(route('admin.reservasi.cancel', $reservation))
            ->assertSessionHasErrors('reservation');

        $this->assertDatabaseHas('reservasi', [
            'id_reservasi' => $reservation->id_reservasi,
            'status_reservasi' => 'Pending',
        ]);
    }

    private function createAdmin(): Admin
    {
        return Admin::query()->create([
            'username' => 'admin',
            'email' => 'admin@ndalemcokro.com',
            'password' => Hash::make('secret-password'),
            'role' => 'owner',
        ]);
    }

    private function createHouse(Admin $admin, string $name = 'Paviliun Cokro'): Rumah
    {
        return Rumah::query()->create([
            'id_admin' => $admin->id_admin,
            'nama_rumah' => $name,
            'harga_per_malam' => 450000,
            'kapasitas_tamu' => 4,
            'status_aktif' => true,
            'foto_utama' => 'rumah/default.jpg',
            'deskripsi' => 'Guest house test.',
        ]);
    }
}
