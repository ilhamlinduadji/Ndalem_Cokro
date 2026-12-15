@extends('layouts.admin')

@section('title', 'Log Pembayaran')
@section('page-title', 'Log Midtrans')

@section('content')
    <div>
        <h2 class="mb-[7px] text-[22px] font-bold">Log transaksi & notifikasi Midtrans</h2>
        <p class="text-[12px] text-admin-muted">Riwayat mengikuti catatan pembayaran dan webhook yang tersimpan di database.</p>
    </div>

    <div class="grid gap-[14px] sm:grid-cols-3">
        <article class="flex min-h-[116px] flex-col justify-center gap-2 rounded-xl border border-[#2d3b35]/4 bg-white p-[18px]"><span class="text-[10px] text-admin-muted">Menunggu pembayaran</span><strong class="text-[18px]">{{ number_format($pendingCount, 0, ',', '.') }} transaksi</strong></article>
        <article class="flex min-h-[116px] flex-col justify-center gap-2 rounded-xl border border-[#2d3b35]/4 bg-white p-[18px]"><span class="text-[10px] text-admin-muted">Pembayaran settlement</span><strong class="text-[18px]">{{ number_format($settlementCount, 0, ',', '.') }} transaksi</strong></article>
        <article class="flex min-h-[116px] flex-col justify-center gap-2 rounded-xl border border-[#2d3b35]/4 bg-white p-[18px]"><span class="text-[10px] text-admin-muted">Total settlement tercatat</span><strong class="text-[18px]">Rp {{ number_format((float) $settlementTotal, 0, ',', '.') }}</strong></article>
    </div>

    <section class="rounded-xl border border-[#2d3b35]/4 bg-white p-[17px]">
        <form method="GET" action="{{ route('admin.pembayaran.index') }}" class="grid grid-cols-[minmax(200px,1.5fr)_minmax(135px,.7fr)_auto] gap-3 max-md:grid-cols-1">
            <label class="sr-only" for="payment-search">Cari pembayaran</label>
            <input class="min-h-[39px] rounded-[7px] border border-[#e1e5df] bg-[#f7f6f0] px-[11px] text-[11px]" id="payment-search" name="q" type="search" placeholder="Cari order ID, ID booking, atau nama" value="{{ $filters['q'] ?? '' }}">
            <label class="sr-only" for="payment-status">Status transaksi</label>
            <select class="min-h-[39px] rounded-[7px] border border-[#e1e5df] bg-[#f7f6f0] px-[11px] text-[11px]" id="payment-status" name="status">
                <option value="">Semua status</option>
                @foreach (['pending', 'settlement', 'expire', 'cancel'] as $status)
                    <option value="{{ $status }}" @selected(($filters['status'] ?? '') === $status)>{{ ucfirst($status) }}</option>
                @endforeach
            </select>
            <button type="submit" class="min-h-[38px] rounded-[7px] bg-admin-green px-[15px] text-[10px] font-bold text-white">Cari transaksi</button>
        </form>
    </section>

    <section class="rounded-xl border border-[#2d3b35]/4 bg-white p-[20px]">
        <div class="mb-[17px] flex items-center justify-between"><div><p class="mb-[5px] text-[9px] font-bold tracking-[0.13em] text-[#87918a]">AUDIT PEMBAYARAN</p><h2 class="text-[16px]">{{ $payments->total() }} transaksi</h2></div></div>
        <div class="overflow-x-auto">
            <table class="w-full border-collapse text-left">
                <thead><tr>
                    @foreach (['Order ID','Waktu transaksi','Metode','Status','Nominal','Notifikasi','Aksi'] as $heading)
                        <th class="border-b border-[#eef0eb] px-[10px] py-[13px] text-[9px] font-bold uppercase tracking-[0.06em] text-[#79837d]">{{ $heading }}</th>
                    @endforeach
                </tr></thead>
                <tbody>
                    @forelse ($payments as $payment)
                        @php($latestLog = $payment->logMidtrans->first())
                        <tr class="hover:bg-[#fafaf7]">
                            <td class="border-b border-[#eef0eb] px-[10px] py-[13px] text-[11px] text-[#4b5851]"><a class="font-bold text-admin-green" href="{{ route('admin.pembayaran.show', $payment) }}">{{ $payment->order_id_midtrans }}</a><span class="mt-[5px] block text-[9px] text-[#8a938d]">{{ $payment->reservasi->kode_booking }} · {{ $payment->reservasi->penyewa->nama }}</span></td>
                            <td class="border-b border-[#eef0eb] px-[10px] py-[13px] text-[11px]">{{ $payment->waktu_transaksi ? \Carbon\Carbon::parse($payment->waktu_transaksi)->locale('id')->translatedFormat('d M, H:i') : 'Belum ada' }}</td>
                            <td class="border-b border-[#eef0eb] px-[10px] py-[13px] text-[11px]">{{ $payment->metode_pembayaran ?: '—' }}</td>
                            <td class="border-b border-[#eef0eb] px-[10px] py-[13px] text-[11px]"><span @class(['inline-flex rounded-full px-[9px] py-[3px] text-[9px] font-bold', 'bg-[#e8f4eb] text-[#287044]' => $payment->status_bayar === 'settlement', 'bg-[#fbf0d7] text-[#8a611d]' => $payment->status_bayar === 'pending', 'bg-[#eef0ed] text-[#6f7772]' => in_array($payment->status_bayar, ['expire', 'cancel'], true)])>{{ $payment->status_bayar }}</span></td>
                            <td class="border-b border-[#eef0eb] px-[10px] py-[13px] text-[11px]">Rp {{ number_format((float) $payment->jumlah_bayar, 0, ',', '.') }}</td>
                            <td class="border-b border-[#eef0eb] px-[10px] py-[13px] text-[11px]">{{ $latestLog?->status_notifikasi ?? 'Belum ada' }}</td>
                            <td class="border-b border-[#eef0eb] px-[10px] py-[13px]"><a class="inline-flex min-h-[31px] items-center rounded-[7px] border border-[#dfe4df] px-[11px] text-[9px] font-bold" href="{{ route('admin.pembayaran.show', $payment) }}">Detail</a></td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="py-[30px] text-center text-[11px] text-admin-muted">Belum ada transaksi pembayaran yang cocok.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="mt-[18px]">{{ $payments->links() }}</div>
    </section>
@endsection
