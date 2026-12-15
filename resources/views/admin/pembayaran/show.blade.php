@extends('layouts.admin')

@section('title', 'Detail Pembayaran')
@section('page-title', 'Detail Pembayaran')

@section('content')
    <div class="flex items-center justify-between gap-[18px]">
        <div>
            <a class="mb-[10px] inline-block text-[10px] text-admin-muted" href="{{ route('admin.pembayaran.index') }}">← Kembali ke log pembayaran</a>
            <h2 class="text-[22px]">{{ $payment->order_id_midtrans }}</h2>
            <p class="text-[12px] text-admin-muted">Reservasi <a class="font-bold text-admin-green" href="{{ route('admin.reservasi.show', $payment->reservasi) }}">{{ $payment->reservasi->kode_booking }}</a></p>
        </div>
        <span @class(['inline-flex min-h-[30px] items-center rounded-full px-[13px] text-[11px] font-bold', 'bg-[#e8f4eb] text-[#287044]' => $payment->status_bayar === 'settlement', 'bg-[#fbf0d7] text-[#8a611d]' => $payment->status_bayar === 'pending', 'bg-[#eef0ed] text-[#6f7772]' => in_array($payment->status_bayar, ['expire', 'cancel'], true)])>{{ $payment->status_bayar }}</span>
    </div>

    <div class="grid gap-[17px] md:grid-cols-2">
        <section class="rounded-xl border border-[#2d3b35]/4 bg-white p-[22px]">
            <p class="mb-[7px] text-[9px] font-bold tracking-[0.13em] text-[#87918a]">RINGKASAN TRANSAKSI</p>
            <div class="my-[15px] text-[23px] font-extrabold text-[#318454]">Rp {{ number_format((float) $payment->jumlah_bayar, 0, ',', '.') }}</div>
            <dl>
                <div class="grid grid-cols-[minmax(130px,.8fr)_minmax(0,1.2fr)] gap-[15px] border-b border-[#eef0eb] py-[11px]"><dt class="text-[10px] text-admin-muted">Order ID Midtrans</dt><dd class="m-0 text-[10px] font-bold">{{ $payment->order_id_midtrans }}</dd></div>
                <div class="grid grid-cols-[minmax(130px,.8fr)_minmax(0,1.2fr)] gap-[15px] border-b border-[#eef0eb] py-[11px]"><dt class="text-[10px] text-admin-muted">Metode / kanal</dt><dd class="m-0 text-[10px] font-bold">{{ $payment->metode_pembayaran ?: 'Belum tercatat' }}</dd></div>
                <div class="grid grid-cols-[minmax(130px,.8fr)_minmax(0,1.2fr)] gap-[15px] border-b border-[#eef0eb] py-[11px]"><dt class="text-[10px] text-admin-muted">Status reservasi</dt><dd class="m-0 text-[10px] font-bold">{{ $payment->reservasi->status_reservasi }}</dd></div>
                <div class="grid grid-cols-[minmax(130px,.8fr)_minmax(0,1.2fr)] gap-[15px] border-b border-[#eef0eb] py-[11px]"><dt class="text-[10px] text-admin-muted">Waktu transaksi</dt><dd class="m-0 text-[10px] font-bold">{{ $payment->waktu_transaksi ? \Carbon\Carbon::parse($payment->waktu_transaksi)->locale('id')->translatedFormat('d M Y, H:i') : 'Belum dibayar' }}</dd></div>
                <div class="grid grid-cols-[minmax(130px,.8fr)_minmax(0,1.2fr)] gap-[15px] py-[11px]"><dt class="text-[10px] text-admin-muted">Kedaluwarsa</dt><dd class="m-0 text-[10px] font-bold">{{ \Carbon\Carbon::parse($payment->expired_at)->locale('id')->translatedFormat('d M Y, H:i') }}</dd></div>
            </dl>
        </section>

        <section class="rounded-xl border border-[#2d3b35]/4 bg-white p-[22px]">
            <p class="mb-[7px] text-[9px] font-bold tracking-[0.13em] text-[#87918a]">JEJAK NOTIFIKASI SERVER</p>
            <h2 class="mb-[17px] text-[16px]">Riwayat webhook</h2>
            @forelse ($payment->logMidtrans as $log)
                <div class="relative border-l border-[#dfe7df] pb-[18px] pl-[16px]">
                    <span class="absolute left-[-4px] top-[6px] size-[7px] rounded-full bg-admin-gold"></span>
                    <strong class="block text-[11px]">{{ $log->status_notifikasi }}</strong>
                    <span class="mt-[5px] block text-[9px] text-[#8a938d]">{{ \Carbon\Carbon::parse($log->waktu_diterima)->locale('id')->translatedFormat('d M Y, H:i:s') }}</span>
                    @if ($log->transaction_id_midtrans)
                        <span class="mt-[5px] block text-[9px] text-[#8a938d]">Transaction ID: {{ $log->transaction_id_midtrans }}</span>
                    @endif
                </div>
            @empty
                <p class="text-[11px] text-admin-muted">Belum ada notifikasi Midtrans untuk transaksi ini.</p>
            @endforelse
        </section>
    </div>
@endsection
