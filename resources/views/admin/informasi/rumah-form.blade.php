@extends('layouts.admin')

@section('title', ($rumah ? 'Kelola ' . $rumah->nama_rumah : 'Tambah Unit Rumah') . ' — Informasi Website')
@section('header_title', 'Informasi Website')

@section('content')
    @include('admin.informasi._tabs')

    <div>
        <a href="{{ route('admin.informasi.rumah.index') }}"
           class="inline-flex items-center text-xs font-medium text-[#6B7268] hover:text-[#24342B] mb-1">
            ← Kembali ke daftar unit rumah
        </a>
        <h2 class="text-xl font-bold text-[#24342B]">
            {{ $rumah ? 'Kelola Unit: ' . $rumah->nama_rumah : 'Tambah Unit Rumah Baru' }}
        </h2>
    </div>

    <div class="grid gap-6 lg:grid-cols-12 items-start">
        {{-- KOLOM KIRI: Form Data Unit, Foto Utama & Centang Fasilitas --}}
        <form method="POST"
              action="{{ $rumah ? route('admin.informasi.rumah.update', $rumah->id_rumah) : route('admin.informasi.rumah.store') }}"
              enctype="multipart/form-data"
              class="lg:col-span-7 space-y-6">
            @csrf
            @if ($rumah)
                @method('PUT')
            @endif

            {{-- Kartu 1: Informasi Dasar & Foto Utama --}}
            <section class="rounded-2xl border border-[#ECE7DA] bg-white p-6 space-y-4">
                <h3 class="text-base font-bold text-[#24342B] border-b border-[#F0EDE4] pb-3">
                    Informasi Unit &amp; Foto Utama
                </h3>

                <div>
                    <label for="nama_rumah" class="block text-xs font-bold text-[#24342B] mb-1.5">
                        Nama Unit Rumah <span class="text-[#B59A5B]">*</span>
                    </label>
                    <input id="nama_rumah" name="nama_rumah" type="text" maxlength="100" required
                           value="{{ old('nama_rumah', $rumah?->nama_rumah) }}"
                           placeholder="Contoh: Ndalem Cokro 2"
                           class="w-full rounded-lg border border-[#E0DAC8] bg-white px-3.5 py-2.5 text-sm text-[#24342B] focus:outline-none focus:border-[#B59A5B]">
                    @error('nama_rumah')
                        <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                    <div>
                        <label for="harga_per_malam" class="block text-xs font-bold text-[#24342B] mb-1.5">
                            Harga / Malam (Rp) <span class="text-[#B59A5B]">*</span>
                        </label>
                        <input id="harga_per_malam" name="harga_per_malam" type="number" min="0" required
                               value="{{ old('harga_per_malam', $rumah?->harga_per_malam) }}"
                               placeholder="650000"
                               class="w-full rounded-lg border border-[#E0DAC8] bg-white px-3.5 py-2.5 text-sm text-[#24342B] focus:outline-none focus:border-[#B59A5B]">
                        @error('harga_per_malam')
                            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="kapasitas_tamu" class="block text-xs font-bold text-[#24342B] mb-1.5">
                            Kapasitas Tamu <span class="text-[#B59A5B]">*</span>
                        </label>
                        <input id="kapasitas_tamu" name="kapasitas_tamu" type="number" min="1" required
                               value="{{ old('kapasitas_tamu', $rumah?->kapasitas_tamu ?? 10) }}"
                               class="w-full rounded-lg border border-[#E0DAC8] bg-white px-3.5 py-2.5 text-sm text-[#24342B] focus:outline-none focus:border-[#B59A5B]">
                        @error('kapasitas_tamu')
                            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="status_aktif" class="block text-xs font-bold text-[#24342B] mb-1.5">Status Unit</label>
                        <select id="status_aktif" name="status_aktif"
                                class="w-full rounded-lg border border-[#E0DAC8] bg-white px-3.5 py-2.5 text-sm text-[#24342B] focus:outline-none focus:border-[#B59A5B]">
                            <option value="1" @selected(old('status_aktif', $rumah?->status_aktif ?? 1) == 1)>Aktif (Tampil)</option>
                            <option value="0" @selected(old('status_aktif', $rumah?->status_aktif ?? 1) == 0)>Nonaktif (Disembunyikan)</option>
                        </select>
                    </div>
                </div>

                <div>
                    <label for="deskripsi" class="block text-xs font-bold text-[#24342B] mb-1.5">Deskripsi Unit</label>
                    <textarea id="deskripsi" name="deskripsi" rows="4"
                              placeholder="Jelaskan jumlah kamar tidur, kamar mandi, parkir, dan keunggulan unit ini..."
                              class="w-full rounded-lg border border-[#E0DAC8] bg-white px-3.5 py-2.5 text-sm text-[#24342B] focus:outline-none focus:border-[#B59A5B]">{{ old('deskripsi', $rumah?->deskripsi) }}</textarea>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-12 gap-4 items-center pt-2">
                    <div class="sm:col-span-5">
                        @if ($coverImageUrl)
                            <img id="rumah-cover-preview" src="{{ $coverImageUrl }}" alt="Foto utama rumah"
                                 class="aspect-[4/3] w-full rounded-xl object-cover border border-[#ECE7DA]">
                        @else
                            <div id="rumah-cover-preview"
                                 class="flex aspect-[4/3] w-full items-center justify-center rounded-xl border-2 border-dashed border-[#E0DAC8] bg-[#F6F3EA] text-xs text-[#6B7268]">
                                Belum ada foto utama
                            </div>
                        @endif
                    </div>
                    <div class="sm:col-span-7">
                        <label for="foto_utama" class="block text-xs font-bold text-[#24342B] mb-1.5">Foto Utama Unit</label>
                        <input id="foto_utama" name="foto_utama" type="file" accept=".jpg,.jpeg,.png"
                               class="block w-full rounded-lg border border-[#E0DAC8] bg-white px-3 py-2 text-xs text-[#24342B] file:mr-3 file:rounded-md file:border-0 file:bg-[#F6F3EA] file:px-3 file:py-1.5 file:text-xs file:font-semibold file:text-[#26382E] hover:file:bg-[#ECE7DA]">
                        <p class="mt-1.5 text-[11px] text-[#6B7268]">JPG / JPEG / PNG • Maks. 2 MB. Tampil sebagai sampul kartu di Beranda &amp; Katalog.</p>
                        @error('foto_utama')
                            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </section>

            {{-- Kartu 2: Centang Fasilitas --}}
            <section class="rounded-2xl border border-[#ECE7DA] bg-white p-6 space-y-4">
                <h3 class="text-base font-bold text-[#24342B] border-b border-[#F0EDE4] pb-3">
                    Fasilitas Unit Rumah
                </h3>

                @php
                    $checkedIds = array_map('intval', (array) old('fasilitas_ids', $selectedFasilitasIds));
                @endphp

                @if ($fasilitasList->isEmpty())
                    <p class="text-xs text-[#6B7268]">Belum ada master fasilitas di database. Tambahkan di kolom bawah ini.</p>
                @else
                    <div class="grid grid-cols-2 sm:grid-cols-3 gap-2.5">
                        @foreach ($fasilitasList as $fasilitas)
                            <label class="flex items-center gap-2 rounded-lg border border-[#ECE7DA] px-3 py-2 text-xs text-[#24342B] hover:bg-[#FAF8F2] cursor-pointer">
                                <input type="checkbox" name="fasilitas_ids[]" value="{{ $fasilitas->id_fasilitas }}"
                                       @checked(in_array((int) $fasilitas->id_fasilitas, $checkedIds, true))
                                       class="rounded border-[#D9D2C0] text-[#26382E] focus:ring-[#B59A5B]">
                                <span>{{ $fasilitas->nama_fasilitas }}</span>
                            </label>
                        @endforeach
                    </div>
                @endif

                <div class="pt-2">
                    <label for="fasilitas_baru" class="block text-xs font-bold text-[#24342B] mb-1.5">
                        Tambah Fasilitas Baru (Opsional)
                    </label>
                    <input id="fasilitas_baru" name="fasilitas_baru" type="text"
                           value="{{ old('fasilitas_baru') }}"
                           placeholder="Pisahkan dengan koma, contoh: Mushola, Rooftop, Parkir 4 Mobil"
                           class="w-full rounded-lg border border-[#E0DAC8] bg-white px-3.5 py-2.5 text-sm text-[#24342B] focus:outline-none focus:border-[#B59A5B]">
                    <p class="mt-1 text-[11px] text-[#6B7268]">Fasilitas baru akan otomatis disimpan ke database dan langsung dicentang untuk unit ini.</p>
                </div>

                <div class="pt-4 border-t border-[#F0EDE4] flex justify-end gap-3">
                    <a href="{{ route('admin.informasi.rumah.index') }}"
                       class="px-4 py-2.5 rounded-lg border border-[#E0DAC8] text-xs font-semibold text-[#6B7268] hover:text-[#24342B] transition">
                        Batal
                    </a>
                    <button type="submit"
                            class="px-6 py-2.5 rounded-lg bg-[#26382E] hover:bg-[#1D2C24] text-xs font-semibold text-white transition">
                        {{ $rumah ? 'Simpan Perubahan Unit' : 'Simpan & Lanjut Upload Galeri' }}
                    </button>
                </div>
            </section>
        </form>

        {{-- KOLOM KANAN: Panel Terpisah Galeri foto_rumah (Bebas Konflik Form Bersarang) --}}
        <section class="lg:col-span-5 rounded-2xl border border-[#ECE7DA] bg-white p-6 space-y-5">
            <div class="border-b border-[#F0EDE4] pb-3">
                <p class="text-[10px] font-bold uppercase tracking-wider text-[#B59A5B]">Galeri Suasana</p>
                <h3 class="text-base font-bold text-[#24342B]">
                    Foto Tambahan (`foto_rumah`)
                    @if ($rumah)
                        <span class="text-xs font-normal text-[#6B7268]">({{ $galeriFoto->count() }})</span>
                    @endif
                </h3>
            </div>

            @if (!$rumah)
                <div class="rounded-xl bg-[#FAF8F2] border border-[#ECE7DA] p-5 text-xs leading-relaxed text-[#6B7268]">
                    Simpan data unit rumah terlebih dahulu di formulir sebelah kiri. Setelah tersimpan, panel unggah galeri foto tambahan akan langsung aktif di sini.
                </div>
            @else
                {{-- Form Upload Foto Galeri Baru --}}
                <form method="POST" action="{{ route('admin.informasi.rumah.foto.store', $rumah->id_rumah) }}"
                      enctype="multipart/form-data"
                      class="rounded-xl bg-[#FAF8F2] border border-[#ECE7DA] p-4 space-y-3">
                    @csrf

                    <div>
                        <label for="foto_galeri" class="block text-xs font-bold text-[#24342B] mb-1.5">
                            Pilih Foto Galeri <span class="text-[#B59A5B]">*</span>
                        </label>
                        <input id="foto_galeri" name="foto_galeri" type="file" accept=".jpg,.jpeg,.png" required
                               class="block w-full rounded-lg border border-[#E0DAC8] bg-white px-3 py-2 text-xs text-[#24342B] file:mr-3 file:rounded-md file:border-0 file:bg-[#F6F3EA] file:px-3 file:py-1.5 file:text-xs file:font-semibold file:text-[#26382E]">
                        @error('foto_galeri')
                            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="keterangan" class="block text-xs font-bold text-[#24342B] mb-1.5">Keterangan Foto</label>
                        <input id="keterangan" name="keterangan" type="text" maxlength="150"
                               value="{{ old('keterangan') }}"
                               placeholder="Contoh: Ruang keluarga luas / Area rooftop pagi hari"
                               class="w-full rounded-lg border border-[#E0DAC8] bg-white px-3 py-2 text-xs text-[#24342B] focus:outline-none focus:border-[#B59A5B]">
                    </div>

                    <button type="submit"
                            class="w-full py-2.5 px-4 rounded-lg bg-[#B59A5B] hover:bg-[#9E844A] text-xs font-semibold text-white transition">
                        + Unggah ke Galeri
                    </button>
                </form>

                {{-- Daftar Foto Galeri Saat Ini --}}
                @if ($galeriFoto->isEmpty())
                    <p class="text-xs text-center text-[#6B7268] py-4">
                        Belum ada foto galeri tambahan untuk unit ini.
                    </p>
                @else
                    <div class="grid grid-cols-2 gap-3">
                        @foreach ($galeriFoto as $foto)
                            <div class="rounded-xl border border-[#ECE7DA] overflow-hidden bg-white flex flex-col">
                                @if ($foto->resolved_url)
                                    <img src="{{ $foto->resolved_url }}" alt="{{ $foto->keterangan }}"
                                         class="aspect-[4/3] w-full object-cover">
                                @else
                                    <div class="aspect-[4/3] w-full bg-[#F6F3EA] flex items-center justify-center text-[11px] text-[#6B7268]">
                                        File tidak ditemukan
                                    </div>
                                @endif

                                <div class="p-2.5 flex flex-col flex-1 justify-between gap-2">
                                    <p class="text-[11px] text-[#4B5851] leading-snug">
                                        {{ $foto->keterangan ?: 'Tanpa keterangan' }}
                                    </p>

                                    <form method="POST"
                                          action="{{ route('admin.informasi.rumah.foto.destroy', [$rumah->id_rumah, $foto->id_foto]) }}"
                                          onsubmit="return confirm('Hapus foto ini dari galeri?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                                class="w-full py-1.5 rounded-md border border-red-200 text-[11px] font-semibold text-red-600 hover:bg-red-50 transition">
                                            Hapus Foto
                                        </button>
                                    </form>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            @endif
        </section>
    </div>

    <script>
        document.getElementById('foto_utama')?.addEventListener('change', function (e) {
            const file = e.target.files[0];
            if (!file) return;
            const preview = document.getElementById('rumah-cover-preview');
            if (!preview) return;
            const reader = new FileReader();
            reader.onload = function (ev) {
                if (preview.tagName === 'IMG') {
                    preview.src = ev.target.result;
                } else {
                    const img = document.createElement('img');
                    img.id = 'rumah-cover-preview';
                    img.src = ev.target.result;
                    img.alt = 'Preview foto utama';
                    img.className = 'aspect-[4/3] w-full rounded-xl object-cover border border-[#ECE7DA]';
                    preview.replaceWith(img);
                }
            };
            reader.readAsDataURL(file);
        });
    </script>
@endsection