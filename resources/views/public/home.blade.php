@extends('layouts.public')

@section('title', 'Beranda — Ndalem Cokro Guest House Banyuraden')

@section('content')
    {{-- 1. HERO SECTION (Asimetris 2 Kolom ala Referensi) --}}
    <section class="bg-[#F6F3EA] pt-10 pb-16 lg:py-16">
        <div class="max-w-6xl mx-auto px-6">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-12 items-center">
                <div class="lg:col-span-6">
                    <p class="text-xs font-semibold tracking-[0.22em] uppercase text-[#B59A5B] mb-4">
                        SELAMAT DATANG DI NDALEM COKRO
                    </p>
                    <h1 class="font-serif-display text-4xl sm:text-5xl font-bold leading-[1.15] text-[#24342B]">
                        {{ $heroTitle }}
                    </h1>
                    <p class="mt-5 text-sm sm:text-base leading-7 text-[#6B7268] max-w-xl">
                        {{ $heroSubtitle }}
                    </p>

                    <div class="mt-8 flex flex-wrap items-center gap-3.5">
                        <a href="{{ \Illuminate\Support\Facades\Route::has('reservasi.index') ? route('reservasi.index') : url('/reservasi') }}"
                           class="inline-flex min-h-11 items-center justify-center rounded-md bg-[#26382E] hover:bg-[#1D2C24] px-6 py-3 text-sm font-semibold text-white transition">
                            Cek Ketersediaan
                        </a>
                        <a href="{{ \Illuminate\Support\Facades\Route::has('public.rumah') ? route('public.rumah') : '#pilihan-rumah' }}"
                           class="inline-flex min-h-11 items-center justify-center rounded-md border border-[#B59A5B] bg-white hover:bg-[#FAF7F0] px-6 py-3 text-sm font-semibold text-[#24342B] transition">
                            Lihat Rumah &amp; Fasilitas
                        </a>
                    </div>
                </div>

                <div class="lg:col-span-6 relative">
                    <div class="hidden sm:block absolute -bottom-4 -left-4 w-44 h-44 bg-[#D6A844]/20 rounded-xl -z-0"></div>
                    <div class="relative z-10 overflow-hidden rounded-2xl shadow-lg border border-[#ECE7DA]">
                        <img src="{{ $heroImage }}"
                             alt="Guest House Ndalem Cokro"
                             class="w-full h-[320px] sm:h-[430px] object-cover">
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- 2. TENTANG KAMI (Kolase Foto Kiri + Profil & 2 Highlight Kanan) --}}
    <section class="bg-white py-16 lg:py-20 border-t border-[#ECE7DA]">
        <div class="max-w-6xl mx-auto px-6">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">
                {{-- Kolase Foto Kiri --}}
                <div class="lg:col-span-6 relative pb-8 sm:pb-12">
                    <div class="absolute top-6 left-6 right-10 bottom-2 border-2 border-[#D6A844]/60 rounded-2xl"></div>
                    <div class="relative z-10 ml-6 sm:ml-10">
                        <img src="{{ $aboutPrimaryImage }}"
                             alt="Suasana Ndalem Cokro"
                             class="w-full h-72 sm:h-96 object-cover rounded-2xl shadow-md">
                    </div>
                    <div class="relative sm:absolute sm:bottom-0 sm:left-0 z-20 mt-4 sm:mt-0 w-full sm:w-56 bg-white p-2 rounded-xl shadow-lg border border-[#ECE7DA]">
                        <img src="{{ $aboutAccentImage }}"
                             alt="Interior Ruang Keluarga"
                             class="w-full h-36 object-cover rounded-lg">
                    </div>
                </div>

                {{-- Deskripsi & Highlight Kanan --}}
                <div class="lg:col-span-6">
                    <p class="text-xs font-semibold tracking-[0.22em] uppercase text-[#B59A5B] mb-3">
                        TENTANG KAMI
                    </p>
                    <h2 class="font-serif-display text-3xl sm:text-4xl font-bold leading-snug text-[#24342B]">
                        {{ $aboutTitle }}
                    </h2>
                    <p class="mt-4 text-sm leading-7 text-[#6B7268]">
                        {{ $aboutDescription }}
                    </p>

                    <div class="mt-8 grid grid-cols-1 sm:grid-cols-12 gap-5 items-center">
                        <div class="sm:col-span-5">
                            <img src="{{ $aboutSecondaryImage }}"
                                 alt="Kamar Nyaman Ndalem Cokro"
                                 class="w-full h-36 object-cover rounded-xl border border-[#ECE7DA]">
                        </div>
                        <div class="sm:col-span-7 space-y-4">
                            <div class="flex items-start gap-3.5">
                                <div class="w-10 h-10 rounded-lg bg-[#26382E] text-[#D6A844] flex items-center justify-center shrink-0">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0h6"/>
                                    </svg>
                                </div>
                                <div>
                                    <h3 class="text-sm font-bold text-[#24342B]">Sewa Rumah Utuh</h3>
                                    <p class="text-xs text-[#6B7268] mt-1 leading-relaxed">Privasi penuh untuk keluarga besar dan rombongan wisata.</p>
                                </div>
                            </div>

                            <div class="flex items-start gap-3.5">
                                <div class="w-10 h-10 rounded-lg bg-[#26382E] text-[#D6A844] flex items-center justify-center shrink-0">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a2 2 0 01-2.828 0l-4.243-4.243a8 8 0 1111.314 0z"/>
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                                    </svg>
                                </div>
                                <div>
                                    <h3 class="text-sm font-bold text-[#24342B]">Lokasi Strategis</h3>
                                    <p class="text-xs text-[#6B7268] mt-1 leading-relaxed">Berada di Banyuraden, Gamping, dekat akses pusat Kota Yogyakarta.</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="mt-7">
                        <a href="{{ \Illuminate\Support\Facades\Route::has('public.tentang') ? route('public.tentang') : url('/tentang-kami') }}"
                           class="inline-flex items-center gap-2 text-sm font-semibold text-[#26382E] hover:text-[#B59A5B] transition">
                            Selengkapnya tentang Ndalem Cokro →
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- 3. KEUNGGULAN & LAYANAN (Banner Gelap + Kartu Putih + 3 Kartu Highlight Bawah) --}}
    <section class="relative bg-[#153126] text-white pt-16 pb-28">
        <div class="max-w-6xl mx-auto px-6">
            <div class="text-center max-w-2xl mx-auto mb-12">
                <p class="text-xs font-semibold tracking-[0.22em] uppercase text-[#D6A844] mb-3">
                    LAYANAN KAMI
                </p>
                <h2 class="font-serif-display text-3xl sm:text-4xl font-bold leading-snug">
                    Mengutamakan Kenyamanan &amp; Kemudahan Reservasi
                </h2>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-center">
                {{-- Kiri: Standar Kualitas Penginapan (List Centang) --}}
                <div class="lg:col-span-6 space-y-5">
                    <h3 class="font-serif-display text-2xl font-semibold text-white">Standar Kualitas Penginapan</h3>
                    <p class="text-sm text-white/75 leading-relaxed">
                        Setiap unit dirawat berkala untuk menjamin kebersihan, kenyamanan beristirahat, serta kelancaran transaksi pemesanan secara daring.
                    </p>

                    <ul class="space-y-3.5 pt-2 text-sm text-white/90">
                        <li class="flex items-start gap-3">
                            <span class="mt-0.5 inline-flex h-5 w-5 shrink-0 items-center justify-center rounded-full bg-[#D6A844]/20 text-xs font-bold text-[#D6A844]">✓</span>
                            <span><strong>Kebersihan &amp; Kerapian Terjaga</strong> — seluruh ruangan, kamar mandi, dan perlengkapan disiapkan bersih sebelum tamu tiba.</span>
                        </li>
                        <li class="flex items-start gap-3">
                            <span class="mt-0.5 inline-flex h-5 w-5 shrink-0 items-center justify-center rounded-full bg-[#D6A844]/20 text-xs font-bold text-[#D6A844]">✓</span>
                            <span><strong>Kalender Ketersediaan Real-Time</strong> — status tanggal terisi langsung sinkron tanpa khawatir jadwal bentrok.</span>
                        </li>
                        <li class="flex items-start gap-3">
                            <span class="mt-0.5 inline-flex h-5 w-5 shrink-0 items-center justify-center rounded-full bg-[#D6A844]/20 text-xs font-bold text-[#D6A844]">✓</span>
                            <span><strong>Transaksi Otomatis &amp; Aman</strong> — pembayaran terverifikasi langsung melalui payment gateway Midtrans.</span>
                        </li>
                        <li class="flex items-start gap-3">
                            <span class="mt-0.5 inline-flex h-5 w-5 shrink-0 items-center justify-center rounded-full bg-[#D6A844]/20 text-xs font-bold text-[#D6A844]">✓</span>
                            <span><strong>Respons Cepat Pengelola</strong> — mudah dihubungi lewat WhatsApp untuk koordinasi check-in maupun kebutuhan rombongan.</span>
                        </li>
                    </ul>
                </div>

                {{-- Kanan: Kartu Putih Ajak Reservasi --}}
                <div class="lg:col-span-6">
                    <div class="bg-white text-[#24342B] rounded-2xl p-7 sm:p-8 shadow-xl">
                        <h3 class="font-serif-display text-2xl font-bold text-[#24342B]">
                            Rencanakan Liburan Anda di Jogja
                        </h3>
                        <p class="mt-3 text-sm text-[#6B7268] leading-relaxed">
                            Cek tanggal kosong langsung dari kalender interaktif kami tanpa perlu menunggu balasan manual, lalu selesaikan pembayaran secara instan.
                        </p>

                        <ul class="mt-5 space-y-2.5 text-sm text-[#24342B]">
                            <li class="flex items-center gap-2.5">
                                <span class="text-[#1E6F43] font-bold">✓</span> Transparansi tarif per malam tanpa biaya tersembunyi
                            </li>
                            <li class="flex items-center gap-2.5">
                                <span class="text-[#1E6F43] font-bold">✓</span> Dukungan pembayaran QRIS &amp; Virtual Account
                            </li>
                            <li class="flex items-center gap-2.5">
                                <span class="text-[#1E6F43] font-bold">✓</span> Bukti pemesanan langsung terbit setelah lunas
                            </li>
                            <li class="flex items-center gap-2.5">
                                <span class="text-[#1E6F43] font-bold">✓</span> Login Google untuk kemudahan isi data &amp; promo
                            </li>
                        </ul>

                        <div class="mt-7 flex flex-wrap gap-3">
                            <a href="{{ \Illuminate\Support\Facades\Route::has('reservasi.index') ? route('reservasi.index') : url('/reservasi') }}"
                               class="inline-flex items-center justify-center px-6 py-3 rounded-md bg-[#26382E] hover:bg-[#1D2C24] text-white text-sm font-semibold transition">
                                Pesan Sekarang
                            </a>
                            <a href="{{ $whatsappUrl }}" target="_blank" rel="noopener noreferrer"
                               class="inline-flex items-center justify-center px-5 py-3 rounded-md border border-[#D9D2C0] hover:bg-[#F6F3EA] text-[#24342B] text-sm font-semibold transition">
                                Tanya via WhatsApp
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- 3 KARTU HIGHLIGHT MENIMPA BATAS BANNER --}}
    <section class="-mt-16 relative z-10 pb-14">
        <div class="max-w-6xl mx-auto px-6">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <article class="rounded-xl bg-[#26382E] text-white p-6 shadow-md border border-white/10">
                    <div class="w-10 h-10 rounded-lg bg-[#D6A844]/20 text-[#D6A844] flex items-center justify-center mb-4 font-bold">
                        01
                    </div>
                    <h3 class="text-base font-bold">Kalender Real-Time</h3>
                    <p class="mt-2 text-xs text-white/80 leading-relaxed">
                        Status ketersediaan rumah langsung terbarui begitu transaksi lunas, menghindari jadwal bentrok.
                    </p>
                </article>

                <article class="rounded-xl bg-white text-[#24342B] p-6 shadow-md border border-[#ECE7DA]">
                    <div class="w-10 h-10 rounded-lg bg-[#26382E] text-[#D6A844] flex items-center justify-center mb-4 font-bold">
                        02
                    </div>
                    <h3 class="text-base font-bold">Pembayaran Otomatis</h3>
                    <p class="mt-2 text-xs text-[#6B7268] leading-relaxed">
                        Terintegrasi resmi dengan Midtrans untuk transaksi QRIS, transfer bank, maupun e-wallet.
                    </p>
                </article>

                <article class="rounded-xl bg-white text-[#24342B] p-6 shadow-md border border-[#ECE7DA]">
                    <div class="w-10 h-10 rounded-lg bg-[#26382E] text-[#D6A844] flex items-center justify-center mb-4 font-bold">
                        03
                    </div>
                    <h3 class="text-base font-bold">Bantuan Pengelola</h3>
                    <p class="mt-2 text-xs text-[#6B7268] leading-relaxed">
                        Tersedia layanan komunikasi personal melalui WhatsApp untuk konsultasi kebutuhan menginap Anda.
                    </p>
                </article>
            </div>
        </div>
    </section>

    {{-- 4. PILIHAN UNIT RUMAH (Dinamis dari Tabel rumah & foto_utama) --}}
    <section id="pilihan-rumah" class="py-12 lg:py-16">
        <div class="max-w-6xl mx-auto px-6">
            <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-10">
                <div>
                    <p class="text-xs font-semibold tracking-[0.22em] uppercase text-[#B59A5B] mb-2">
                        PILIHAN HUNIAN
                    </p>
                    <h2 class="font-serif-display text-3xl sm:text-4xl font-bold text-[#24342B]">
                        Unit Rumah Ndalem Cokro
                    </h2>
                </div>

                <a href="{{ \Illuminate\Support\Facades\Route::has('public.rumah') ? route('public.rumah') : url('/rumah-fasilitas') }}"
                   class="inline-flex items-center justify-center px-5 py-2.5 rounded-md bg-[#26382E] hover:bg-[#1D2C24] text-white text-xs font-semibold transition shrink-0">
                    Lihat Semua Unit
                </a>
            </div>

            @if ($houses->isEmpty())
                <div class="rounded-2xl border border-[#ECE7DA] bg-white p-10 text-center text-sm text-[#6B7268]">
                    Belum ada unit rumah aktif yang dapat ditampilkan saat ini.
                </div>
            @else
                <div class="grid grid-cols-1 md:grid-cols-3 gap-7">
                    @foreach ($houses as $rumah)
                        @php
                            $facilityNames = $rumah->fasilitas->pluck('nama_fasilitas')->filter()->values();
                            $facilitySummary = $facilityNames->isNotEmpty()
                                ? $facilityNames->take(4)->implode(' • ')
                                : ($rumah->deskripsi ?: 'Fasilitas rumah lengkap untuk kenyamanan keluarga & rombongan.');
                        @endphp

                        <article class="flex flex-col rounded-2xl border border-[#ECE7DA] bg-white overflow-hidden shadow-sm hover:shadow-md transition">
                            <div class="relative h-56 overflow-hidden">
                                <img src="{{ $rumah->resolved_foto }}"
                                     alt="{{ $rumah->nama_rumah }}"
                                     class="w-full h-full object-cover hover:scale-105 transition duration-500">
                                <span class="absolute top-3 right-3 px-3 py-1 rounded-full bg-[#24342B]/85 text-white text-[11px] font-medium">
                                    Maks. {{ $rumah->kapasitas_tamu }} tamu
                                </span>
                            </div>

                            <div class="p-6 flex flex-col flex-1">
                                <h3 class="font-serif-display text-xl font-bold text-[#24342B]">
                                    {{ $rumah->nama_rumah }}
                                </h3>
                                <p class="mt-1.5 text-sm font-bold text-[#B59A5B]">
                                    Rp {{ number_format((float) $rumah->harga_per_malam, 0, ',', '.') }}
                                    <span class="text-xs font-normal text-[#6B7268]">/ malam</span>
                                </p>
                                <p class="mt-3 text-xs leading-6 text-[#6B7268] line-clamp-3">
                                    {{ $facilitySummary }}
                                </p>

                                <div class="mt-auto pt-5 border-t border-[#F0EDE4] flex items-center justify-between">
                                    <span class="text-xs text-[#6B7268]">Sewa rumah utuh</span>
                                    <a href="{{ \Illuminate\Support\Facades\Route::has('reservasi.index') ? route('reservasi.index', ['rumah' => $rumah->id_rumah]) : '#' }}"
                                       class="text-xs font-bold text-[#26382E] hover:text-[#B59A5B] transition">
                                        Pilih &amp; Cek Jadwal →
                                    </a>
                                </div>
                            </div>
                        </article>
                    @endforeach
                </div>
            @endif
        </div>
    </section>

    {{-- 5. GALERI SUASANA (Dinamis dari Tabel foto_rumah) --}}
    <section class="bg-white py-16 lg:py-20 border-t border-[#ECE7DA]">
        <div class="max-w-6xl mx-auto px-6">
            <div class="text-center max-w-xl mx-auto mb-12">
                <p class="text-xs font-semibold tracking-[0.22em] uppercase text-[#B59A5B] mb-2">
                    GALERI KAMI
                </p>
                <h2 class="font-serif-display text-3xl sm:text-4xl font-bold text-[#24342B]">
                    Potret Suasana Ndalem Cokro
                </h2>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5">
                @foreach ($galleryPhotos as $index => $foto)
                    <figure class="group relative overflow-hidden rounded-xl border border-[#ECE7DA] {{ $index === 1 ? 'sm:row-span-2 h-64 sm:h-full' : 'h-64' }}">
                        <img src="{{ $foto['url'] }}"
                             alt="{{ $foto['keterangan'] }}"
                             class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                        <figcaption class="absolute inset-x-0 bottom-0 bg-gradient-to-t from-[#153126]/85 via-[#153126]/40 to-transparent px-4 py-3 text-xs text-white opacity-95">
                            {{ $foto['keterangan'] }}
                        </figcaption>
                    </figure>
                @endforeach
            </div>
        </div>
    </section>

    {{-- 6. KUTIPAN & AJAKAN KONTAK (Banner Penutup ala Referensi) --}}
    <section class="relative py-20 bg-cover bg-center"
             style="background-image: linear-gradient(rgba(21, 49, 38, 0.45), rgba(21, 49, 38, 0.55)), url('{{ $heroImage }}');">
        <div class="max-w-6xl mx-auto px-6">
            <div class="grid grid-cols-1 lg:grid-cols-12">
                <div class="lg:col-start-6 lg:col-span-7 bg-white rounded-2xl p-8 sm:p-10 shadow-xl">
                    <span class="font-serif-display text-5xl leading-none text-[#D6A844]">“</span>
                    <p class="mt-2 font-serif-display text-lg sm:text-xl leading-relaxed text-[#24342B]">
                        Suasananya tenang, bersih, dan sangat nyaman untuk kumpul keluarga besar saat liburan ke Jogja. Proses cek jadwal dan pembayarannya juga cepat tanpa ribet.
                    </p>
                    <div class="mt-6 pt-5 border-t border-[#ECE7DA] flex flex-wrap items-center justify-between gap-4">
                        <div>
                            <p class="text-sm font-bold text-[#24342B]">Kesan Tamu Ndalem Cokro</p>
                            <p class="text-xs text-[#6B7268]">{{ $locationDescription }}</p>
                        </div>
                        <a href="{{ \Illuminate\Support\Facades\Route::has('public.kontak') ? route('public.kontak') : url('/kontak') }}"
                           class="inline-flex items-center px-5 py-2.5 rounded-md bg-[#26382E] hover:bg-[#1D2C24] text-white text-xs font-semibold transition">
                            Hubungi Pengelola
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection