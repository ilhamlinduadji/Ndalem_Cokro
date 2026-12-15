@extends('layouts.public')

@section('title', 'Login Penyewa — Ndalem Cokro')
@section('hide_navbar', true)
@section('hide_footer', true)

@section('content')
<div class="flex-1 flex items-center justify-center px-4 py-10 bg-[#F6F3EA]">
    <div class="max-w-lg w-full bg-white border border-[#24342B]/30 p-12 text-center">
        <h1 class="text-3xl font-bold tracking-tight text-[#24342B]">Ndalem Cokro</h1>
        <p class="mt-1.5 text-xs font-bold uppercase tracking-widest text-[#B59A5B]">GUEST HOUSE BANYURADEN</p>

        @if(session('error'))
            <div class="mt-5 rounded-lg bg-[#FDECEC] border border-[#E58D8D] px-4 py-2.5 text-xs text-[#C53030]">
                {{ session('error') }}
            </div>
        @endif

        @if(session('success'))
            <div class="mt-5 rounded-lg bg-[#E8F5EC] border border-[#86C59A] px-4 py-2.5 text-xs text-[#1E6F43]">
                {{ session('success') }}
            </div>
        @endif

        <p class="mt-7 text-sm text-[#4B5851]">Login / Daftar menggunakan akun Google Anda</p>

        <a href="{{ route('penyewa.google.redirect') }}"
           class="mt-5 w-full inline-flex items-center justify-center gap-3 rounded-lg bg-[#26382E] hover:bg-[#1D2C24] text-white text-sm font-semibold py-3.5 px-5 transition">
            <span class="inline-flex h-5 w-5 items-center justify-center rounded-full bg-white text-[#26382E] text-xs font-extrabold leading-none">G</span>
            <span>Login Dengan Google</span>
        </a>
    </div>
</div>
@endsection