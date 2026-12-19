<?php

namespace App\Http\Controllers;

use App\Models\InformasiWeb;
use App\Models\Rumah;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class InformasiWebController extends Controller
{
    public function index(): View
    {
        $homepage = InformasiWeb::query()->where('kode_halaman', 'home')->first()
            ?? InformasiWeb::query()->where('kode_halaman', 'homepage')->first()
            ?? InformasiWeb::query()->where('kode_halaman', 'beranda')->first();

        $aboutPage    = InformasiWeb::query()->where('kode_halaman', 'about-us')->first();
        $locationPage = InformasiWeb::query()->where('kode_halaman', 'location')->first();

        $imagePath     = $homepage?->gambar ?? $aboutPage?->gambar;
        $coverImageUrl = ($imagePath !== null && Storage::disk('public')->exists($imagePath))
            ? asset('storage/' . $imagePath)
            : null;

        return view('admin.informasi.index', [
            'homepage'      => $homepage,
            'aboutPage'     => $aboutPage,
            'locationPage'  => $locationPage,
            'headline'      => $homepage?->judul_halaman
                ?? 'Nikmati Kehangatan & Kenyamanan Penginapan Khas Jogja',
            'description'   => $homepage?->konten_halaman
                ?? $aboutPage?->konten_halaman
                ?? 'Suasana asri, fasilitas lengkap, dan lokasi strategis di Banyuraden, Gamping, Sleman, DIY.',
            'location'      => $locationPage?->konten_halaman ?? 'Banyuraden, Gamping, Sleman, DIY',
            'coverImageUrl' => $coverImageUrl,
            'houses'        => Rumah::query()->orderBy('nama_rumah')->get(),
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        $request->validate([
            'judul_halaman'  => ['required', 'string', 'max:100'],
            'konten_halaman' => ['required', 'string'],
            'lokasi'         => ['nullable', 'string', 'max:255'],
            'gambar'         => ['nullable', 'image', 'mimes:jpg,jpeg,png', 'max:2048'],
        ], [
            'judul_halaman.required'  => 'Judul utama wajib diisi.',
            'judul_halaman.max'       => 'Judul utama maksimal 100 karakter.',
            'konten_halaman.required' => 'Deskripsi singkat wajib diisi.',
            'gambar.image'            => 'File harus berupa gambar.',
            'gambar.mimes'            => 'Format gambar harus JPG, JPEG, atau PNG.',
            'gambar.max'              => 'Ukuran gambar maksimal 2 MB.',
        ]);

        $adminId = auth('admin')->id();
        $now     = now()->toDateTimeString();

        $homepage = InformasiWeb::query()->where('kode_halaman', 'home')->first()
            ?? InformasiWeb::query()->where('kode_halaman', 'homepage')->first()
            ?? InformasiWeb::query()->where('kode_halaman', 'beranda')->first();

        $newImagePath = null;

        if ($request->hasFile('gambar') && $request->file('gambar')->isValid()) {
            $newImagePath = $request->file('gambar')->store('informasi', 'public');

            if ($homepage?->gambar !== null && Storage::disk('public')->exists($homepage->gambar)) {
                Storage::disk('public')->delete($homepage->gambar);
            }
        }

        if ($homepage !== null) {
            $homepage->id_admin        = $adminId;
            $homepage->judul_halaman   = $request->input('judul_halaman');
            $homepage->konten_halaman  = $request->input('konten_halaman');
            $homepage->waktu_perubahan = $now;
            if ($newImagePath !== null) {
                $homepage->gambar = $newImagePath;
            }
            $homepage->save();
        } else {
            InformasiWeb::query()->create([
                'id_admin'        => $adminId,
                'kode_halaman'    => 'home',
                'judul_halaman'   => $request->input('judul_halaman'),
                'konten_halaman'  => $request->input('konten_halaman'),
                'gambar'          => $newImagePath,
                'waktu_perubahan' => $now,
            ]);
        }

        if ($request->filled('lokasi')) {
            $locationPage = InformasiWeb::query()->where('kode_halaman', 'location')->first();
            if ($locationPage !== null) {
                $locationPage->id_admin        = $adminId;
                $locationPage->konten_halaman  = $request->input('lokasi');
                $locationPage->waktu_perubahan = $now;
                $locationPage->save();
            } else {
                InformasiWeb::query()->create([
                    'id_admin'        => $adminId,
                    'kode_halaman'    => 'location',
                    'judul_halaman'   => 'Lokasi',
                    'konten_halaman'  => $request->input('lokasi'),
                    'gambar'          => null,
                    'waktu_perubahan' => $now,
                ]);
            }
        }

        return redirect()->route('admin.informasi.index')
            ->with('success', 'Informasi website berhasil diperbarui.');
    }

    public function updateRumah(Request $request, int $id_rumah): RedirectResponse
    {
        $rumah = Rumah::query()->findOrFail($id_rumah);

        $request->validate([
            'nama_rumah'      => ['required', 'string', 'max:100'],
            'harga_per_malam' => ['required', 'numeric', 'min:0'],
            'kapasitas_tamu'  => ['required', 'integer', 'min:1'],
            'deskripsi'       => ['nullable', 'string'],
            'status_aktif'    => ['required', 'boolean'],
        ], [
            'nama_rumah.required'      => 'Nama rumah wajib diisi.',
            'nama_rumah.max'           => 'Nama rumah maksimal 100 karakter.',
            'harga_per_malam.required' => 'Harga per malam wajib diisi.',
            'harga_per_malam.numeric'  => 'Harga per malam harus berupa angka.',
            'harga_per_malam.min'      => 'Harga per malam tidak boleh negatif.',
            'kapasitas_tamu.required'  => 'Kapasitas tamu wajib diisi.',
            'kapasitas_tamu.integer'   => 'Kapasitas tamu harus berupa angka bulat.',
            'kapasitas_tamu.min'       => 'Kapasitas tamu minimal 1 orang.',
            'status_aktif.required'    => 'Status aktif wajib dipilih.',
        ]);

        $rumah->id_admin        = auth('admin')->id();
        $rumah->nama_rumah      = $request->input('nama_rumah');
        $rumah->harga_per_malam = $request->input('harga_per_malam');
        $rumah->kapasitas_tamu  = $request->input('kapasitas_tamu');
        $rumah->deskripsi       = $request->input('deskripsi');
        $rumah->status_aktif    = (bool) $request->input('status_aktif');
        $rumah->save();

        return redirect()->route('admin.informasi.index')
            ->with('success', 'Data unit "' . $rumah->nama_rumah . '" berhasil diperbarui.');
    }
}
