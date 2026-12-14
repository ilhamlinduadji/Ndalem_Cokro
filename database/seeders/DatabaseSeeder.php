<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\Admin;
use App\Models\Penyewa;
use App\Models\Rumah;
use App\Models\Fasilitas;
use App\Models\Diskon;
use App\Models\InformasiWeb;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Admin Default
        $admin = Admin::create([
            'username' => 'admin',
            'email'    => 'admin@ndalemcokro.com',
            'password' => Hash::make('password123'),
            'role'     => 'owner',
        ]);

        // 2. Penyewa Dummy (untuk tes reservasi & pembayaran)
        Penyewa::create([
            'nama'      => 'Budi Santoso',
            'email'     => 'budi@example.com',
            'no_hp'     => '081234567890',
            'alamat'    => 'Sleman, Yogyakarta',
            'google_id' => 'dummy-google-id-001',
        ]);

        // 3. Master Fasilitas
        $fasilitasNames = ['AC', 'WiFi', 'Dapur Lengkap', 'Parkir Mobil', 'TV Smart'];
        $fasilitasIds = [];
        foreach ($fasilitasNames as $nama) {
            $item = Fasilitas::create([
                'id_admin'       => $admin->id_admin,
                'nama_fasilitas' => $nama,
            ]);
            $fasilitasIds[] = $item->id_fasilitas;
        }

        // 4. Unit Rumah + Hubungkan ke Fasilitas
        $rumah1 = Rumah::create([
            'id_admin'        => $admin->id_admin,
            'nama_rumah'      => 'Ndalem Cokro Unit 1',
            'harga_per_malam' => 850000.00,
            'kapasitas_tamu'  => 8,
            'status_aktif'    => true,
            'foto_utama'      => 'rumah/default-utama.jpg',
            'deskripsi'       => 'Guest house nyaman bergaya Jawa modern di Gamping, Sleman.',
        ]);
        $rumah1->fasilitas()->attach($fasilitasIds);

        $rumah2 = Rumah::create([
            'id_admin'        => $admin->id_admin,
            'nama_rumah'      => 'Ndalem Cokro Unit 2',
            'harga_per_malam' => 450000.00,
            'kapasitas_tamu'  => 4,
            'status_aktif'    => true,
            'foto_utama'      => 'rumah/default-paviliun.jpg',
            'deskripsi'       => 'Paviliun privat cocok untuk keluarga kecil.',
        ]);
        $rumah2->fasilitas()->attach([$fasilitasIds[0], $fasilitasIds[1], $fasilitasIds[3]]);

        // 5. Diskon Contoh
        Diskon::create([
            'id_admin'        => $admin->id_admin,
            'kode_diskon'     => 'MEMBER10',
            'nama_diskon'     => 'Promo Login Member 10%',
            'tipe_diskon'     => 'Persen',
            'nilai_potongan'  => 10.00,
            'status_aktif'    => true,
            'tanggal_mulai'   => now()->toDateString(),
            'tanggal_selesai' => now()->addMonths(3)->toDateString(),
        ]);

        // 6. Konten Awal Informasi Web
        InformasiWeb::create([
            'id_admin'       => $admin->id_admin,
            'kode_halaman'   => 'about-us',
            'judul_halaman'  => 'Tentang Guest House Ndalem Cokro',
            'konten_halaman' => 'Guest House Ndalem Cokro berlokasi di Cokrowijayan, Banyuraden, Gamping, Sleman, DIY.',
            'gambar'         => 'web/about-us.jpg',
        ]);

        InformasiWeb::create([
            'id_admin'       => $admin->id_admin,
            'kode_halaman'   => 'location',
            'judul_halaman'  => 'Lokasi Kami',
            'konten_halaman' => 'Cokrowijayan, Banyuraden, Gamping, Sleman, Daerah Istimewa Yogyakarta.',
            'gambar'         => 'web/location.jpg',
        ]);
    }
}