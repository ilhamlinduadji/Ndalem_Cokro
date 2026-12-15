@extends('layouts.public')

@section('title', 'Ndalem Cokro — Guest House Banyuraden')

@section('content')
    <section class="max-w-6xl mx-auto px-6 py-12">
        <div class="grid grid-cols-1 md:grid-cols-2 items-center gap-10">
            <div>
                <h1 class="text-4xl sm:text-5xl font-bold leading-tight text-[#24342B]">
                    {{ $heroTitle }}
                </h1>
                <div class="mt-8 flex flex-wrap gap-3">
                    <a
                        href="{{ \Illuminate\Support\Facades\Route::has('reservasi.index') ? route('reservasi.index') : '#katalog' }}"
                        class="inline-flex min-h-11 items-center justify-center rounded-lg bg-[#B59A5B] px-5 py-3 text-sm font-semibold text-white hover:bg-[#9E844A] transition"
                    >
                        Cek Kalender Ketersediaan
                    </a>
                    <a
                        href="#fasilitas"
                        class="inline-flex min-h-11 items-center justify-center rounded-lg bg-[#26382E] px-5 py-3 text-sm font-semibold text-white hover:bg-[#1D2C24] transition"
                    >
                        Lihat Fasilitas
                    </a>
                </div>
            </div>

            <div>
                <img
                    src="{{ $heroImage }}"
                    alt="Guest house Ndalem Cokro"
                    class="h-72 w-full rounded-2xl object-cover md:h-80"
                >
            </div>
        </div>
    </section>

    <section id="fasilitas" class="max-w-6xl mx-auto px-6 py-10">
        <h2 class="mb-6 text-2xl font-bold text-[#24342B]">Fasilitas &amp; Layanan Unggulan</h2>
        <div class="grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-4">
            <article class="rounded-2xl border border-[#ECE7DA] bg-white p-5">
                <h3 class="text-base font-semibold text-[#24342B]">Lokasi Strategis</h3>
                <p class="mt-3 text-sm leading-6 text-[#6B7268]">
                    Akses mudah di Gamping Sleman, dekat dengan pusat Kota Yogyakarta.
                </p>
            </article>
            <article class="rounded-2xl border border-[#ECE7DA] bg-white p-5">
                <h3 class="text-base font-semibold text-[#24342B]">Kalender Real-Time</h3>
                <p class="mt-3 text-sm leading-6 text-[#6B7268]">
                    Pantau ketersediaan tanggal sewa secara langsung tanpa antre.
                </p>
            </article>
            <article class="rounded-2xl border border-[#ECE7DA] bg-white p-5">
                <h3 class="text-base font-semibold text-[#24342B]">Pembayaran QRIS</h3>
                <p class="mt-3 text-sm leading-6 text-[#6B7268]">
                    Transaksi otomatis, cepat, dan terverifikasi aman melalui Midtrans.
                </p>
            </article>
            <article class="rounded-2xl border border-[#ECE7DA] bg-white p-5">
                <h3 class="text-base font-semibold text-[#24342B]">Suasana Asri &amp; Homey</h3>
                <p class="mt-3 text-sm leading-6 text-[#6B7268]">
                    Lingkungan bersih, tenang, cocok untuk kebutuhan keluarga &amp; rombongan.
                </p>
            </article>
        </div>
    </section>

    <section id="katalog" class="max-w-6xl mx-auto px-6 py-10">
        <h2 class="mb-6 text-2xl font-bold text-[#24342B]">Pilihan Unit &amp; Katalog Rumah</h2>

        @if ($houses->isEmpty())
            <div class="rounded-2xl border border-[#ECE7DA] bg-white p-8 text-center text-sm text-[#6B7268]">
                Belum ada unit aktif yang dapat ditampilkan.
            </div>
        @else
            <div class="grid grid-cols-1 gap-6 md:grid-cols-3">
                @foreach ($houses as $rumah)
                    @php
                        $facilityNames = $rumah->fasilitas->pluck('nama_fasilitas')->filter()->values();
                        $facilitySummary = $facilityNames->isNotEmpty()
                            ? $facilityNames->take(5)->implode(', ')
                            : ($rumah->deskripsi ?: 'Fasilitas lengkap untuk kenyamanan tamu.');
                    @endphp

                    <article class="flex min-h-72 flex-col rounded-2xl border border-[#ECE7DA] bg-white p-5">
                        <h3 class="text-lg font-bold text-[#24342B]">{{ $rumah->nama_rumah }}</h3>
                        <p class="mt-2 font-semibold text-[#B59A5B]">
                            Rp {{ number_format((float) $rumah->harga_per_malam, 0, ',', '.') }} / malam
                        </p>
                        <p class="mt-4 text-sm leading-6 text-[#6B7268]">{{ $facilitySummary }}</p>

                        <a
                            href="{{ \Illuminate\Support\Facades\Route::has('reservasi.index') ? route('reservasi.index', ['rumah' => $rumah->id_rumah]) : '#' }}"
                            class="mt-auto inline-flex min-h-11 w-full items-center justify-center rounded-lg bg-[#26382E] px-4 py-3 text-sm font-semibold text-white hover:bg-[#1D2C24] transition"
                        >
                            Pilih &amp; Cek Jadwal
                        </a>
                    </article>
                @endforeach
            </div>
        @endif
    </section>

    <section class="max-w-6xl mx-auto px-6 py-10">
        <div class="grid grid-cols-1 gap-6 lg:grid-cols-2">
            <article id="tentang" class="rounded-2xl border border-[#ECE7DA] bg-white p-6">
                <h2 class="text-2xl font-bold text-[#24342B]">{{ $aboutTitle }}</h2>
                <p class="mt-4 text-sm leading-7 text-[#6B7268]">{{ $aboutDescription }}</p>
            </article>

            <article id="kontak" class="rounded-2xl border border-[#ECE7DA] bg-white p-6">
                <h2 class="text-2xl font-bold text-[#24342B]">Kontak</h2>
                <p class="mt-4 text-sm leading-7 text-[#6B7268]">{{ $locationDescription }}</p>
                <div class="mt-5 flex flex-wrap gap-3">
                    <a
                        href="https://www.google.com/maps/search/?api=1&query=Cokrowijayan%2C+Banyuraden%2C+Gamping%2C+Sleman"
                        target="_blank"
                        rel="noopener noreferrer"
                        class="inline-flex min-h-11 items-center justify-center rounded-lg border border-[#26382E] px-5 py-3 text-sm font-semibold text-[#24342B] hover:bg-[#F6F3EA] transition"
                    >
                        Buka Google Maps
                    </a>
                    <a
                        href="{{ $whatsappUrl }}"
                        target="_blank"
                        rel="noopener noreferrer"
                        class="inline-flex min-h-11 items-center justify-center rounded-lg bg-[#26382E] px-5 py-3 text-sm font-semibold text-white hover:bg-[#1D2C24] transition"
                    >
                        Hubungi via WhatsApp
                    </a>
                </div>
            </article>
        </div>
    </section>
@endsection
