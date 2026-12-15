@extends('layouts.public')

@section('title', 'Login Berhasil — Ndalem Cokro')
@section('hide_navbar', true)
@section('hide_footer', true)

@section('content')
<div class="flex-1 flex items-center justify-center px-4 py-10 bg-[#F6F3EA]">
    <div class="max-w-lg w-full bg-white border border-[#24342B]/30 p-12 text-center">
        <div class="mx-auto flex h-16 w-16 items-center justify-center rounded-full bg-[#E8F5EC] border border-[#86C59A] text-[#1E6F43]">
            <svg class="h-8 w-8" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
            </svg>
        </div>

        <h1 class="mt-6 text-2xl font-bold text-[#24342B]">Berhasil Silahkan Reservasi</h1>

        @if(!empty($penyewa))
            <p class="mt-2 text-sm text-[#6B7268]">{{ $penyewa->nama }} ({{ $penyewa->email }})</p>
        @endif

        <div class="mt-7 flex flex-col sm:flex-row items-center justify-center gap-3">
            <a href="{{ route('reservasi.index') }}"
               class="w-full sm:w-auto inline-flex items-center justify-center rounded-lg bg-[#26382E] hover:bg-[#1D2C24] text-white text-sm font-semibold py-3 px-6 transition">
                Lanjut ke Reservasi
            </a>
            <a href="{{ url('/') }}"
               class="w-full sm:w-auto inline-flex items-center justify-center rounded-lg border border-[#24342B] hover:bg-[#F5F1E6] text-[#24342B] text-sm font-medium py-3 px-5 transition">
                Kembali ke Beranda
            </a>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
setTimeout(() => {
    window.location.href = "{{ route('reservasi.index') }}";
}, 1800);
</script>
@endpush