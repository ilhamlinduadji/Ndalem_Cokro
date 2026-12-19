@extends('layouts.public')

@section('title', 'Tentang Kami — Ndalem Cokro Guest House Banyuraden')

@section('content')
    {{-- Banner Aksen Hijau Gelap (Memberi Efek Overlap di Bawah Navbar Putih Solid) --}}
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

            {{-- Judul & Info Singkat --}}
            <header class="border-b border-[#ECE7DA] pb-6 mb-8">
                <p class="text-xs font-semibold tracking-[0.22em] uppercase text-[#B59A5B] mb-2">
                    TENTANG KAMI
                </p>
                <h1 class="font-serif-display text-3xl sm:text-4xl font-bold leading-snug text-[#24342B]">
                    {{ $title }}
                </h1>
                <div class="mt-3 flex flex-wrap items-center gap-x-4 gap-y-1 text-xs text-[#6B7268]">
                    <span>Guest House Ndalem Cokro — Banyuraden, Sleman</span>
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

            {{-- Seksi Tengah: Foto Kiri + Paragraf Kanan (Ala Referensi Editorial) --}}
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

            {{-- Paragraf Penutup --}}
            @if(!empty($bottomParagraphs))
                <div class="space-y-5 text-sm sm:text-[15px] leading-8 text-[#4B5851] text-justify mb-10">
                    @foreach($bottomParagraphs as $paragraph)
                        <p>{{ $paragraph }}</p>
                    @endforeach
                </div>
            @endif

            {{-- 2 Foto Sejajar di Bagian Bawah --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-6 mb-14">
                @foreach($bottomPhotos as $photo)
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

            {{-- Kotak Ajakan CTA (Pengganti Form Komentar / Leave a Reply) --}}
            <div class="rounded-2xl bg-[#F6F3EA] border border-[#ECE7DA] p-7 sm:p-8 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-6">
                <div>
                    <p class="text-xs font-semibold tracking-[0.18em] uppercase text-[#B59A5B] mb-1">
                        SIAP BERKUNJUNG KE JOGJA?
                    </p>
                    <h2 class="font-serif-display text-2xl font-bold text-[#24342B]">
                        Lihat Pilihan Unit &amp; Jadwal Kosong
                    </h2>
                    <p class="mt-1.5 text-xs sm:text-sm text-[#6B7268]">
                        {{ $locationText }}
                    </p>
                </div>

                <div class="flex flex-wrap gap-3 shrink-0">
                    <a href="{{ \Illuminate\Support\Facades\Route::has('public.rumah') ? route('public.rumah') : url('/rumah-fasilitas') }}"
                       class="px-5 py-2.5 rounded-md border border-[#26382E] bg-white hover:bg-[#FAF8F2] text-xs font-semibold text-[#24342B] transition">
                        Rumah &amp; Fasilitas
                    </a>
                    <a href="{{ \Illuminate\Support\Facades\Route::has('reservasi.index') ? route('reservasi.index') : url('/reservasi') }}"
                       class="px-5 py-2.5 rounded-md bg-[#26382E] hover:bg-[#1D2C24] text-xs font-semibold text-white transition">
                        Cek Ketersediaan
                    </a>
                </div>
            </div>
        </div>
    </article>
@endsection