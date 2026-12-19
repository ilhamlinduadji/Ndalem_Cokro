@extends('layouts.public')

@section('title', 'Rumah & Fasilitas — Ndalem Cokro Guest House Banyuraden')

@section('content')
    {{-- Header Banner Hijau Gelap --}}
    <section class="bg-[#153126] text-white py-14 sm:py-16">
        <div class="max-w-6xl mx-auto px-6">
            <p class="text-xs font-semibold tracking-[0.22em] uppercase text-[#D6A844] mb-3">
                KATALOG HUNIAN
            </p>
            <div class="flex flex-col lg:flex-row lg:items-end justify-between gap-6">
                <div class="max-w-2xl">
                    <h1 class="font-serif-display text-3xl sm:text-5xl font-bold leading-tight">
                        Rumah &amp; Fasilitas Ndalem Cokro
                    </h1>
                    <p class="mt-4 text-sm sm:text-base text-white/80 leading-relaxed">
                        Jelajahi pilihan unit sewa rumah utuh beserta galeri ruangan dan rincian fasilitas lengkap sebelum menentukan tanggal menginap Anda.
                    </p>
                </div>

                <a href="{{ \Illuminate\Support\Facades\Route::has('reservasi.index') ? route('reservasi.index') : url('/reservasi') }}"
                   class="inline-flex items-center justify-center px-6 py-3 rounded-md bg-[#D6A844] hover:bg-[#C29534] text-white text-xs sm:text-sm font-semibold transition shrink-0">
                    Buka Kalender Ketersediaan →
                </a>
            </div>
        </div>
    </section>

    {{-- Bar Filter & Pencarian Ringkas --}}
    <section class="bg-[#F6F3EA] pt-8 pb-4">
        <div class="max-w-6xl mx-auto px-6">
            <form method="GET" action="{{ route('public.rumah') }}"
                  class="rounded-2xl bg-white border border-[#ECE7DA] p-4 sm:p-5 grid grid-cols-1 md:grid-cols-12 gap-3.5 items-center shadow-sm">
                <div class="md:col-span-6">
                    <label for="filter-q" class="sr-only">Cari rumah atau fasilitas</label>
                    <input id="filter-q" type="text" name="q" value="{{ $keyword }}" maxlength="60"
                           placeholder="Cari nama unit atau fasilitas (misal: AC, Rooftop, Mushola)..."
                           class="w-full rounded-lg border border-[#E0DAC8] bg-[#FAF8F2] px-4 py-2.5 text-sm text-[#24342B] placeholder-[#8C8A7E] focus:bg-white focus:border-[#B59A5B] focus:outline-none">
                </div>

                <div class="md:col-span-4">
                    <label for="filter-urut" class="sr-only">Urutkan unit</label>
                    <select id="filter-urut" name="urut"
                            class="w-full rounded-lg border border-[#E0DAC8] bg-white px-3.5 py-2.5 text-sm text-[#24342B] focus:border-[#B59A5B] focus:outline-none">
                        <option value="nama" @selected($urut === 'nama')>Urutkan: Nama Unit (A–Z)</option>
                        <option value="termurah" @selected($urut === 'termurah')>Harga: Termurah ke Termahal</option>
                        <option value="termahal" @selected($urut === 'termahal')>Harga: Termahal ke Termurah</option>
                        <option value="kapasitas" @selected($urut === 'kapasitas')>Kapasitas Tamu Terbanyak</option>
                    </select>
                </div>

                <div class="md:col-span-2 flex gap-2">
                    <button type="submit"
                            class="flex-1 py-2.5 px-4 rounded-lg bg-[#26382E] hover:bg-[#1D2C24] text-white text-sm font-semibold transition">
                        Terapkan
                    </button>
                    @if($keyword !== '' || $urut !== 'nama')
                        <a href="{{ route('public.rumah') }}"
                           class="py-2.5 px-3 rounded-lg border border-[#D9D2C0] text-xs font-semibold text-[#6B7268] hover:text-[#24342B] flex items-center"
                           title="Reset filter">
                            Reset
                        </a>
                    @endif
                </div>
            </form>
        </div>
    </section>

    {{-- Daftar Detail Unit Rumah (100% Dinamis dari DB) --}}
    <section class="bg-[#F6F3EA] py-8 pb-20">
        <div class="max-w-6xl mx-auto px-6 space-y-10">
            @forelse ($houses as $rumah)
                @php
                    $items = $rumah->gallery_items;
                    $mainPhoto = $items[0];
                @endphp

                <article class="rounded-2xl border border-[#ECE7DA] bg-white overflow-hidden shadow-sm">
                    <div class="grid grid-cols-1 lg:grid-cols-12">
                        {{-- Kolom Kiri: Galeri Foto Interaktif --}}
                        <div class="lg:col-span-6 p-5 sm:p-6 bg-[#FAF8F2] border-b lg:border-b-0 lg:border-r border-[#ECE7DA] flex flex-col justify-between gap-4">
                            <div class="relative overflow-hidden rounded-xl border border-[#ECE7DA] bg-white">
                                <img id="main-photo-{{ $rumah->id_rumah }}"
                                     src="{{ $mainPhoto['url'] }}"
                                     alt="{{ $mainPhoto['keterangan'] }}"
                                     class="w-full h-72 sm:h-80 object-cover transition duration-300">
                                <div id="main-caption-{{ $rumah->id_rumah }}"
                                     class="absolute inset-x-0 bottom-0 bg-gradient-to-t from-[#153126]/85 via-[#153126]/45 to-transparent px-4 py-3 text-xs text-white">
                                    {{ $mainPhoto['keterangan'] }}
                                </div>
                            </div>

                            @if (count($items) > 1)
                                <div class="grid grid-cols-4 sm:grid-cols-5 gap-2.5">
                                    @foreach ($items as $idx => $photo)
                                        <button type="button"
                                                data-gallery-thumb
                                                data-target-img="main-photo-{{ $rumah->id_rumah }}"
                                                data-target-caption="main-caption-{{ $rumah->id_rumah }}"
                                                data-src="{{ $photo['url'] }}"
                                                data-caption="{{ $photo['keterangan'] }}"
                                                class="relative overflow-hidden rounded-lg border-2 {{ $idx === 0 ? 'border-[#B59A5B]' : 'border-transparent hover:border-[#D9D2C0]' }} focus:outline-none transition">
                                            <img src="{{ $photo['url'] }}"
                                                 alt="{{ $photo['keterangan'] }}"
                                                 class="w-full h-16 object-cover">
                                        </button>
                                    @endforeach
                                </div>
                            @endif
                        </div>

                        {{-- Kolom Kanan: Info Unit, Harga, Deskripsi & Fasilitas --}}
                        <div class="lg:col-span-6 p-6 sm:p-8 flex flex-col">
                            <div class="flex flex-wrap items-start justify-between gap-3 pb-4 border-b border-[#F0EDE4]">
                                <div>
                                    <span class="inline-block px-3 py-1 rounded-full bg-[#F6F3EA] text-[#B59A5B] text-[11px] font-bold uppercase tracking-wider mb-2">
                                        Sewa Rumah Utuh
                                    </span>
                                    <h2 class="font-serif-display text-2xl sm:text-3xl font-bold text-[#24342B]">
                                        {{ $rumah->nama_rumah }}
                                    </h2>
                                </div>

                                <div class="text-left sm:text-right">
                                    <p class="text-[11px] text-[#6B7268]">Mulai dari</p>
                                    <p class="text-xl sm:text-2xl font-extrabold text-[#1E6F43]">
                                        Rp {{ number_format((float) $rumah->harga_per_malam, 0, ',', '.') }}
                                    </p>
                                    <p class="text-xs text-[#6B7268]">per malam</p>
                                </div>
                            </div>

                            {{-- Ringkasan Kapasitas & Waktu --}}
                            <div class="mt-4 flex flex-wrap gap-2.5 text-xs text-[#24342B]">
                                <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-[#F6F3EA] font-semibold">
                                    Kapasitas Maks. {{ $rumah->kapasitas_tamu }} Tamu
                                </span>
                                <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-[#F6F3EA]">
                                    Check-in 14:00 • Check-out 11:00 WIB
                                </span>
                                <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-[#F6F3EA]">
                                    {{ count($items) }} Foto Tersedia
                                </span>
                            </div>

                            {{-- Deskripsi Unit --}}
                            <p class="mt-5 text-sm leading-7 text-[#4B5851]">
                                {{ $rumah->deskripsi ?: 'Hunian nyaman bergaya Jawa modern di Banyuraden, Sleman. Cocok untuk menginap bersama keluarga besar maupun rombongan dengan suasana tenang dan akses strategis ke pusat Kota Yogyakarta.' }}
                            </p>

                            {{-- Daftar Fasilitas --}}
                            <div class="mt-6">
                                <h3 class="text-xs font-bold uppercase tracking-wider text-[#B59A5B] mb-3">
                                    Fasilitas Tersedia
                                </h3>

                                @if ($rumah->fasilitas->isNotEmpty())
                                    <div class="flex flex-wrap gap-2">
                                        @foreach ($rumah->fasilitas as $fasilitas)
                                            <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full border border-[#ECE7DA] bg-[#FAF8F2] text-xs font-medium text-[#24342B]">
                                                <span class="text-[#1E6F43] font-bold">✓</span>
                                                {{ $fasilitas->nama_fasilitas }}
                                            </span>
                                        @endforeach
                                    </div>
                                @else
                                    <p class="text-xs text-[#6B7268]">
                                        Dilengkapi fasilitas dasar penginapan lengkap (kamar tidur ber-AC, ruang keluarga, dapur, dan area parkir).
                                    </p>
                                @endif
                            </div>

                            {{-- Tombol Aksi --}}
                            <div class="mt-auto pt-7 flex flex-wrap items-center gap-3">
                                <a href="{{ \Illuminate\Support\Facades\Route::has('reservasi.index') ? route('reservasi.index', ['rumah' => $rumah->id_rumah]) : url('/reservasi') }}"
                                   class="flex-1 sm:flex-none inline-flex items-center justify-center px-6 py-3 rounded-lg bg-[#26382E] hover:bg-[#1D2C24] text-white text-sm font-semibold transition">
                                    Pilih &amp; Cek Jadwal Kosong
                                </a>
                                <a href="{{ \Illuminate\Support\Facades\Route::has('public.faq') ? route('public.faq') : url('/faq') }}"
                                   class="inline-flex items-center justify-center px-5 py-3 rounded-lg border border-[#D9D2C0] hover:bg-[#FAF8F2] text-[#24342B] text-xs sm:text-sm font-semibold transition">
                                    Ketentuan Menginap
                                </a>
                            </div>
                        </div>
                    </div>
                </article>
            @empty
                <div class="rounded-2xl border border-[#ECE7DA] bg-white p-12 text-center space-y-3">
                    <h2 class="font-serif-display text-2xl font-bold text-[#24342B]">Unit Tidak Ditemukan</h2>
                    <p class="text-sm text-[#6B7268]">
                        Tidak ada unit rumah aktif yang cocok dengan pencarian Anda. Coba kata kunci lain atau tampilkan semua unit.
                    </p>
                    <div class="pt-2">
                        <a href="{{ route('public.rumah') }}"
                           class="inline-flex px-5 py-2.5 rounded-lg bg-[#26382E] text-white text-xs font-semibold hover:bg-[#1D2C24] transition">
                            Tampilkan Semua Unit
                        </a>
                    </div>
                </div>
            @endforelse
        </div>
    </section>
@endsection

@push('scripts')
<script>
    document.querySelectorAll('[data-gallery-thumb]').forEach((btn) => {
        btn.addEventListener('click', () => {
            const imgEl = document.getElementById(btn.dataset.targetImg);
            const capEl = document.getElementById(btn.dataset.targetCaption);
            if (imgEl && btn.dataset.src) {
                imgEl.src = btn.dataset.src;
                imgEl.alt = btn.dataset.caption || '';
            }
            if (capEl && btn.dataset.caption) {
                capEl.textContent = btn.dataset.caption;
            }

            const siblingWrap = btn.parentElement;
            if (siblingWrap) {
                siblingWrap.querySelectorAll('[data-gallery-thumb]').forEach((item) => {
                    item.classList.remove('border-[#B59A5B]');
                    item.classList.add('border-transparent');
                });
            }
            btn.classList.remove('border-transparent');
            btn.classList.add('border-[#B59A5B]');
        });
    });
</script>
@endpush