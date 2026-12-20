<?php

namespace App\Http\Controllers;

use App\Models\InformasiWeb;
use App\Models\Rumah;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class HomepageController extends Controller
{
    private const WHATSAPP_NUMBER = '6281933625044';
    private const WHATSAPP_DISPLAY = '+62 819-3362-5044';
    private const CONTACT_EMAIL = 'ndalemcokro.jogja@gmail.com';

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

        $fotoRumahRows = Schema::hasTable('foto_rumah')
            ? DB::table('foto_rumah')->orderBy('id_foto')->get()
            : collect();

        $fotoByRumah = $fotoRumahRows->groupBy('id_rumah');

        $defaultHouseImages = [
            'https://images.unsplash.com/photo-1600585154340-be6161a56a0c?auto=format&fit=crop&w=900&q=80',
            'https://images.unsplash.com/photo-1600596542815-ffad4c1539a9?auto=format&fit=crop&w=900&q=80',
            'https://images.unsplash.com/photo-1600607687939-ce8a6c25118c?auto=format&fit=crop&w=900&q=80',
        ];

        foreach ($houses as $index => $rumah) {
            $firstGalleryUrl = $fotoByRumah->get($rumah->id_rumah)?->first()?->url_foto;
            $fallback = $defaultHouseImages[$index % count($defaultHouseImages)];
            $rumah->resolved_foto = $this->resolveImage($rumah->foto_utama ?: $firstGalleryUrl, $fallback);
        }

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
            'whatsappUrl' => 'https://wa.me/' . self::WHATSAPP_NUMBER . '?text=' . rawurlencode('Halo Ndalem Cokro, saya ingin bertanya mengenai ketersediaan dan reservasi guest house.'),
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
                'keterangan' => 'Ruang keluarga luas dengan sirkulasi udara sejuk',
            ],
            [
                'url' => 'https://images.unsplash.com/photo-1616594039964-ae9021a400a0?auto=format&fit=crop&w=900&q=80',
                'keterangan' => 'Kamar tidur ber-AC yang bersih dan nyaman untuk keluarga',
            ],
            [
                'url' => 'https://images.unsplash.com/photo-1512917774080-9991f1c4c750?auto=format&fit=crop&w=900&q=80',
                'keterangan' => 'Suasana asri khas pedesaan dengan area rooftop & mushola',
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
            'Berlokasi di kawasan Cokrowijayan, Banyuraden, Gamping, Sleman — sekitar 12 menit berkendara dari kawasan Malioboro — Ndalem Cokro menghadirkan pengalaman menginap yang tenang dengan nuansa alami pedesaan. Gemericik air dari saluran irigasi di sekitar penginapan berpadu dengan halaman depan yang luas dan asri (mampu menampung parkir hingga 4 mobil) serta deretan meja dan bangku kayu untuk berbincang santai begitu Anda tiba.',
            'Masuk ke dalam rumah, tamu disambut ruang keluarga yang lapang dengan pintu kaca besar menghadap halaman belakang sehingga sirkulasi udaranya terasa sejuk sepanjang hari. Di balik ruang keluarga tersedia dapur lengkap beserta peralatan memasak dan makan, kamar tidur ber-AC yang tertata rapi, serta kamar mandi bersih dengan shower dan toilet duduk — ideal untuk menginap bersama keluarga besar maupun rombongan berkapasitas 10 hingga 15 orang.',
            'Kenyamanan menginap makin lengkap dengan hadirnya mushola di halaman belakang yang dapat dipakai berjamaah, lengkap dengan tangga melingkar menuju area rooftop untuk menikmati udara pagi khas pedesaan Jogja. Meski suasananya tersembunyi dan damai, akses kuliner dan tempat bersantai sangat dekat: mulai dari Bento Kopi, Dakara Kopi, Omah Kopi Cokrowijayan, Waroeng Klangenan, hingga pusat oleh-oleh Bakpia Kurnia Sari serta aneka restoran cepat saji yang dapat dijangkau dalam 5 menit.',
        ];

        $rawContent = trim((string) ($aboutInformation?->konten_halaman ?? ''));
        $dbParagraphs = [];

        if ($rawContent !== '') {
            $dbParagraphs = array_values(array_filter(
                array_map('trim', preg_split('/\R{2,}/', $rawContent) ?: [])
            ));

            if (count($dbParagraphs) === 1) {
                $dbParagraphs = array_values(array_filter(
                    array_map('trim', preg_split('/\R+/', $rawContent) ?: [])
                ));
            }
        }

        if (count($dbParagraphs) >= 3) {
            $topParagraphs = [$dbParagraphs[0]];
            $middleParagraph = $dbParagraphs[1];
            $bottomParagraphs = array_slice($dbParagraphs, 2);
        } elseif (count($dbParagraphs) === 2) {
            $topParagraphs = [$dbParagraphs[0]];
            $middleParagraph = $dbParagraphs[1];
            $bottomParagraphs = [];
        } elseif (count($dbParagraphs) === 1) {
            $topParagraphs = [$dbParagraphs[0]];
            $middleParagraph = null;
            $bottomParagraphs = [];
        } else {
            $topParagraphs = [$defaultParagraphs[0]];
            $middleParagraph = $defaultParagraphs[1];
            $bottomParagraphs = [$defaultParagraphs[2]];
        }

        $ruteLangkah = [
            'Dari Tugu Jogja, arahkan kendaraan ke barat menyusuri Jl. Godean sejauh ± 3 km.',
            'Belok kiri menuju Jl. Titi Bumi, lalu belok kanan di pertigaan ke Jl. Titi Bumi Barat (melewati Waroeng Klangenan & Omah Kopi Cokrowijayan).',
            'Belok kanan di Gapura Jl. Cakra 1, lalu tepat sebelum Pos Ronda RT 01 belok kiri — Ndalem Cokro berada di sisi kanan jalan.',
        ];

        $kulinerSekitar = [
            'Kopi & Nongkrong: Bento Kopi, Dakara Kopi (view sawah), Omah Kopi Cokrowijayan, Waroeng Klangenan',
            'Kuliner & Restoran (± 5 menit): McDonald\'s, HokBen, Mie Gacoan, Pizza Hut, Domino\'s Pizza',
            'Oleh-Oleh Khas Jogja: Toko Bakpia Kurnia Sari',
        ];

        $peraturanRumah = [
            'Check-in mulai pukul 14:00 WIB dan check-out maksimal pukul 11:00 WIB.',
            'Wajib menyampaikan identitas tamu yang menginap saat melakukan reservasi.',
            'Menjaga ketenangan serta kenyamanan lingkungan warga sekitar.',
            'Dilarang merokok di dalam ruangan rumah dan tidak diperkenankan membawa hewan peliharaan.',
            'Dilarang membawa minuman keras, narkoba, senjata tajam/api, maupun melakukan tindakan melanggar hukum.',
        ];

        return view('public.tentang', [
            'title'            => $aboutInformation?->judul_halaman
                ?: 'Ndalem Cokro — Penginapan Tenang 12 Menit dari Malioboro',
            'heroImage'        => $heroImage,
            'topParagraphs'    => $topParagraphs,
            'middleParagraph'  => $middleParagraph,
            'bottomParagraphs' => $bottomParagraphs,
            'middlePhoto'      => $supportingPhotos[0],
            'bottomPhotos'     => [$supportingPhotos[1], $supportingPhotos[2]],
            'ruteLangkah'      => $ruteLangkah,
            'kulinerSekitar'   => $kulinerSekitar,
            'peraturanRumah'   => $peraturanRumah,
            'locationText'     => $locationInformation?->konten_halaman
                ?: 'Jl. Cokrowijayan, Banyuraden, Gamping, Sleman, DI Yogyakarta',
            'updatedAt'        => $aboutInformation?->waktu_perubahan,
        ]);
    }

    public function rumahFasilitas(Request $request): View
    {
        $validated = $request->validate([
            'q'    => ['nullable', 'string', 'max:60'],
            'urut' => ['nullable', 'in:nama,termurah,termahal,kapasitas'],
        ]);

        $keyword = trim((string) ($validated['q'] ?? ''));
        $urut    = $validated['urut'] ?? 'nama';

        $query = Rumah::query()
            ->with([
                'fasilitas' => fn ($q) => $q->orderBy('nama_fasilitas'),
                'fotoRumah' => fn ($q) => $q->orderBy('id_foto'),
            ])
            ->where('status_aktif', true);

        if ($keyword !== '') {
            $query->where(function ($sub) use ($keyword) {
                $sub->where('nama_rumah', 'like', "%{$keyword}%")
                    ->orWhere('deskripsi', 'like', "%{$keyword}%")
                    ->orWhereHas('fasilitas', fn ($f) => $f->where('nama_fasilitas', 'like', "%{$keyword}%"));
            });
        }

        match ($urut) {
            'termurah'  => $query->orderBy('harga_per_malam'),
            'termahal'  => $query->orderByDesc('harga_per_malam'),
            'kapasitas' => $query->orderByDesc('kapasitas_tamu'),
            default     => $query->orderBy('nama_rumah'),
        };

        $houses = $query->get();

        $defaultHouseImages = [
            'https://images.unsplash.com/photo-1600585154340-be6161a56a0c?auto=format&fit=crop&w=1000&q=85',
            'https://images.unsplash.com/photo-1600596542815-ffad4c1539a9?auto=format&fit=crop&w=1000&q=85',
            'https://images.unsplash.com/photo-1600607687939-ce8a6c25118c?auto=format&fit=crop&w=1000&q=85',
        ];

        foreach ($houses as $index => $rumah) {
            $fallback = $defaultHouseImages[$index % count($defaultHouseImages)];
            $photos = [];

            if ($rumah->foto_utama) {
                $photos[] = [
                    'url'        => $this->resolveImage($rumah->foto_utama, $fallback),
                    'keterangan' => 'Foto Utama — ' . $rumah->nama_rumah,
                ];
            }

            foreach ($rumah->fotoRumah as $foto) {
                $photos[] = [
                    'url'        => $this->resolveImage($foto->url_foto, $fallback),
                    'keterangan' => $foto->keterangan ?: $rumah->nama_rumah,
                ];
            }

            if (empty($photos)) {
                $photos[] = [
                    'url'        => $fallback,
                    'keterangan' => $rumah->nama_rumah,
                ];
            }

            $rumah->gallery_items = $photos;
        }

        return view('public.rumah-fasilitas', [
            'houses'  => $houses,
            'keyword' => $keyword,
            'urut'    => $urut,
        ]);
    }

    public function faq(): View
    {
        $faqGroups = [
            [
                'kategori' => 'Pemesanan & Ketersediaan',
                'items' => [
                    [
                        'q' => 'Bagaimana cara mengecek ketersediaan tanggal dan memesan di Ndalem Cokro?',
                        'a' => 'Klik menu "Pesan Sekarang" atau tombol "Cek Ketersediaan", pilih unit rumah yang diinginkan, lalu lihat tanggal yang tersedia secara real-time pada kalender. Tanggal yang sudah terisi reservasi lunas atau diblokir pengelola akan otomatis terkunci sehingga tidak mungkin terjadi jadwal bentrok.',
                    ],
                    [
                        'q' => 'Apakah saya wajib login akun Google sebelum melakukan reservasi?',
                        'a' => 'Ya, untuk melanjutkan pengisian formulir pemesanan dan pembayaran online, calon penyewa diminta login menggunakan akun Google agar data identitas tamu terverifikasi dengan aman serta memudahkan penerapan kode promo jika tersedia.',
                    ],
                    [
                        'q' => 'Apakah harga yang tertera untuk sewa satu rumah utuh atau per kamar?',
                        'a' => 'Seluruh unit di Ndalem Cokro disewakan secara rumah utuh (private guest house), sehingga rombongan atau keluarga Anda mendapatkan privasi penuh atas ruang keluarga, kamar tidur, dapur, dan area parkir.',
                    ],
                    [
                        'q' => 'Bagaimana jika jumlah tamu melebihi kapasitas dasar rumah?',
                        'a' => 'Tamu tambahan tetap dapat diakomodasi hingga batas kapasitas maksimal unit dengan biaya extra person (Rp 50.000/orang/malam, sudah termasuk extra bed). Silakan konfirmasikan jumlah tamu sejak awal melalui WhatsApp pengelola.',
                    ],
                ],
            ],
            [
                'kategori' => 'Pembayaran & Promo (Midtrans)',
                'items' => [
                    [
                        'q' => 'Metode pembayaran apa saja yang didukung?',
                        'a' => 'Pembayaran diproses otomatis dan aman melalui Midtrans, mendukung QRIS, Virtual Account bank (BCA, Mandiri, BNI, BRI, Permata), serta e-wallet populer. Status reservasi langsung berubah menjadi Lunas begitu pembayaran terkonfirmasi.',
                    ],
                    [
                        'q' => 'Berapa batas waktu pembayaran setelah saya membuat pesanan?',
                        'a' => 'Setelah tagihan diterbitkan, silakan selesaikan pembayaran sebelum batas waktu kedaluwarsa yang tertera di halaman pembayaran. Jika melewati batas waktu, transaksi akan otomatis kedaluwarsa dan Anda dapat membuat ulang sesi pembayaran.',
                    ],
                    [
                        'q' => 'Apakah tarif berlaku sama saat akhir pekan dan musim libur?',
                        'a' => 'Tarif dapat menyesuaikan pada akhir pekan (weekend), long weekend, libur sekolah, Idul Fitri, Natal, maupun Tahun Baru. Total biaya final selalu ditampilkan secara transparan sebelum Anda melanjutkan pembayaran.',
                    ],
                ],
            ],
            [
                'kategori' => 'Check-in, Fasilitas & Peraturan Rumah',
                'items' => [
                    [
                        'q' => 'Pukul berapa waktu check-in dan check-out di Ndalem Cokro?',
                        'a' => 'Waktu check-in dimulai pukul 14:00 WIB dan check-out maksimal pukul 11:00 WIB. Jika berencana datang lebih awal atau malam hari, silakan kabari pengelola melalui WhatsApp agar serah terima kunci berjalan lancar.',
                    ],
                    [
                        'q' => 'Apakah tersedia area parkir untuk rombongan yang membawa beberapa mobil?',
                        'a' => 'Ya, halaman depan Ndalem Cokro cukup luas dan asri, mampu menampung parkir hingga 4 unit mobil sekaligus dengan akses jalan yang mudah dari arah Jl. Godean maupun Jl. Titi Bumi.',
                    ],
                    [
                        'q' => 'Apa saja peraturan utama yang wajib dipatuhi tamu?',
                        'a' => 'Tamu wajib menginformasikan identitas yang menginap saat reservasi, menjaga ketenangan lingkungan warga sekitar, tidak merokok di dalam ruangan rumah, tidak membawa hewan peliharaan, serta dilarang membawa minuman keras, narkoba, atau senjata tajam/api.',
                    ],
                ],
            ],
            [
                'kategori' => 'Perubahan Jadwal & Pembatalan',
                'items' => [
                    [
                        'q' => 'Bagaimana jika saya sudah membayar lunas tetapi berhalangan hadir atau ingin membatalkan?',
                        'a' => 'Silakan segera hubungi pengelola melalui WhatsApp resmi dengan menyertakan Kode Booking Anda. Pengelola akan membantu proses verifikasi pembatalan atau penyesuaian jadwal sesuai ketentuan yang berlaku.',
                    ],
                ],
            ],
        ];

        return view('public.faq', [
            'faqGroups' => $faqGroups,
        ]);
    }

    public function kontak(): View
    {
        $locationInformation = InformasiWeb::query()
            ->where('kode_halaman', 'location')
            ->first();

        $address = $locationInformation?->konten_halaman
            ?: 'Jl. Cokrowijayan, Banyuraden, Gamping, Sleman, Daerah Istimewa Yogyakarta';

        $mapsQuery = urlencode($address);

        return view('public.kontak', [
            'waNumber'     => self::WHATSAPP_NUMBER,
            'waDisplay'    => self::WHATSAPP_DISPLAY,
            'waUrl'        => 'https://wa.me/' . self::WHATSAPP_NUMBER . '?text=' . rawurlencode('Halo Ndalem Cokro, saya ingin bertanya mengenai reservasi guest house.'),
            'email'        => self::CONTACT_EMAIL,
            'mailUrl'      => 'mailto:' . self::CONTACT_EMAIL . '?subject=' . rawurlencode('Pertanyaan Reservasi Guest House Ndalem Cokro'),
            'address'      => $address,
            'mapsUrl'      => 'https://www.google.com/maps/search/?api=1&query=' . $mapsQuery,
            'mapsEmbedUrl' => 'https://maps.google.com/maps?q=' . $mapsQuery . '&t=&z=15&ie=UTF8&iwloc=&output=embed',
            'ruteLangkah'  => [
                'Dari Tugu Jogja, arahkan kendaraan ke barat menyusuri Jl. Godean sejauh ± 3 km.',
                'Belok kiri menuju Jl. Titi Bumi, lalu belok kanan di pertigaan ke Jl. Titi Bumi Barat (melewati Waroeng Klangenan & Omah Kopi Cokrowijayan).',
                'Belok kanan di Gapura Jl. Cakra 1, lalu tepat sebelum Pos Ronda RT 01 belok kiri — Ndalem Cokro berada di sisi kanan jalan.',
            ],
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