@extends('layouts.public')

@section('title', 'Tentang Kami — Ndalem Cokro Guest House Banyuraden')

@section('content')
    {{-- Banner Aksen Hijau Gelap (Efek Overlap di Bawah Navbar Putih Solid) --}}
    <div class="bg-[#153126] h-40 sm:h-52 w-full"></div>

    {{-- Konten Editorial Utama --}}
    <article class="bg-white pb-20">
        <div class="max-w-4xl mx-auto px-6">
            {{-- Foto Utama (Naik Menimpa Banner Hijau) --}}
            <div class="-mt-28 sm:-mt-36 mb-8">
                <div class="overflow-hidden rounded-2xl shadow-xl border-4 border-white bg-[#F6F3EA]">
                    <img src="{{ $heroImage }}"
                         alt="{{ $title }}"
                         class="w-full h-64 sm:h-[420px] object-cover">
                </div>
            </div>

            {{-- Judul & Metadata Ringkas --}}
            <header class="border-b border-[#ECE7DA] pb-6 mb-8">
                <p class="text-xs font-semibold tracking-[0.22em] uppercase text-[#B59A5B] mb-2">
                    TENTANG KAMI
                </p>
                <h1 class="font-serif-display text-3xl sm:text-4xl font-bold leading-snug text-[#24342B]">
                    {{ $title }}
                </h1>
                <div class="mt-3 flex flex-wrap items-center gap-x-3 gap-y-1 text-xs text-[#6B7268]">
                    <span>{{ $locationText }}</span>
                    @if($updatedAt)
                        <span>•</span>
                        <span>Diperbarui {{ \Carbon\Carbon::parse($updatedAt)->translatedFormat('d F Y') }}</span>
                    @endif
                </div>
            </header>

            {{-- Paragraf Pembuka --}}
            <div class="space-y-5 text-sm sm:text-[15px] leading-8 text-[#4B5851] text-justify">
                @foreach($topParagraphs as $paragraph)
                    <p>{{ $paragraph }}</p>
                @endforeach
            </div>

            {{-- Seksi Tengah: Foto Kiri + Paragraf Kanan (tampil jika Admin mengisi minimal 2 paragraf) --}}
            @if($middleParagraph)
                <div class="my-10 grid grid-cols-1 md:grid-cols-12 gap-7 items-center">
                    <figure class="md:col-span-6 overflow-hidden rounded-xl border border-[#ECE7DA]">
                        <img src="{{ $middlePhoto['url'] }}"
                             alt="{{ $middlePhoto['keterangan'] }}"
                             class="w-full h-64 object-cover">
                        <figcaption class="bg-[#FAF8F2] px-4 py-2.5 text-xs text-[#6B7268]">
                            {{ $middlePhoto['keterangan'] }}
                        </figcaption>
                    </figure>

                    <div class="md:col-span-6 text-sm sm:text-[15px] leading-8 text-[#4B5851] text-justify">
                        <p>{{ $middleParagraph }}</p>
                    </div>
                </div>
            @endif

            {{-- Paragraf Penutup (tampil jika Admin mengisi 3 paragraf atau lebih) --}}
            @if(!empty($bottomParagraphs))
                <div class="space-y-5 text-sm sm:text-[15px] leading-8 text-[#4B5851] text-justify mb-10">
                    @foreach($bottomParagraphs as $paragraph)
                        <p>{{ $paragraph }}</p>
                    @endforeach
                </div>
            @endif

            {{-- Foto Pendukung (otomatis 2 kolom jika ada paragraf tengah, atau 3 kolom jika cuma 1 paragraf) --}}
            @php
                $galleryGridPhotos = $middleParagraph
                    ? $bottomPhotos
                    : array_merge([$middlePhoto], $bottomPhotos);
            @endphp
            <div class="{{ $middleParagraph ? '' : 'mt-10' }} grid grid-cols-1 {{ $middleParagraph ? 'sm:grid-cols-2' : 'sm:grid-cols-3' }} gap-6 mb-12">
                @foreach($galleryGridPhotos as $photo)
                    <figure class="overflow-hidden rounded-xl border border-[#ECE7DA]">
                        <img src="{{ $photo['url'] }}"
                             alt="{{ $photo['keterangan'] }}"
                             class="w-full h-60 object-cover hover:scale-105 transition duration-500">
                        <figcaption class="bg-[#FAF8F2] px-4 py-2.5 text-xs text-[#6B7268]">
                            {{ $photo['keterangan'] }}
                        </figcaption>
                    </figure>
                @endforeach
            </div>

            {{-- Ringkasan Rute, Kuliner Sekitar & Peraturan Rumah --}}
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-14">
                <section class="rounded-2xl border border-[#ECE7DA] bg-[#FAF8F2] p-6 space-y-4">
                    <h2 class="font-serif-display text-xl font-bold text-[#24342B]">Akses Rute &amp; Kuliner Sekitar</h2>
                    <ol class="list-decimal list-inside space-y-2 text-xs sm:text-sm leading-6 text-[#4B5851]">
                        @foreach($ruteLangkah as $step)
                            <li>{{ $step }}</li>
                        @endforeach
                    </ol>
                    <div class="pt-3 border-t border-[#ECE7DA]">
                        <p class="text-xs font-semibold uppercase tracking-wider text-[#B59A5B] mb-2">Dekat Penginapan</p>
                        <ul class="space-y-1.5 text-xs leading-6 text-[#4B5851]">
                            @foreach($kulinerSekitar as $kuliner)
                                <li>• {{ $kuliner }}</li>
                            @endforeach
                        </ul>
                    </div>
                </section>

                <section class="rounded-2xl border border-[#ECE7DA] bg-[#FAF8F2] p-6 space-y-4">
                    <h2 class="font-serif-display text-xl font-bold text-[#24342B]">Ketentuan &amp; Peraturan Rumah</h2>
                    <ul class="space-y-2.5 text-xs sm:text-sm leading-6 text-[#4B5851]">
                        @foreach($peraturanRumah as $aturan)
                            <li class="flex items-start gap-2.5">
                                <span class="text-[#B59A5B] font-bold mt-0.5">✓</span>
                                <span>{{ $aturan }}</span>
                            </li>
                        @endforeach
                    </ul>
                    <p class="pt-3 border-t border-[#ECE7DA] text-xs text-[#6B7268] leading-relaxed">
                        Catatan: Tarif dapat menyesuaikan saat akhir pekan, <em>long weekend</em>, atau musim libur hari raya.
                    </p>
                </section>
            </div>

            {{-- Kotak Ajakan CTA --}}
            <div class="rounded-2xl bg-[#153126] text-white p-7 sm:p-8 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-6">
                <div>
                    <p class="text-xs font-semibold tracking-[0.18em] uppercase text-[#D6A844] mb-1">
                        SIAP BERKUNJUNG KE JOGJA?
                    </p>
                    <h2 class="font-serif-display text-2xl font-bold">
                        Lihat Pilihan Unit &amp; Jadwal Kosong
                    </h2>
                    <p class="mt-1.5 text-xs sm:text-sm text-white/75">
                        {{ $locationText }}
                    </p>
                </div>

                <div class="flex flex-wrap gap-3 shrink-0">
                    <a href="{{ \Illuminate\Support\Facades\Route::has('public.rumah') ? route('public.rumah') : url('/rumah-fasilitas') }}"
                       class="px-5 py-2.5 rounded-md border border-white/30 hover:bg-white/10 text-xs font-semibold text-white transition">
                        Rumah &amp; Fasilitas
                    </a>
                    <a href="{{ \Illuminate\Support\Facades\Route::has('reservasi.index') ? route('reservasi.index') : url('/reservasi') }}"
                       class="px-5 py-2.5 rounded-md bg-[#D6A844] hover:bg-[#C29534] text-xs font-semibold text-white transition">
                        Cek Ketersediaan
                    </a>
                </div>
            </div>
        </div>
    </article>
@endsection