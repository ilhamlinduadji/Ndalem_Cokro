<?php

namespace App\Http\Controllers;

use App\Models\InformasiWeb;
use App\Models\Rumah;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class HomepageController extends Controller
{
    public function index(): View
    {
        $heroInformation = InformasiWeb::query()
            ->whereIn('kode_halaman', ['home', 'homepage', 'beranda'])
            ->first();
        $aboutInformation = InformasiWeb::query()
            ->where('kode_halaman', 'about-us')
            ->first();
        $locationInformation = InformasiWeb::query()
            ->where('kode_halaman', 'location')
            ->first();

        $houses = Rumah::query()
            ->with('fasilitas')
            ->where('status_aktif', true)
            ->orderBy('nama_rumah')
            ->limit(3)
            ->get();

        // Ambil galeri foto dari tabel foto_rumah (aman meski tabel/data masih kosong)
        $fotoRumahRows = Schema::hasTable('foto_rumah')
            ? DB::table('foto_rumah')->orderBy('id_foto')->get()
            : collect();

        $fotoByRumah = $fotoRumahRows->groupBy('id_rumah');

        $defaultHouseImages = [
            'https://images.unsplash.com/photo-1600585154340-be6161a56a0c?auto=format&fit=crop&w=900&q=80',
            'https://images.unsplash.com/photo-1600596542815-ffad4c1539a9?auto=format&fit=crop&w=900&q=80',
            'https://images.unsplash.com/photo-1600607687939-ce8a6c25118c?auto=format&fit=crop&w=900&q=80',
        ];

        // Pasang URL foto utama yang siap tampil pada tiap unit rumah
        foreach ($houses as $index => $rumah) {
            $firstGalleryUrl = $fotoByRumah->get($rumah->id_rumah)?->first()?->url_foto;
            $fallback = $defaultHouseImages[$index % count($defaultHouseImages)];
            $rumah->resolved_foto = $this->resolveImage($rumah->foto_utama ?: $firstGalleryUrl, $fallback);
        }

        // Susun 6 foto galeri suasana (prioritas dari foto_rumah, dilengkapi fallback jika < 6)
        $galleryFallbacks = [
            ['url' => 'https://images.unsplash.com/photo-1600585154526-990dced4db0d?auto=format&fit=crop&w=800&q=80', 'keterangan' => 'Fasad & Halaman Depan Ndalem Cokro'],
            ['url' => 'https://images.unsplash.com/photo-1616594039964-ae9021a400a0?auto=format&fit=crop&w=800&q=80', 'keterangan' => 'Kamar Tidur Utama yang Nyaman'],
            ['url' => 'https://images.unsplash.com/photo-1600210492486-724fe5c67fb0?auto=format&fit=crop&w=800&q=80', 'keterangan' => 'Ruang Keluarga Luas untuk Rombongan'],
            ['url' => 'https://images.unsplash.com/photo-1584622650111-993a426fbf0a?auto=format&fit=crop&w=800&q=80', 'keterangan' => 'Kamar Mandi Bersih & Modern'],
            ['url' => 'https://images.unsplash.com/photo-1556911220-bff31c812dba?auto=format&fit=crop&w=800&q=80', 'keterangan' => 'Area Dapur & Ruang Makan Bersama'],
            ['url' => 'https://images.unsplash.com/photo-1512917774080-9991f1c4c750?auto=format&fit=crop&w=800&q=80', 'keterangan' => 'Suasana Asri di Banyuraden, Sleman'],
        ];

        $galleryPhotos = $fotoRumahRows
            ->take(6)
            ->map(fn ($row, $i) => [
                'url' => $this->resolveImage($row->url_foto, $galleryFallbacks[$i % count($galleryFallbacks)]['url']),
                'keterangan' => $row->keterangan ?: 'Suasana Guest House Ndalem Cokro',
            ])
            ->values();

        while ($galleryPhotos->count() < 6) {
            $galleryPhotos->push($galleryFallbacks[$galleryPhotos->count()]);
        }

        $heroImage = $this->resolveImage(
            $heroInformation?->gambar ?? $aboutInformation?->gambar,
            'https://images.unsplash.com/photo-1566073771259-6a8506099945?auto=format&fit=crop&w=1200&q=85'
        );

        $aboutPrimaryImage = $this->resolveImage(
            $aboutInformation?->gambar ?? ($fotoRumahRows->first()?->url_foto),
            $galleryFallbacks[0]['url']
        );
        $aboutSecondaryImage = $galleryPhotos[1]['url'];
        $aboutAccentImage = $galleryPhotos[2]['url'];

        return view('public.home', [
            'heroTitle' => $heroInformation?->judul_halaman
                ?? 'Nikmati Kehangatan & Kenyamanan Penginapan Khas Jogja',
            'heroSubtitle' => $heroInformation?->konten_halaman
                ?? 'Pilihan guest house sewa rumah utuh yang asri, bersih, dan strategis di Banyuraden, Sleman — cocok untuk liburan keluarga maupun rombongan.',
            'heroImage' => $heroImage,
            'aboutTitle' => $aboutInformation?->judul_halaman
                ?? 'Hunian Nyaman Bergaya Jawa Modern di Yogyakarta',
            'aboutDescription' => $aboutInformation?->konten_halaman
                ?? 'Ndalem Cokro hadir sebagai penginapan berkonsep rumah utuh yang memadukan kehangatan nuansa Jawa dengan fasilitas modern. Dilengkapi sistem cek ketersediaan real-time dan pembayaran otomatis yang praktis.',
            'aboutPrimaryImage' => $aboutPrimaryImage,
            'aboutSecondaryImage' => $aboutSecondaryImage,
            'aboutAccentImage' => $aboutAccentImage,
            'locationDescription' => $locationInformation?->konten_halaman
                ?? 'Cokrowijayan, Banyuraden, Gamping, Sleman, Daerah Istimewa Yogyakarta.',
            'houses' => $houses,
            'galleryPhotos' => $galleryPhotos,
            'whatsappUrl' => 'https://wa.me/6281234567890',
        ]);
    }

    public function tentang(): View
    {
        $aboutInformation = InformasiWeb::query()
            ->where('kode_halaman', 'about-us')
            ->first();

        $locationInformation = InformasiWeb::query()
            ->where('kode_halaman', 'location')
            ->first();

        $fotoRumahRows = Schema::hasTable('foto_rumah')
            ? DB::table('foto_rumah')->orderBy('id_foto')->get()
            : collect();

        $heroImage = $this->resolveImage(
            $aboutInformation?->gambar,
            'https://images.unsplash.com/photo-1600585154340-be6161a56a0c?auto=format&fit=crop&w=1200&q=85'
        );

        $fallbackPhotos = [
            [
                'url' => 'https://images.unsplash.com/photo-1600210492486-724fe5c67fb0?auto=format&fit=crop&w=900&q=80',
                'keterangan' => 'Ruang keluarga luas untuk berkumpul bersama rombongan',
            ],
            [
                'url' => 'https://images.unsplash.com/photo-1616594039964-ae9021a400a0?auto=format&fit=crop&w=900&q=80',
                'keterangan' => 'Kamar tidur bersih dan nyaman untuk istirahat',
            ],
            [
                'url' => 'https://images.unsplash.com/photo-1512917774080-9991f1c4c750?auto=format&fit=crop&w=900&q=80',
                'keterangan' => 'Suasana lingkungan tenang dan asri di Banyuraden',
            ],
        ];

        $supportingPhotos = [];
        for ($i = 0; $i < 3; $i++) {
            $row = $fotoRumahRows->get($i);
            $supportingPhotos[] = [
                'url' => $this->resolveImage($row?->url_foto, $fallbackPhotos[$i]['url']),
                'keterangan' => $row?->keterangan ?: $fallbackPhotos[$i]['keterangan'],
            ];
        }

        $defaultParagraphs = [
            'Ndalem Cokro adalah guest house berkonsep sewa rumah utuh yang berlokasi di kawasan Cokrowijayan, Banyuraden, Gamping, Sleman, Yogyakarta. Mengusung perpaduan kehangatan nuansa Jawa dengan kenyamanan hunian modern, penginapan ini dirancang khusus bagi keluarga besar maupun rombongan wisata yang menginginkan privasi penuh serasa di rumah sendiri.',
            'Berada di lingkungan yang tenang namun tetap dekat dengan akses pusat Kota Yogyakarta, kawasan Malioboro, serta jalur wisata menuju Sleman dan Bantul, Ndalem Cokro menawarkan ruang keluarga yang lega, kamar tidur yang bersih, dapur lengkap, serta area parkir yang memadai agar waktu berkumpul bersama keluarga terasa lebih hangat dan bebas repot.',
            'Untuk memberikan pengalaman pemesanan yang transparan dan praktis, Ndalem Cokro dilengkapi sistem reservasi online dengan kalender ketersediaan real-time serta pembayaran otomatis melalui Midtrans. Calon tamu dapat langsung memeriksa tanggal kosong, menghitung estimasi biaya menginap, hingga menerima bukti pemesanan tanpa harus menunggu konfirmasi manual.',
        ];

        $rawContent = trim((string) ($aboutInformation?->konten_halaman ?? ''));
        $dbParagraphs = $rawContent !== ''
            ? array_values(array_filter(array_map('trim', preg_split('/\R{2,}/', $rawContent) ?: [])))
            : [];

        if (count($dbParagraphs) >= 3) {
            $topParagraphs = [$dbParagraphs[0]];
            $middleParagraph = $dbParagraphs[1];
            $bottomParagraphs = array_slice($dbParagraphs, 2);
        } elseif (count($dbParagraphs) === 2) {
            $topParagraphs = [$dbParagraphs[0]];
            $middleParagraph = $dbParagraphs[1];
            $bottomParagraphs = [$defaultParagraphs[2]];
        } elseif (count($dbParagraphs) === 1) {
            $topParagraphs = [$dbParagraphs[0]];
            $middleParagraph = $defaultParagraphs[1];
            $bottomParagraphs = [$defaultParagraphs[2]];
        } else {
            $topParagraphs = [$defaultParagraphs[0]];
            $middleParagraph = $defaultParagraphs[1];
            $bottomParagraphs = [$defaultParagraphs[2]];
        }

        return view('public.tentang', [
            'title' => $aboutInformation?->judul_halaman ?: 'Tentang Guest House Ndalem Cokro',
            'heroImage' => $heroImage,
            'topParagraphs' => $topParagraphs,
            'middleParagraph' => $middleParagraph,
            'bottomParagraphs' => $bottomParagraphs,
            'middlePhoto' => $supportingPhotos[0],
            'bottomPhotos' => [$supportingPhotos[1], $supportingPhotos[2]],
            'locationText' => $locationInformation?->konten_halaman
                ?: 'Cokrowijayan, Banyuraden, Gamping, Sleman, Daerah Istimewa Yogyakarta',
            'updatedAt' => $aboutInformation?->waktu_perubahan,
        ]);
    }

    public function rumahFasilitas(): View
    {
        return view('public.halaman-sementara', [
            'pageTitle' => 'Rumah & Fasilitas',
            'eyebrow' => 'KATALOG HUNIAN',
            'description' => 'Halaman katalog lengkap seluruh unit rumah, galeri foto, dan rincian fasilitas Ndalem Cokro sedang disiapkan.',
        ]);
    }

    public function faq(): View
    {
        return view('public.halaman-sementara', [
            'pageTitle' => 'Pertanyaan Umum (FAQ)',
            'eyebrow' => 'PUSAT BANTUAN',
            'description' => 'Daftar pertanyaan yang sering diajukan seputar pemesanan, pembayaran Midtrans, waktu check-in/check-out, dan kebijakan menginap sedang disiapkan.',
        ]);
    }

    public function kontak(): View
    {
        return view('public.halaman-sementara', [
            'pageTitle' => 'Kontak & Lokasi',
            'eyebrow' => 'HUBUNGI KAMI',
            'description' => 'Informasi lengkap kontak pengelola, jam layanan WhatsApp, dan petunjuk rute menuju Ndalem Cokro Banyuraden sedang disiapkan.',
        ]);
    }

    private function resolveImage(?string $imagePath, string $fallback): string
    {
        if ($imagePath) {
            if (str_starts_with($imagePath, 'http://') || str_starts_with($imagePath, 'https://')) {
                return $imagePath;
            }

            if (Storage::disk('public')->exists($imagePath)) {
                return asset('storage/' . $imagePath);
            }

            if (file_exists(public_path(ltrim($imagePath, '/')))) {
                return asset(ltrim($imagePath, '/'));
            }
        }

        return $fallback;
    }
}