@extends('layouts.public')

@section('title', 'Login Penyewa — Ndalem Cokro')
@section('hide_navbar', true)
@section('hide_footer', true)

@section('content')
<div class="flex-1 flex items-center justify-center px-4 py-12 bg-[#F6F3EA]">
    <div class="max-w-md w-full bg-white rounded-2xl border border-[#ECE7DA] shadow-lg overflow-hidden">
        {{-- Aksen Header Hijau Gelap --}}
        <div class="bg-[#153126] px-8 py-8 text-center">
            <span class="inline-flex items-center justify-center w-11 h-11 rounded-lg border border-[#D6A844]/60 font-serif-display font-bold text-[#D6A844] text-lg mb-3">
                NC
            </span>
            <h1 class="font-serif-display text-3xl font-bold tracking-tight text-white">Ndalem Cokro</h1>
            <p class="mt-1.5 text-[10px] font-semibold uppercase tracking-[0.22em] text-[#D6A844]">
                GUEST HOUSE BANYURADEN
            </p>
        </div>

        <div class="p-8 sm:p-10 text-center">
            @if(session('error'))
                <div class="mb-5 rounded-xl bg-[#FDECEC] border border-[#E58D8D] px-4 py-3 text-xs text-[#C53030] text-left">
                    {{ session('error') }}
                </div>
            @endif

            @if(session('success'))
                <div class="mb-5 rounded-xl bg-[#E8F5EC] border border-[#86C59A] px-4 py-3 text-xs text-[#1E6F43] text-left">
                    {{ session('success') }}
                </div>
            @endif

            <h2 class="font-serif-display text-xl font-bold text-[#24342B]">Masuk Akun Tamu</h2>
            <p class="mt-2 text-sm leading-relaxed text-[#6B7268]">
                Login atau daftar menggunakan akun Google Anda untuk kemudahan reservasi dan akses promo khusus.
            </p>

            <a href="{{ route('penyewa.google.redirect') }}"
               class="mt-6 w-full inline-flex items-center justify-center gap-3 rounded-lg bg-[#26382E] hover:bg-[#1D2C24] text-white text-sm font-semibold py-3.5 px-5 shadow-sm transition">
                <span class="inline-flex h-6 w-6 items-center justify-center rounded-full bg-white text-[#26382E] text-xs font-extrabold leading-none">
                    G
                </span>
                <span>Lanjutkan dengan Google</span>
            </a>

            <div class="mt-7 pt-5 border-t border-[#F0EDE4]">
                <a href="{{ url('/') }}"
                   class="inline-flex items-center gap-1.5 text-xs font-semibold text-[#6B7268] hover:text-[#24342B] transition">
                    ← Kembali ke Beranda
                </a>
            </div>
        </div>
    </div>
</div>
@endsection