@extends('layouts.public')

@section('title', $pageTitle . ' — Ndalem Cokro')

@section('content')
    <section class="max-w-4xl mx-auto px-6 py-20 text-center">
        <p class="text-xs font-semibold tracking-[0.22em] uppercase text-[#B59A5B] mb-3">
            {{ $eyebrow }}
        </p>
        <h1 class="font-serif-display text-3xl sm:text-4xl font-bold text-[#24342B]">
            {{ $pageTitle }}
        </h1>
        <p class="mt-4 text-sm sm:text-base leading-7 text-[#6B7268] max-w-2xl mx-auto">
            {{ $description }}
        </p>

        <div class="mt-8 flex flex-wrap items-center justify-center gap-3">
            <a href="{{ route('home') }}"
               class="px-6 py-3 rounded-md border border-[#26382E] text-sm font-semibold text-[#24342B] hover:bg-white transition">
                ← Kembali ke Beranda
            </a>
            <a href="{{ \Illuminate\Support\Facades\Route::has('reservasi.index') ? route('reservasi.index') : url('/reservasi') }}"
               class="px-6 py-3 rounded-md bg-[#26382E] hover:bg-[#1D2C24] text-white text-sm font-semibold transition">
                Cek Ketersediaan Rumah
            </a>
        </div>
    </section>
@endsection