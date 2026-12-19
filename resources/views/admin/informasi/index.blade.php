@extends('layouts.admin')

@section('title', 'Informasi Website — Ndalem Cokro')
@section('header_title', 'Informasi Website')

@section('content')

{{-- ── Form Konten Website ─────────────────────────────────────────────── --}}
<form
    method="POST"
    action="{{ route('admin.informasi.update') }}"
    enctype="multipart/form-data"
    id="form-informasi"
>
    @csrf
    @method('PUT')

    <div class="grid gap-6 lg:grid-cols-[1fr_280px]">

        {{-- Kolom kiri: konten teks --}}
        <section class="rounded-2xl border border-[#ECE7DA] bg-white p-6">
            <div class="mb-5">
                <p class="mb-1 text-[9px] font-bold uppercase tracking-wider text-[#6B7268]">Konten Beranda</p>
                <h2 class="text-[16px] font-bold text-[#24342B]">Profil & Deskripsi</h2>
            </div>

            <div class="grid gap-4">

                {{-- Judul Utama --}}
                <div class="grid gap-1.5">
                    <label for="judul_halaman" class="text-[10px] font-bold text-[#24342B]">
                        Judul Utama <span class="text-[#B59A5B]">*</span>
                    </label>
                    <input
                        id="judul_halaman"
                        name="judul_halaman"
                        type="text"
                        maxlength="100"
                        required
                        value="{{ old('judul_halaman', $headline) }}"
                        placeholder="Contoh: Nikmati Kehangatan Penginapan Khas Jogja"
                        class="min-h-10 rounded-lg border border-[#E0DAC8] bg-white px-3 py-2 text-[12px] text-[#24342B] outline-none transition focus:border-[#B59A5B] {{ $errors->has('judul_halaman') ? 'border-red-400' : '' }}"
                    >
                    @error('judul_halaman')
                        <p class="text-[10px] text-[#c0392b]">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Deskripsi --}}
                <div class="grid gap-1.5">
                    <label for="konten_halaman" class="text-[10px] font-bold text-[#24342B]">
                        Deskripsi Singkat <span class="text-[#B59A5B]">*</span>
                    </label>
                    <textarea
                        id="konten_halaman"
                        name="konten_halaman"
                        rows="4"
                        required
                        placeholder="Deskripsi singkat yang tampil di homepage..."
                        class="rounded-lg border border-[#E0DAC8] bg-white px-3 py-2.5 text-[12px] text-[#24342B] outline-none transition focus:border-[#B59A5B] {{ $errors->has('konten_halaman') ? 'border-red-400' : '' }}"
                    >{{ old('konten_halaman', $description) }}</textarea>
                    @error('konten_halaman')
                        <p class="text-[10px] text-[#c0392b]">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Lokasi --}}
                <div class="grid gap-1.5">
                    <label for="lokasi" class="text-[10px] font-bold text-[#24342B]">Lokasi</label>
                    <input
                        id="lokasi"
                        name="lokasi"
                        type="text"
                        maxlength="255"
                        value="{{ old('lokasi', $location) }}"
                        placeholder="Contoh: Banyuraden, Gamping, Sleman, DIY"
                        class="min-h-10 rounded-lg border border-[#E0DAC8] bg-white px-3 py-2 text-[12px] text-[#24342B] outline-none transition focus:border-[#B59A5B] focus:ring-2 focus:ring-[#B59A5B]/20"
                    >
                </div>

            </div>
        </section>

        {{-- Kolom kanan: foto cover + tombol aksi --}}
        <section class="rounded-2xl border border-[#ECE7DA] bg-white p-6 flex flex-col">
            <div class="mb-4">
                <p class="mb-1 text-[9px] font-bold uppercase tracking-wider text-[#6B7268]">Foto Beranda</p>
                <h2 class="text-[16px] font-bold text-[#24342B]">Gambar Utama</h2>
            </div>

            {{-- Preview gambar saat ini --}}
            <div id="img-preview-wrap" class="mb-4">
                @if ($coverImageUrl)
                    <img
                        id="img-preview"
                        src="{{ $coverImageUrl }}"
                        alt="Foto beranda Ndalem Cokro"
                        class="aspect-4/3 w-full rounded-xl object-cover"
                    >
                @else
                    <div
                        id="img-preview"
                        class="flex aspect-4/3 w-full items-center justify-center rounded-xl border-2 border-dashed border-[#E0DAC8] bg-[#F6F3EA] text-[11px] text-[#6B7268]"
                    >
                        Belum ada foto
                    </div>
                @endif
            </div>

            <div class="grid gap-2 mb-6">
                <label for="gambar" class="text-[10px] font-bold text-[#24342B]">Ganti Foto</label>
                <input
                    id="gambar"
                    name="gambar"
                    type="file"
                    accept=".jpg,.jpeg,.png"
                    class="block w-full rounded-lg border border-[#E0DAC8] bg-white px-3 py-2 text-[11px] text-[#24342B] file:mr-3 file:rounded-md file:border-0 file:bg-[#F6F3EA] file:px-3 file:py-1.5 file:text-[10px] file:font-bold file:text-[#26382E] hover:file:bg-[#ECE7DA] {{ $errors->has('gambar') ? 'border-red-400' : '' }}"
                >
                <p class="text-[10px] text-[#6B7268]">JPG / JPEG / PNG · Maks. 2 MB · Rasio 4:3 dianjurkan</p>
                @error('gambar')
                    <p class="text-[10px] text-[#c0392b]">{{ $message }}</p>
                @enderror
            </div>

            {{-- Tombol aksi — rata kanan, nempel di bawah kolom foto --}}
            <div class="mt-auto flex gap-3 justify-end">
                <a
                    href="{{ route('admin.informasi.index') }}"
                    class="inline-flex h-10 items-center rounded-lg border border-[#E0DAC8] px-5 text-[11px] font-bold text-[#6B7268] hover:border-[#B59A5B] hover:text-[#B59A5B] transition"
                >
                    Batal
                </a>
                <button
                    type="submit"
                    class="h-10 rounded-lg bg-[#26382E] px-5 text-[11px] font-bold text-white hover:bg-[#1D2C24] transition"
                >
                    Simpan Informasi Website
                </button>
            </div>

        </section>

    </div>

