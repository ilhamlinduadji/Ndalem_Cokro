@extends('layouts.admin')

@section('title', 'Log Pembayaran')
@section('page-title', 'Log Midtrans')

@section('content')
    <div class="page-intro">
        <div>
            <h2>Log transaksi & notifikasi Midtrans</h2>
            <p>Riwayat mengikuti catatan pembayaran dan webhook yang tersimpan di database.</p>
        </div>
    </div>

    <div class="stats-grid stats-grid-three">
        <article class="stat-card">
            <span class="stat-label">Menunggu pembayaran</span>
            <strong>{{ number_format($pendingCount, 0, ',', '.') }} transaksi</strong>
        </article>
        <article class="stat-card">
            <span class="stat-label">Pembayaran settlement</span>
            <strong>{{ number_format($settlementCount, 0, ',', '.') }} transaksi</strong>
        </article>
        <article class="stat-card">
            <span class="stat-label">Total settlement tercatat</span>
            <strong>Rp {{ number_format((float) $settlementTotal, 0, ',', '.') }}</strong>
        </article>
    </div>

    <section class="panel filter-panel">
        <form method="GET" action="{{ route('admin.pembayaran.index') }}" class="filter-form payment-filter">
            <label class="sr-only" for="payment-search">Cari pembayaran</label>
            <input id="payment-search" name="q" type="search" placeholder="Cari order ID, ID booking, atau nama" value="{{ $filters['q'] ?? '' }}">
            <label class="sr-only" for="payment-status">Status transaksi</label>
            <select id="payment-status" name="status">
                <option value="">Semua status</option>
                @foreach (['pending', 'settlement', 'expire', 'cancel'] as $status)
                    <option value="{{ $status }}" @selected(($filters['status'] ?? '') === $status)>{{ ucfirst($status) }}</option>
                @endforeach
            </select>
            <button type="submit" class="button button-primary">Cari transaksi</button>
        </form>
    </section>

    <section class="panel table-panel">
        <div class="section-heading">
            <div>
                <p class="eyebrow">AUDIT PEMBAYARAN</p>
                <h2>{{ $payments->total() }} transaksi</h2>
            </div>
            <span class="helper-text">Status transaksi diperbarui melalui notifikasi gateway.</span>
        </div>
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Order ID</th>
                        <th>Waktu transaksi</th>
                        <th>Metode</th>
                        <th>Status</th>
                        <th>Nominal</th>
                        <th>Notifikasi</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($payments as $payment)
                        @php($latestLog = $payment->logMidtrans->first())
                        <tr>
                            <td>
                                <a class="table-link" href="{{ route('admin.pembayaran.show', $payment) }}">{{ $payment->order_id_midtrans }}</a>
                                <span class="cell-subtitle">{{ $payment->reservasi->kode_booking }} · {{ $payment->reservasi->penyewa->nama }}</span>
                            </td>
                            <td>{{ $payment->waktu_transaksi ? \Carbon\Carbon::parse($payment->waktu_transaksi)->locale('id')->translatedFormat('d M, H:i') : 'Belum ada' }}</td>
                            <td>{{ $payment->metode_pembayaran ?: '—' }}</td>
                            <td><span @class(['badge', 'badge-success' => $payment->status_bayar === 'settlement', 'badge-warning' => $payment->status_bayar === 'pending', 'badge-muted' => in_array($payment->status_bayar, ['expire', 'cancel'], true)])>{{ $payment->status_bayar }}</span></td>
                            <td>Rp {{ number_format((float) $payment->jumlah_bayar, 0, ',', '.') }}</td>
                            <td>{{ $latestLog?->status_notifikasi ?? 'Belum ada' }}</td>
                            <td><a class="button button-outline button-small" href="{{ route('admin.pembayaran.show', $payment) }}">Detail</a></td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="empty-state">Belum ada transaksi pembayaran yang cocok.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="pagination-wrap">{{ $payments->links() }}</div>
    </section>
@endsection
