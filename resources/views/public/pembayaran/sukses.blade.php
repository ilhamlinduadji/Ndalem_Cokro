@extends('layouts.public')

@section('title', 'Pembayaran Berhasil — Ndalem Cokro')
@section('minimal_navbar', true)
@section('hide_footer', true)

@section('navbar_right')
    <a href="{{ url('/') }}"
       class="px-4 py-2 rounded-lg border border-[#24342B] text-xs font-semibold text-[#24342B] hover:bg-[#F5F1E6] transition">
        ← Kembali ke Beranda
    </a>
@endsection

@section('content')
{{-- Banner Header Hijau Gelap (Seragam dengan Alur Reservasi & Pembayaran) --}}
<section class="bg-[#153126] text-white py-10">
    <div class="max-w-3xl mx-auto px-6 text-center">
        <p class="text-xs font-semibold tracking-[0.22em] uppercase text-[#D6A844] mb-2">
            KONFIRMASI STATUS MIDTRANS
        </p>
        <h1 class="font-serif-display text-3xl sm:text-4xl font-bold leading-tight">
            Pembayaran Berhasil
        </h1>
        <p class="text-xs sm:text-sm text-white/75 mt-2">
            1. Reservasi &nbsp;→&nbsp; 2. Metode Pembayaran &nbsp;→&nbsp; <span class="text-[#D6A844] font-semibold">3. Bukti Lunas</span>
        </p>
    </div>
</section>

<div class="flex-1 flex items-start justify-center px-4 py-10 bg-[#F6F3EA]">
    <div class="w-full max-w-xl bg-white rounded-2xl border border-[#ECE7DA] shadow-sm overflow-hidden">
        <div class="p-7 sm:p-10">
            {{-- Ikon Sukses & Sambutan --}}
            <div class="text-center">
                <div class="mx-auto flex h-16 w-16 items-center justify-center rounded-full bg-[#E8F5EC] border border-[#86C59A] text-[#1E6F43]">
                    <svg class="h-8 w-8" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                    </svg>
                </div>

                <h2 class="mt-5 font-serif-display text-2xl sm:text-3xl font-bold text-[#24342B]">
                    Reservasimu Sudah Dikonfirmasi
                </h2>
                <p class="mt-2 text-sm text-[#6B7268] leading-relaxed">
                    Terima kasih telah memilih Guest House Ndalem Cokro. Simpan kode booking di bawah ini sebagai bukti pemesanan resmi Anda.
                </p>
            </div>

            {{-- Kartu Ringkasan Bukti Pembayaran --}}
            <div class="mt-7 rounded-xl bg-[#FAF8F2] border border-[#ECE7DA] p-5 sm:p-6 space-y-4">
                <div class="flex flex-wrap items-center justify-between gap-2 pb-3.5 border-b border-[#ECE7DA]">
                    <div>
                        <p class="text-[10px] font-bold uppercase tracking-[0.18em] text-[#B59A5B]">KODE BOOKING</p>
                        <p class="font-mono text-base font-bold text-[#24342B] mt-0.5">{{ $reservasi->kode_booking }}</p>
                    </div>
                    <span class="px-3.5 py-1 rounded-full bg-[#E8F5EC] text-[#1E6F43] text-xs font-bold uppercase tracking-wide">
                        {{ $reservasi->status_reservasi }}
                    </span>
                </div>

                <dl class="space-y-2.5 text-sm">
                    <div class="flex justify-between gap-4">
                        <dt class="text-[#6B7268]">Unit Rumah</dt>
                        <dd class="font-semibold text-[#24342B] text-right">{{ $reservasi->rumah->nama_rumah }}</dd>
                    </div>
                    <div class="flex justify-between gap-4">
                        <dt class="text-[#6B7268]">Nama Tamu</dt>
                        <dd class="font-semibold text-[#24342B] text-right">{{ $reservasi->penyewa->nama }}</dd>
                    </div>
                    @if($reservasi->tanggal_ci && $reservasi->tanggal_co)
                        <div class="flex justify-between gap-4">
                            <dt class="text-[#6B7268]">Tanggal Menginap</dt>
                            <dd class="font-semibold text-[#24342B] text-right">
                                {{ \Carbon\Carbon::parse($reservasi->tanggal_ci)->format('d M Y') }} –
                                {{ \Carbon\Carbon::parse($reservasi->tanggal_co)->format('d M Y') }}
                                ({{ $durasiMalam }} malam)
                            </dd>
                        </div>
                    @else
                        <div class="flex justify-between gap-4">
                            <dt class="text-[#6B7268]">Durasi</dt>
                            <dd class="font-semibold text-[#24342B] text-right">{{ $durasiMalam }} malam</dd>
                        </div>
                    @endif
                    <div class="flex justify-between gap-4">
                        <dt class="text-[#6B7268]">Metode Pembayaran</dt>
                        <dd class="font-semibold text-[#24342B] uppercase text-xs pt-0.5 text-right">
                            {{ $pembayaranLunas ? str_replace('_', ' ', $pembayaranLunas->metode_pembayaran ?? 'Midtrans') : 'Midtrans' }}
                        </dd>
                    </div>
                </dl>

                <div class="pt-4 border-t border-[#ECE7DA] flex items-end justify-between gap-3">
                    <span class="text-xs font-semibold uppercase tracking-wider text-[#6B7268]">Total Lunas</span>
                    <span class="text-2xl sm:text-3xl font-extrabold text-[#1E6F43]">
                        Rp {{ number_format($reservasi->total_bayar, 0, ',', '.') }}
                    </span>
                </div>
            </div>

            <p class="mt-5 text-xs text-[#6B7268] text-center leading-relaxed">
                Rincian check-in dan bukti reservasi telah tercatat pada sistem kami. Anda juga dapat langsung meneruskan konfirmasi ke WhatsApp pengelola.
            </p>

            {{-- Tombol Aksi --}}
            <div class="mt-7 space-y-3">
                @php
                    $pesanWa = rawurlencode("Halo Admin Ndalem Cokro, pembayaran reservasi {$reservasi->kode_booking} atas nama {$reservasi->penyewa->nama} ({$reservasi->rumah->nama_rumah}) sudah berhasil.");
                @endphp
                <a href="https://wa.me/6281933625044?text={{ $pesanWa }}"
                   target="_blank"
                   rel="noopener noreferrer"
                   class="block w-full text-center py-3.5 px-6 rounded-lg bg-[#D6A844] hover:bg-[#C29534] text-white text-sm font-semibold shadow-sm transition">
                    Kirim Bukti ke WhatsApp Admin
                </a>

                <a href="{{ url('/') }}"
                   class="block w-full text-center py-3.5 px-6 rounded-lg bg-[#26382E] hover:bg-[#1D2C24] text-white text-sm font-semibold transition">
                    Kembali ke Beranda
                </a>
            </div>
        </div>
    </div>
</div>
@endsection