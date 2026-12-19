<?php

namespace App\Http\Controllers;

use App\Models\Fasilitas;
use App\Models\FotoRumah;
use App\Models\InformasiWeb;
use App\Models\Rumah;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class InformasiWebController extends Controller
{
    /**
     * Sub-halaman 1: Beranda & Lokasi
     */
    public function index(): View
    {
        $homepage = InformasiWeb::query()
            ->whereIn('kode_halaman', ['home', 'homepage', 'beranda'])
            ->first();

        $aboutPage    = InformasiWeb::query()->where('kode_halaman', 'about-us')->first();
        $locationPage = InformasiWeb::query()->where('kode_halaman', 'location')->first();

        $coverImageUrl = $this->resolvePublicImageUrl($homepage?->gambar ?? $aboutPage?->gambar);

        return view('admin.informasi.index', [
            'headline'      => $homepage?->judul_halaman
                ?? 'Nikmati Kehangatan & Kenyamanan Penginapan Khas Jogja',
            'description'   => $homepage?->konten_halaman
                ?? 'Suasana asri, fasilitas lengkap, dan lokasi strategis di Banyuraden, Gamping, Sleman, DIY.',
            'location'      => $locationPage?->konten_halaman
                ?? 'Jl. Cokrowijayan, Banyuraden, Gamping, Sleman, DIY',
            'coverImageUrl' => $coverImageUrl,
            'updatedAt'     => $homepage?->waktu_perubahan,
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

        $homepage = InformasiWeb::query()
            ->whereIn('kode_halaman', ['home', 'homepage', 'beranda'])
            ->first();

        $newImagePath = null;
        if ($request->hasFile('gambar') && $request->file('gambar')->isValid()) {
            $newImagePath = $request->file('gambar')->store('informasi', 'public');
            $this->deleteStoredFile($homepage?->gambar);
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
            ->with('success', 'Konten Beranda & Lokasi berhasil diperbarui.');
    }

    /**
     * Sub-halaman 2: Tentang Kami (about-us)
     */
    public function tentang(): View
    {
        $aboutPage = InformasiWeb::query()->where('kode_halaman', 'about-us')->first();

        return view('admin.informasi.tentang', [
            'title'         => $aboutPage?->judul_halaman
                ?? 'Ndalem Cokro — Penginapan Tenang 12 Menit dari Malioboro',
            'content'       => $aboutPage?->konten_halaman ?? '',
            'coverImageUrl' => $this->resolvePublicImageUrl($aboutPage?->gambar),
            'updatedAt'     => $aboutPage?->waktu_perubahan,
        ]);
    }

    public function updateTentang(Request $request): RedirectResponse
    {
        $request->validate([
            'judul_halaman'  => ['required', 'string', 'max:100'],
            'konten_halaman' => ['required', 'string'],
            'gambar'         => ['nullable', 'image', 'mimes:jpg,jpeg,png', 'max:2048'],
        ], [
            'judul_halaman.required'  => 'Judul halaman Tentang Kami wajib diisi.',
            'judul_halaman.max'       => 'Judul maksimal 100 karakter.',
            'konten_halaman.required' => 'Isi profil Tentang Kami wajib diisi.',
            'gambar.image'            => 'File harus berupa gambar.',
            'gambar.mimes'            => 'Format gambar harus JPG, JPEG, atau PNG.',
            'gambar.max'              => 'Ukuran gambar maksimal 2 MB.',
        ]);

        $adminId   = auth('admin')->id();
        $now       = now()->toDateTimeString();
        $aboutPage = InformasiWeb::query()->where('kode_halaman', 'about-us')->first();

        $newImagePath = null;
        if ($request->hasFile('gambar') && $request->file('gambar')->isValid()) {
            $newImagePath = $request->file('gambar')->store('informasi', 'public');
            $this->deleteStoredFile($aboutPage?->gambar);
        }

        if ($aboutPage !== null) {
            $aboutPage->id_admin        = $adminId;
            $aboutPage->judul_halaman   = $request->input('judul_halaman');
            $aboutPage->konten_halaman  = $request->input('konten_halaman');
            $aboutPage->waktu_perubahan = $now;
            if ($newImagePath !== null) {
                $aboutPage->gambar = $newImagePath;
            }
            $aboutPage->save();
        } else {
            InformasiWeb::query()->create([
                'id_admin'        => $adminId,
                'kode_halaman'    => 'about-us',
                'judul_halaman'   => $request->input('judul_halaman'),
                'konten_halaman'  => $request->input('konten_halaman'),
                'gambar'          => $newImagePath,
                'waktu_perubahan' => $now,
            ]);
        }

        return redirect()->route('admin.informasi.tentang')
            ->with('success', 'Halaman Tentang Kami berhasil diperbarui.');
    }

    /**
     * Sub-halaman 3: Daftar Unit Rumah & Fasilitas
     */
    public function rumahIndex(): View
    {
        $houses = Rumah::query()
            ->withCount(['fotoRumah', 'fasilitas'])
            ->orderBy('nama_rumah')
            ->get()
            ->each(function (Rumah $house): void {
                $house->cover_url = $this->resolvePublicImageUrl($house->foto_utama);
            });

        return view('admin.informasi.rumah-index', compact('houses'));
    }

    /**
     * Form Tambah Unit Rumah Baru
     */
    public function createRumah(): View
    {
        return view('admin.informasi.rumah-form', [
            'rumah'                => null,
            'coverImageUrl'        => null,
            'fasilitasList'        => Fasilitas::query()->orderBy('nama_fasilitas')->get(),
            'selectedFasilitasIds' => [],
            'galeriFoto'           => collect(),
        ]);
    }

    public function storeRumah(Request $request): RedirectResponse
    {
        $validated = $this->validateRumahRequest($request);
        $adminId   = auth('admin')->id();

        $fotoUtamaPath = null;
        if ($request->hasFile('foto_utama') && $request->file('foto_utama')->isValid()) {
            $fotoUtamaPath = $request->file('foto_utama')->store('rumah/utama', 'public');
        }

        $rumah = Rumah::query()->create([
            'id_admin'        => $adminId,
            'nama_rumah'      => $validated['nama_rumah'],
            'harga_per_malam' => $validated['harga_per_malam'],
            'kapasitas_tamu'  => $validated['kapasitas_tamu'],
            'deskripsi'       => $validated['deskripsi'] ?? null,
            'status_aktif'    => (bool) $validated['status_aktif'],
            'foto_utama'      => $fotoUtamaPath,
        ]);

        $this->syncFacilities($rumah, $request, $adminId);

        return redirect()->route('admin.informasi.rumah.edit', $rumah->id_rumah)
            ->with('success', 'Unit "' . $rumah->nama_rumah . '" berhasil ditambahkan. Sekarang Anda dapat mengunggah galeri foto tambahan.');
    }

    /**
     * Form Kelola 1 Unit Rumah (Edit Data, Foto Utama, Fasilitas, dan Galeri foto_rumah)
     */
    public function editRumah(int $id_rumah): View
    {
        $rumah = Rumah::query()
            ->with(['fasilitas', 'fotoRumah' => fn ($q) => $q->orderBy('id_foto')])
            ->findOrFail($id_rumah);

        $galeriFoto = $rumah->fotoRumah->map(function (FotoRumah $foto) {
            $foto->resolved_url = $this->resolvePublicImageUrl($foto->url_foto);
            return $foto;
        });

        return view('admin.informasi.rumah-form', [
            'rumah'                => $rumah,
            'coverImageUrl'        => $this->resolvePublicImageUrl($rumah->foto_utama),
            'fasilitasList'        => Fasilitas::query()->orderBy('nama_fasilitas')->get(),
            'selectedFasilitasIds' => $rumah->fasilitas->pluck('id_fasilitas')->all(),
            'galeriFoto'           => $galeriFoto,
        ]);
    }

    public function updateRumah(Request $request, int $id_rumah): RedirectResponse
    {
        $rumah     = Rumah::query()->findOrFail($id_rumah);
        $validated = $this->validateRumahRequest($request);
        $adminId   = auth('admin')->id();

        if ($request->hasFile('foto_utama') && $request->file('foto_utama')->isValid()) {
            $newFotoPath = $request->file('foto_utama')->store('rumah/utama', 'public');
            $this->deleteStoredFile($rumah->foto_utama);
            $rumah->foto_utama = $newFotoPath;
        }

        $rumah->id_admin        = $adminId;
        $rumah->nama_rumah      = $validated['nama_rumah'];
        $rumah->harga_per_malam = $validated['harga_per_malam'];
        $rumah->kapasitas_tamu  = $validated['kapasitas_tamu'];
        $rumah->deskripsi       = $validated['deskripsi'] ?? null;
        $rumah->status_aktif    = (bool) $validated['status_aktif'];
        $rumah->save();

        $this->syncFacilities($rumah, $request, $adminId);

        return redirect()->route('admin.informasi.rumah.edit', $rumah->id_rumah)
            ->with('success', 'Data unit "' . $rumah->nama_rumah . '" dan fasilitas berhasil diperbarui.');
    }

    /**
     * Upload Foto Galeri Baru ke Tabel foto_rumah
     */
    public function storeFotoRumah(Request $request, int $id_rumah): RedirectResponse
    {
        $rumah = Rumah::query()->findOrFail($id_rumah);

        $request->validate([
            'foto_galeri' => ['required', 'image', 'mimes:jpg,jpeg,png', 'max:2048'],
            'keterangan'  => ['nullable', 'string', 'max:150'],
        ], [
            'foto_galeri.required' => 'Pilih file foto terlebih dahulu.',
            'foto_galeri.image'    => 'File galeri harus berupa gambar.',
            'foto_galeri.mimes'    => 'Format foto harus JPG, JPEG, atau PNG.',
            'foto_galeri.max'      => 'Ukuran foto maksimal 2 MB.',
            'keterangan.max'       => 'Keterangan maksimal 150 karakter.',
        ]);

        $path = $request->file('foto_galeri')->store('rumah/galeri', 'public');

        FotoRumah::query()->create([
            'id_rumah'   => $rumah->id_rumah,
            'url_foto'   => $path,
            'keterangan' => $request->input('keterangan') ?: 'Galeri ' . $rumah->nama_rumah,
        ]);

        return redirect()->route('admin.informasi.rumah.edit', $rumah->id_rumah)
            ->with('success', 'Foto galeri berhasil ditambahkan.');
    }

    /**
     * Hapus Foto Galeri dari Tabel foto_rumah & Storage
     */
    public function destroyFotoRumah(int $id_rumah, int $id_foto): RedirectResponse
    {
        $foto = FotoRumah::query()
            ->where('id_rumah', $id_rumah)
            ->where('id_foto', $id_foto)
            ->firstOrFail();

        $this->deleteStoredFile($foto->url_foto);
        $foto->delete();

        return redirect()->route('admin.informasi.rumah.edit', $id_rumah)
            ->with('success', 'Foto galeri berhasil dihapus.');
    }

    // ── Helpers ───────────────────────────────────────────────────────────────

    private function validateRumahRequest(Request $request): array
    {
        return $request->validate([
            'nama_rumah'      => ['required', 'string', 'max:100'],
            'harga_per_malam' => ['required', 'numeric', 'min:0'],
            'kapasitas_tamu'  => ['required', 'integer', 'min:1'],
            'deskripsi'       => ['nullable', 'string'],
            'status_aktif'    => ['required', 'boolean'],
            'foto_utama'      => ['nullable', 'image', 'mimes:jpg,jpeg,png', 'max:2048'],
            'fasilitas_ids'   => ['nullable', 'array'],
            'fasilitas_ids.*' => ['integer', 'exists:fasilitas,id_fasilitas'],
            'fasilitas_baru'  => ['nullable', 'string', 'max:255'],
        ], [
            'nama_rumah.required'      => 'Nama rumah wajib diisi.',
            'nama_rumah.max'           => 'Nama rumah maksimal 100 karakter.',
            'harga_per_malam.required' => 'Harga per malam wajib diisi.',
            'harga_per_malam.numeric'  => 'Harga per malam harus berupa angka.',
            'kapasitas_tamu.required'  => 'Kapasitas tamu wajib diisi.',
            'kapasitas_tamu.min'       => 'Kapasitas tamu minimal 1 orang.',
            'foto_utama.image'         => 'File foto utama harus berupa gambar.',
            'foto_utama.mimes'         => 'Format foto utama harus JPG, JPEG, atau PNG.',
            'foto_utama.max'           => 'Ukuran foto utama maksimal 2 MB.',
        ]);
    }

    private function syncFacilities(Rumah $rumah, Request $request, int $adminId): void
    {
        $selectedIds = array_map('intval', (array) $request->input('fasilitas_ids', []));

        // Jika admin mengetik fasilitas baru (dipisahkan koma), simpan ke tabel fasilitas lalu ikut dicentang
        $rawBaru = trim((string) $request->input('fasilitas_baru', ''));
        if ($rawBaru !== '') {
            $names = array_filter(array_map('trim', explode(',', $rawBaru)));
            foreach ($names as $name) {
                if (mb_strlen($name) > 100) {
                    $name = mb_substr($name, 0, 100);
                }
                $existing = Fasilitas::query()
                    ->whereRaw('LOWER(nama_fasilitas) = ?', [mb_strtolower($name)])
                    ->first();

                if (!$existing) {
                    $existing = Fasilitas::query()->create([
                        'id_admin'       => $adminId,
                        'nama_fasilitas' => $name,
                    ]);
                }

                $selectedIds[] = (int) $existing->id_fasilitas;
            }
        }

        $rumah->fasilitas()->sync(array_values(array_unique($selectedIds)));
    }

    private function resolvePublicImageUrl(?string $imagePath): ?string
    {
        if (!$imagePath) {
            return null;
        }

        if (str_starts_with($imagePath, 'http://') || str_starts_with($imagePath, 'https://')) {
            return $imagePath;
        }

        if (Storage::disk('public')->exists($imagePath)) {
            return asset('storage/' . $imagePath);
        }

        if (file_exists(public_path(ltrim($imagePath, '/')))) {
            return asset(ltrim($imagePath, '/'));
        }

        return null;
    }

    private function deleteStoredFile(?string $path): void
    {
        if (!$path || str_starts_with($path, 'http://') || str_starts_with($path, 'https://')) {
            return;
        }

        if (Storage::disk('public')->exists($path)) {
            Storage::disk('public')->delete($path);
        }
    }
}