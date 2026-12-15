@extends('layouts.admin')

@section('title', 'Detail Log Midtrans #' . $log->id_log . ' — Ndalem Cokro')
@section('header_title', 'Detail Log Midtrans')

@section('content')
<div class="space-y-6">
    <div>
        <a href="{{ route('admin.log-midtrans.index') }}"
           class="inline-flex items-center text-xs font-medium text-[#6B7268] hover:text-[#24342B] mb-2">
            ← Kembali ke Log Midtrans
        </a>
        <h2 class="text-2xl font-bold text-[#24342B]">
            {{ $log->pembayaran->order_id_midtrans ?? 'Log #' . $log->id_log }}
        </h2>
        <p class="text-sm text-[#6B7268] mt-0.5">
            Diterima {{ \Carbon\Carbon::parse($log->waktu_diterima)->format('d M Y, H:i:s') }} WIB
        </p>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
        <!-- Ringkasan & Jejak Notifikasi -->
        <div class="lg:col-span-5 space-y-6">
            <div class="bg-white rounded-2xl border border-[#ECE7DA] p-6 space-y-3 text-sm">
                <h3 class="text-base font-bold text-[#24342B] border-b border-[#ECE7DA] pb-3">Informasi Transaksi</h3>
                <div class="flex justify-between gap-3">
                    <span class="text-[#6B7268]">Kode Booking</span>
                    <span class="font-semibold text-[#24342B]">{{ $log->pembayaran->reservasi->kode_booking ?? '-' }}</span>
                </div>
                <div class="flex justify-between gap-3">
                    <span class="text-[#6B7268] shrink-0 ">Nama Tamu</span>
                    <span class="font-semibold text-[#24342B] text-right">{{ $log->pembayaran->reservasi->penyewa->nama ?? '-' }}</span>
                </div>
                <div class="flex justify-between gap-3">
                    <span class="text-[#6B7268]">Transaction ID</span>
                    <span class="font-mono text-xs text-[#24342B] break-all text-right">{{ $log->transaction_id_midtrans ?? '-' }}</span>
                </div>
                <div class="flex justify-between gap-3">
                    <span class="text-[#6B7268]">Status Notifikasi</span>
                    <span class="font-bold uppercase text-[#1E6F43]">{{ $log->status_notifikasi }}</span>
                </div>
            </div>

            <div class="bg-white rounded-2xl border border-[#ECE7DA] p-6">
                <h3 class="text-base font-bold text-[#24342B] mb-4">Jejak Notifikasi Server</h3>
                <div class="space-y-4 border-l-2 border-[#ECE7DA] pl-4">
                    @foreach($jejakNotifikasi as $item)
                        <div class="relative">
                            <span class="w-2.5 h-2.5 rounded-full bg-[#B59A5B] absolute -left-[21px] top-1"></span>
                            <p class="text-sm font-bold uppercase text-[#24342B]">{{ $item->status_notifikasi }}</p>
                            <p class="text-xs text-[#6B7268]">{{ \Carbon\Carbon::parse($item->waktu_diterima)->format('d M Y, H:i:s') }} WIB</p>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

        <!-- Raw JSON Payload -->
        <div class="lg:col-span-7 bg-white rounded-2xl border border-[#ECE7DA] p-6">
            <h3 class="text-base font-bold text-[#24342B] mb-3">Payload Response Midtrans (Sanitized)</h3>
            <pre class="bg-[#1D2C24] text-[#F6F3EA] text-xs rounded-xl p-4 overflow-x-auto leading-relaxed">{{ json_encode($log->payload_response, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES) }}</pre>
        </div>
    </div>
</div>
@endsection