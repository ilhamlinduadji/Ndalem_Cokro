<?php

namespace App\Http\Controllers;

use App\Models\InformasiWeb;
use App\Models\Rumah;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class KelolaWebController extends Controller
{
    public function index(): View
    {
        $homepage = InformasiWeb::query()->where('kode_halaman', 'home')->first()
            ?? InformasiWeb::query()->where('kode_halaman', 'homepage')->first()
            ?? InformasiWeb::query()->where('kode_halaman', 'beranda')->first();
        $aboutPage = InformasiWeb::query()->where('kode_halaman', 'about-us')->first();
        $locationPage = InformasiWeb::query()->where('kode_halaman', 'location')->first();
        $imagePath = $homepage?->gambar ?? $aboutPage?->gambar;
        $coverImageUrl = $imagePath !== null && Storage::disk('public')->exists($imagePath)
            ? asset('storage/'.$imagePath)
            : null;

        return view('admin.kelola-web.index', [
            'homepage' => $homepage,
            'headline' => $homepage?->judul_halaman ?? 'Nikmati Kehangatan & Kenyamanan Penginapan Khas Jogja',
            'description' => $homepage?->konten_halaman ?? $aboutPage?->konten_halaman
                ?? 'Suasana asri, fasilitas lengkap, dan lokasi strategis di Banyuraden, Gamping, Sleman, DIY. Cek jadwal ketersediaan dan reservasi online dengan mudah.',
            'location' => $locationPage?->konten_halaman ?? 'Banyuraden, Gamping, Sleman, DIY',
            'coverImageUrl' => $coverImageUrl,
            'houses' => Rumah::query()->where('status_aktif', true)->orderBy('nama_rumah')->get(),
        ]);
    }
}
