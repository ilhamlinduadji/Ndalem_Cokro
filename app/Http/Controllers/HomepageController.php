<?php

namespace App\Http\Controllers;

use App\Models\InformasiWeb;
use App\Models\Rumah;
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

        $heroImage = $this->resolveHeroImage(
            $heroInformation?->gambar ?? $aboutInformation?->gambar
        );
        $houses = Rumah::query()
            ->with('fasilitas')
            ->where('status_aktif', true)
            ->orderBy('nama_rumah')
            ->limit(3)
            ->get();

        return view('public.home', [
            'heroTitle' => $heroInformation?->judul_halaman
                ?? 'Nikmati Kehangatan & Kenyamanan Penginapan Khas Jogja',
            'heroImage' => $heroImage,
            'aboutTitle' => $aboutInformation?->judul_halaman
                ?? 'Tentang Ndalem Cokro',
            'aboutDescription' => $aboutInformation?->konten_halaman
                ?? 'Guest house nyaman bergaya Jawa modern di Gamping, Sleman.',
            'locationDescription' => $locationInformation?->konten_halaman
                ?? 'Cokrowijayan, Banyuraden, Gamping, Sleman, Daerah Istimewa Yogyakarta.',
            'houses' => $houses,
            'whatsappUrl' => 'https://wa.me/6281234567890',
        ]);
    }

    private function resolveHeroImage(?string $imagePath): string
    {
        if ($imagePath) {
            if (str_starts_with($imagePath, 'http://') || str_starts_with($imagePath, 'https://')) {
                return $imagePath;
            }

            if (Storage::disk('public')->exists($imagePath)) {
                return asset('storage/'.$imagePath);
            }

            if (file_exists(public_path(ltrim($imagePath, '/')))) {
                return asset(ltrim($imagePath, '/'));
            }
        }

        return 'https://images.unsplash.com/photo-1566073771259-6a8506099945'
            .'?auto=format&fit=crop&w=1200&q=85';
    }
}
