@extends('layouts.public')

@section('title', 'Login Berhasil — Ndalem Cokro')
@section('hide_navbar', true)
@section('hide_footer', true)

@section('content')
<div class="flex-1 flex items-center justify-center px-4 py-12 bg-[#F6F3EA]">
    <div class="max-w-md w-full bg-white rounded-2xl border border-[#ECE7DA] shadow-lg overflow-hidden">
        <div class="bg-[#153126] h-2.5 w-full"></div>

        <div class="p-8 sm:p-10 text-center">
            <div class="mx-auto flex h-16 w-16 items-center justify-center rounded-full bg-[#E8F5EC] border border-[#86C59A] text-[#1E6F43]">
                <svg class="h-8 w-8" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                </svg>
            </div>

            <p class="mt-5 text-[11px] font-semibold uppercase tracking-[0.2em] text-[#B59A5B]">
                AUTENTIKASI BERHASIL
            </p>
            <h1 class="mt-1.5 font-serif-display text-2xl sm:text-3xl font-bold text-[#24342B]">
                Selamat Datang di Ndalem Cokro
            </h1>

            @if(!empty($penyewa))
                <div class="mt-4 rounded-xl bg-[#FAF8F2] border border-[#ECE7DA] px-4 py-3 text-xs text-[#4B5851]">
                    <p class="font-bold text-[#24342B]">{{ $penyewa->nama }}</p>
                    <p class="mt-0.5 text-[#6B7268]">{{ $penyewa->email }}</p>
                </div>
            @endif

            <p class="mt-4 text-xs text-[#6B7268]">
                Mengalihkan Anda ke halaman kalender &amp; reservasi...
            </p>

            <a href="{{ route('reservasi.index') }}"
               class="mt-5 w-full inline-flex items-center justify-center rounded-lg bg-[#26382E] hover:bg-[#1D2C24] text-white text-sm font-semibold py-3.5 px-5 transition">
                Lanjut ke Reservasi →
            </a>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
setTimeout(() => {
    window.location.href = @json(route('reservasi.index'));
}, 1800);
</script>
@endpush