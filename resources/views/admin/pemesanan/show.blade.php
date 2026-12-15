@extends('layouts.admin')

@section('title', 'Detail Reservasi')
@section('page-title', 'Detail Reservasi')

@section('content')
    <div class="flex items-center justify-between gap-[18px]">
        <div>
            <a class="mb-[10px] inline-block text-[10px] text-admin-muted" href="{{ route('admin.reservasi.index') }}">← Kembali ke daftar reservasi</a>
            <h2 class="mb-[7px] text-[22px]">Reservasi · {{ $reservation->kode_booking }}</h2>
            <p class="text-[12px] text-admin-muted">{{ $reservation->rumah->nama_rumah }} · {{ \Carbon\Carbon::parse($reservation->tanggal_ci)->locale('id')->translatedFormat('d M Y') }} – {{ \Carbon\Carbon::parse($reservation->tanggal_co)->locale('id')->translatedFormat('d M Y') }}</p>
        </div>
        <span @class(['inline-flex min-h-[30px] items-center rounded-full px-[13px] text-[11px] font-bold', 'bg-[#e8f4eb] text-[#287044]' => $reservation->status_reservasi === 'Lunas', 'bg-[#fbf0d7] text-[#8a611d]' => $reservation->status_reservasi === 'Pending', 'bg-[#eef0ed] text-[#6f7772]' => $reservation->status_reservasi === 'Batal'])>{{ $reservation->status_reservasi }}</span>
    </div>

    <div class="grid gap-[17px] md:grid-cols-2">
        <section class="rounded-xl border border-[#2d3b35]/4 bg-white p-[22px] shadow-[0_4px_18px_rgb(34_49_42/3%)]">
            <p class="mb-[7px] text-[9px] font-bold tracking-[0.13em] text-[#87918a]">INFORMASI TAMU</p>
            <h2 class="text-[16px]">{{ $reservation->penyewa->nama }}</h2>
            <dl class="mt-[17px]">
                <div class="grid grid-cols-[minmax(130px,.8fr)_minmax(0,1.2fr)] gap-[15px] border-b border-[#eef0eb] py-[11px]"><dt class="text-[10px] text-admin-muted">Email</dt><dd class="m-0 text-[10px] font-bold">{{ $reservation->penyewa->email }}</dd></div>
                <div class="grid grid-cols-[minmax(130px,.8fr)_minmax(0,1.2fr)] gap-[15px] border-b border-[#eef0eb] py-[11px]"><dt class="text-[10px] text-admin-muted">WhatsApp</dt><dd class="m-0 text-[10px] font-bold">{{ $reservation->penyewa->no_hp ?: 'Belum diatur' }}</dd></div>
                <div class="grid grid-cols-[minmax(130px,.8fr)_minmax(0,1.2fr)] gap-[15px] border-b border-[#eef0eb] py-[11px]"><dt class="text-[10px] text-admin-muted">Alamat</dt><dd class="m-0 text-[10px] font-bold">{{ $reservation->penyewa->alamat ?: 'Belum diatur' }}</dd></div>
                <div class="grid grid-cols-[minmax(130px,.8fr)_minmax(0,1.2fr)] gap-[15px] border-b border-[#eef0eb] py-[11px]"><dt class="text-[10px] text-admin-muted">Jumlah tamu</dt><dd class="m-0 text-[10px] font-bold">{{ $reservation->jumlah_tamu }} orang</dd></div>
                <div class="grid grid-cols-[minmax(130px,.8fr)_minmax(0,1.2fr)] gap-[15px] py-[11px]"><dt class="text-[10px] text-admin-muted">Status kedatangan</dt><dd class="m-0"><span class="inline-flex rounded-full bg-[#edf2ef] px-[9px] py-[3px] text-[9px] font-bold text-admin-green">{{ $arrivalStatus }}</span></dd></div>
            </dl>
        </section>

        <section class="rounded-xl border border-[#2d3b35]/4 bg-white p-[22px] shadow-[0_4px_18px_rgb(34_49_42/3%)]">
            <p class="mb-[7px] text-[9px] font-bold tracking-[0.13em] text-[#87918a]">RINGKASAN TAGIHAN</p>
            <div class="my-[15px] text-[23px] font-extrabold text-[#318454]">Rp {{ number_format((float) $reservation->total_bayar, 0, ',', '.') }}</div>
            <dl>
                <div class="grid grid-cols-[minmax(130px,.8fr)_minmax(0,1.2fr)] gap-[15px] border-b border-[#eef0eb] py-[11px]"><dt class="text-[10px] text-admin-muted">Harga per malam</dt><dd class="m-0 text-[10px] font-bold">Rp {{ number_format((float) $reservation->harga_per_malam_snapshot, 0, ',', '.') }}</dd></div>
                <div class="grid grid-cols-[minmax(130px,.8fr)_minmax(0,1.2fr)] gap-[15px] border-b border-[#eef0eb] py-[11px]"><dt class="text-[10px] text-admin-muted">Diskon</dt><dd class="m-0 text-[10px] font-bold">Rp {{ number_format((float) $reservation->nominal_diskon_snapshot, 0, ',', '.') }}</dd></div>
                <div class="grid grid-cols-[minmax(130px,.8fr)_minmax(0,1.2fr)] gap-[15px] border-b border-[#eef0eb] py-[11px]"><dt class="text-[10px] text-admin-muted">Jumlah malam</dt><dd class="m-0 text-[10px] font-bold">{{ \Carbon\Carbon::parse($reservation->tanggal_ci)->diffInDays(\Carbon\Carbon::parse($reservation->tanggal_co)) }} malam</dd></div>
                <div class="grid grid-cols-[minmax(130px,.8fr)_minmax(0,1.2fr)] gap-[15px] py-[11px]"><dt class="text-[10px] text-admin-muted">Dibuat</dt><dd class="m-0 text-[10px] font-bold">{{ \Carbon\Carbon::parse($reservation->created_at)->locale('id')->translatedFormat('d M Y, H:i') }}</dd></div>
            </dl>
        </section>
    </div>

    <section class="rounded-xl border border-[#2d3b35]/4 bg-white p-[22px] shadow-[0_4px_18px_rgb(34_49_42/3%)]">
        <div class="mb-[17px] flex items-center justify-between gap-4">
            <div><p class="mb-[5px] text-[9px] font-bold tracking-[0.13em] text-[#87918a]">RIWAYAT TRANSAKSI</p><h2 class="text-[16px]">Pembayaran</h2></div>
            <a class="text-[11px] font-bold text-admin-green" href="{{ route('admin.pembayaran.index', ['q' => $reservation->kode_booking]) }}">Buka log pembayaran →</a>
        </div>
        @forelse ($reservation->pembayaran as $payment)
            <div class="grid grid-cols-[minmax(140px,1.3fr)_minmax(110px,1fr)_auto_minmax(100px,1fr)] items-center gap-[14px] border-t border-[#eef0eb] py-[14px] text-[10px]">
                <div><a class="font-bold text-admin-green" href="{{ route('admin.pembayaran.show', $payment) }}">{{ $payment->order_id_midtrans }}</a><span class="mt-[5px] block text-[9px] text-[#8a938d]">{{ $payment->metode_pembayaran ?: 'Metode belum tercatat' }}</span></div>
                <strong>Rp {{ number_format((float) $payment->jumlah_bayar, 0, ',', '.') }}</strong>
                <span @class(['inline-flex rounded-full px-[9px] py-[3px] text-[9px] font-bold', 'bg-[#e8f4eb] text-[#287044]' => $payment->status_bayar === 'settlement', 'bg-[#fbf0d7] text-[#8a611d]' => $payment->status_bayar === 'pending', 'bg-[#eef0ed] text-[#6f7772]' => in_array($payment->status_bayar, ['expire', 'cancel'], true)])>{{ $payment->status_bayar }}</span>
            </div>
        @empty
            <p class="text-[11px] text-admin-muted">Belum ada transaksi pembayaran untuk reservasi ini.</p>
        @endforelse
    </section>

    @if ($canCancel)
        <section class="flex items-center justify-between gap-4 rounded-xl border border-[#f0d6d3] bg-[#fffafa] p-[22px]">
            <div><h2 class="mb-[6px] text-[14px]">Batalkan reservasi pending</h2><p class="m-0 text-[10px] leading-[1.5] text-admin-muted">Reservasi hanya dapat dibatalkan bila belum ada transaksi Midtrans aktif.</p></div>
            <form method="POST" action="{{ route('admin.reservasi.cancel', $reservation) }}" onsubmit="return confirm('Yakin ingin membatalkan reservasi ini?')">
                @csrf
                <button class="min-h-[38px] rounded-[7px] bg-[#a9433b] px-[15px] text-[10px] font-bold text-white" type="submit">Batalkan reservasi</button>
            </form>
        </section>
    @endif
@endsection