</form>

{{-- ── Daftar Unit Rumah ───────────────────────────────────────────────── --}}
<section class="rounded-2xl border border-[#ECE7DA] bg-white p-6">
    <div class="mb-5">
        <p class="mb-1 text-[9px] font-bold uppercase tracking-wider text-[#6B7268]">Katalog Penginapan</p>
        <h2 class="text-[16px] font-bold text-[#24342B]">Unit & Harga per Malam</h2>
    </div>

    @if ($houses->isEmpty())
        <div class="flex flex-col items-center justify-center gap-2 py-12 text-center">
            <p class="text-[13px] font-semibold text-[#6B7268]">Belum ada unit rumah.</p>
        </div>
    @else
        <div class="grid gap-4 md:grid-cols-2 xl:grid-cols-3">
            @foreach ($houses as $house)
                <article class="rounded-xl border border-[#ECE7DA] p-4" id="house-card-{{ $house->id_rumah }}">
                    <div class="mb-3 flex items-start justify-between gap-2">
                        <div>
                            <p class="text-[12px] font-bold text-[#24342B]">{{ $house->nama_rumah }}</p>
                            <p class="text-[11px] text-[#B59A5B] font-semibold">Rp {{ number_format($house->harga_per_malam, 0, ',', '.') }} / malam</p>
                        </div>
                        <span @class([
                            'inline-flex items-center rounded-full px-2.5 py-1 text-[9px] font-bold whitespace-nowrap',
                            'bg-[#E8F4EB] text-[#287044]' => $house->status_aktif,
                            'bg-[#F0EFED] text-[#6B7268]' => !$house->status_aktif,
                        ])>{{ $house->status_aktif ? 'Aktif' : 'Nonaktif' }}</span>
                    </div>

                    <p class="mb-3 text-[10px] text-[#6B7268]">
                        Kapasitas: {{ $house->kapasitas_tamu }} tamu
                        @if ($house->deskripsi)
                            · {{ \Str::limit($house->deskripsi, 60) }}
                        @endif
                    </p>

                    {{-- Toggle form edit --}}
                    <button
                        type="button"
                        onclick="toggleEditForm({{ $house->id_rumah }})"
                        class="min-h-8 w-full rounded-lg border border-[#E0DAC8] text-[10px] font-bold text-[#26382E] hover:border-[#B59A5B] hover:text-[#B59A5B] transition"
                    >
                        Ubah Data Unit
                    </button>

                    {{-- Form edit rumah (tersembunyi) --}}
                    <form
                        id="form-rumah-{{ $house->id_rumah }}"
                        method="POST"
                        action="{{ route('admin.informasi.update-rumah', $house->id_rumah) }}"
                        class="mt-4 hidden"
                    >
                        @csrf
                        @method('PUT')

                        <div class="grid gap-3">
                            <div class="grid gap-1">
                                <label class="text-[9px] font-bold text-[#24342B]">Nama Rumah</label>
                                <input
                                    name="nama_rumah"
                                    type="text"
                                    maxlength="100"
                                    required
                                    value="{{ old('nama_rumah', $house->nama_rumah) }}"
                                    class="min-h-9 rounded-lg border border-[#E0DAC8] bg-white px-2.5 text-[11px] text-[#24342B] outline-none focus:border-[#B59A5B] focus:ring-1 focus:ring-[#B59A5B]/20"
                                >
                            </div>
                            <div class="grid grid-cols-2 gap-2">
                                <div class="grid gap-1">
                                    <label class="text-[9px] font-bold text-[#24342B]">Harga / Malam (Rp)</label>
                                    <input
                                        name="harga_per_malam"
                                        type="number"
                                        min="0"
                                        required
                                        value="{{ old('harga_per_malam', $house->harga_per_malam) }}"
                                        class="min-h-9 rounded-lg border border-[#E0DAC8] bg-white px-2.5 text-[11px] text-[#24342B] outline-none focus:border-[#B59A5B] focus:ring-1 focus:ring-[#B59A5B]/20"
                                    >
                                </div>
                                <div class="grid gap-1">
                                    <label class="text-[9px] font-bold text-[#24342B]">Kapasitas Tamu</label>
                                    <input
                                        name="kapasitas_tamu"
                                        type="number"
                                        min="1"
                                        required
                                        value="{{ old('kapasitas_tamu', $house->kapasitas_tamu) }}"
                                        class="min-h-9 rounded-lg border border-[#E0DAC8] bg-white px-2.5 text-[11px] text-[#24342B] outline-none focus:border-[#B59A5B] focus:ring-1 focus:ring-[#B59A5B]/20"
                                    >
                                </div>
                            </div>
                            <div class="grid gap-1">
                                <label class="text-[9px] font-bold text-[#24342B]">Deskripsi</label>
                                <textarea
                                    name="deskripsi"
                                    rows="2"
                                    class="rounded-lg border border-[#E0DAC8] bg-white px-2.5 py-2 text-[11px] text-[#24342B] outline-none focus:border-[#B59A5B] focus:ring-1 focus:ring-[#B59A5B]/20"
                                >{{ old('deskripsi', $house->deskripsi) }}</textarea>
                            </div>
                            <div class="grid gap-1">
                                <label class="text-[9px] font-bold text-[#24342B]">Status</label>
                                <select
                                    name="status_aktif"
                                    class="min-h-9 rounded-lg border border-[#E0DAC8] bg-white px-2.5 text-[11px] text-[#24342B] outline-none focus:border-[#B59A5B] focus:ring-1 focus:ring-[#B59A5B]/20"
                                >
                                    <option value="1" @selected(old('status_aktif', $house->status_aktif) == 1)>Aktif</option>
                                    <option value="0" @selected(old('status_aktif', $house->status_aktif) == 0)>Nonaktif</option>
                                </select>
                            </div>
                            <div class="flex gap-2 pt-1">
                                <button
                                    type="submit"
                                    class="min-h-8 flex-1 rounded-lg bg-[#26382E] text-[10px] font-bold text-white hover:bg-[#1D2C24] transition"
                                >
                                    Simpan
                                </button>
                                <button
                                    type="button"
                                    onclick="toggleEditForm({{ $house->id_rumah }})"
                                    class="min-h-8 rounded-lg border border-[#E0DAC8] px-3 text-[10px] font-bold text-[#6B7268] hover:border-[#B59A5B] transition"
                                >
                                    Batal
                                </button>
                            </div>
                        </div>
                    </form>
                </article>
            @endforeach
        </div>
    @endif
</section>

{{-- ── Script ───────────────────────────────────────────────────────────── --}}
<script>
function toggleEditForm(id) {
    const form = document.getElementById('form-rumah-' + id);
    if (form) {
        form.classList.toggle('hidden');
    }
}

// Preview gambar sebelum upload
document.getElementById('gambar')?.addEventListener('change', function (e) {
    const file = e.target.files[0];
    if (!file) return;

    const preview = document.getElementById('img-preview');
    if (!preview) return;

    const reader = new FileReader();
    reader.onload = function (ev) {
        if (preview.tagName === 'IMG') {
            preview.src = ev.target.result;
        } else {
            const img = document.createElement('img');
            img.id = 'img-preview';
            img.src = ev.target.result;
            img.alt = 'Preview foto baru';
            img.className = 'aspect-4/3 w-full rounded-xl object-cover';
            preview.replaceWith(img);
        }
    };
    reader.readAsDataURL(file);
});
</script>

@endsection
