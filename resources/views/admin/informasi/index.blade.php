@extends('layouts.admin')

@section('title', 'Beranda & Lokasi — Informasi Website')
@section('header_title', 'Informasi Website')

@section('content')
    @include('admin.informasi._tabs')

    <form method="POST" action="{{ route('admin.informasi.update') }}" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="grid gap-6 lg:grid-cols-12 items-start">
            {{-- Kolom Kiri: Teks Beranda & Lokasi --}}
            <section class="lg:col-span-7 rounded-2xl border border-[#ECE7DA] bg-white p-6 space-y-5">
                <div class="flex items-center justify-between gap-2 border-b border-[#F0EDE4] pb-3">
                    <div>
                        <p class="text-[10px] font-bold uppercase tracking-wider text-[#B59A5B]">Halaman Utama</p>
                        <h2 class="text-base font-bold text-[#24342B]">Judul, Deskripsi &amp; Lokasi</h2>
                    </div>
                    @if($updatedAt)
                        <span class="text-[11px] text-[#6B7268]">
                            Diperbarui {{ \Carbon\Carbon::parse($updatedAt)->format('d M Y, H:i') }}
                        </span>
                    @endif
                </div>

                <div class="space-y-4">
                    <div>
                        <label for="judul_halaman" class="block text-xs font-bold text-[#24342B] mb-1.5">
                            Judul Utama Beranda <span class="text-[#B59A5B]">*</span>
                        </label>
                        <input id="judul_halaman" name="judul_halaman" type="text" maxlength="100" required
                               value="{{ old('judul_halaman', $headline) }}"
                               placeholder="Contoh: Nikmati Kehangatan Penginapan Khas Jogja"
                               class="w-full rounded-lg border border-[#E0DAC8] bg-white px-3.5 py-2.5 text-sm text-[#24342B] focus:outline-none focus:border-[#B59A5B]">
                        @error('judul_halaman')
                            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="konten_halaman" class="block text-xs font-bold text-[#24342B] mb-1.5">
                            Deskripsi Singkat Beranda <span class="text-[#B59A5B]">*</span>
                        </label>
                        <textarea id="konten_halaman" name="konten_halaman" rows="4" required
                                  placeholder="Teks pengantar singkat di bawah judul hero Beranda..."
                                  class="w-full rounded-lg border border-[#E0DAC8] bg-white px-3.5 py-2.5 text-sm text-[#24342B] focus:outline-none focus:border-[#B59A5B]">{{ old('konten_halaman', $description) }}</textarea>
                        @error('konten_halaman')
                            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="lokasi" class="block text-xs font-bold text-[#24342B] mb-1.5">Alamat / Lokasi</label>
                        <input id="lokasi" name="lokasi" type="text" maxlength="255"
                               value="{{ old('lokasi', $location) }}"
                               placeholder="Jl. Cokrowijayan, Banyuraden, Gamping, Sleman, DIY"
                               class="w-full rounded-lg border border-[#E0DAC8] bg-white px-3.5 py-2.5 text-sm text-[#24342B] focus:outline-none focus:border-[#B59A5B]">
                        @error('lokasi')
                            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </section>

            {{-- Kolom Kanan: Foto Utama Beranda --}}
            <section class="lg:col-span-5 rounded-2xl border border-[#ECE7DA] bg-white p-6 space-y-4">
                <div class="border-b border-[#F0EDE4] pb-3">
                    <p class="text-[10px] font-bold uppercase tracking-wider text-[#B59A5B]">Media Hero</p>
                    <h2 class="text-base font-bold text-[#24342B]">Foto Utama Beranda</h2>
                </div>

                <div>
                    @if ($coverImageUrl)
                        <img id="img-preview" src="{{ $coverImageUrl }}" alt="Foto beranda Ndalem Cokro"
                             class="aspect-[4/3] w-full rounded-xl object-cover border border-[#ECE7DA]">
                    @else
                        <div id="img-preview"
                             class="flex aspect-[4/3] w-full items-center justify-center rounded-xl border-2 border-dashed border-[#E0DAC8] bg-[#F6F3EA] text-xs text-[#6B7268]">
                            Belum ada foto utama
                        </div>
                    @endif
                </div>

                <div>
                    <label for="gambar" class="block text-xs font-bold text-[#24342B] mb-1.5">Unggah / Ganti Foto</label>
                    <input id="gambar" name="gambar" type="file" accept=".jpg,.jpeg,.png"
                           class="block w-full rounded-lg border border-[#E0DAC8] bg-white px-3 py-2 text-xs text-[#24342B] file:mr-3 file:rounded-md file:border-0 file:bg-[#F6F3EA] file:px-3 file:py-1.5 file:text-xs file:font-semibold file:text-[#26382E] hover:file:bg-[#ECE7DA]">
                    <p class="mt-1.5 text-[11px] text-[#6B7268]">Format JPG / JPEG / PNG • Maksimal 2 MB.</p>
                    @error('gambar')
                        <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div class="pt-3 border-t border-[#F0EDE4] flex justify-end gap-2.5">
                    <a href="{{ route('admin.informasi.index') }}"
                       class="px-4 py-2.5 rounded-lg border border-[#E0DAC8] text-xs font-semibold text-[#6B7268] hover:text-[#24342B] transition">
                        Reset
                    </a>
                    <button type="submit"
                            class="px-5 py-2.5 rounded-lg bg-[#26382E] hover:bg-[#1D2C24] text-xs font-semibold text-white transition">
                        Simpan Beranda
                    </button>
                </div>
            </section>
        </div>
    </form>

    <script>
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
                    img.alt = 'Preview foto';
                    img.className = 'aspect-[4/3] w-full rounded-xl object-cover border border-[#ECE7DA]';
                    preview.replaceWith(img);
                }
            };
            reader.readAsDataURL(file);
        });
    </script>
@endsection