@extends('layouts.admin')

@section('title', 'Detail Pembayaran')
@section('page-title', 'Detail Pembayaran')

@section('content')
    <div class="page-intro detail-intro">
        <div>
            <a class="back-link" href="{{ route('admin.pembayaran.index') }}">← Kembali ke log pembayaran</a>
            <h2>{{ $payment->order_id_midtrans }}</h2>
            <p>Reservasi <a class="table-link" href="{{ route('admin.reservasi.show', $payment->reservasi) }}">{{ $payment->reservasi->kode_booking }}</a></p>
        </div>
        <span @class(['badge badge-large', 'badge-success' => $payment->status_bayar === 'settlement', 'badge-warning' => $payment->status_bayar === 'pending', 'badge-muted' => in_array($payment->status_bayar, ['expire', 'cancel'], true)])>{{ $payment->status_bayar }}</span>
    </div>

    <div class="detail-grid">
        <section class="panel">
            <p class="eyebrow">RINGKASAN TRANSAKSI</p>
            <div class="amount-highlight">Rp {{ number_format((float) $payment->jumlah_bayar, 0, ',', '.') }}</div>
            <dl class="detail-list">
                <div><dt>Order ID Midtrans</dt><dd>{{ $payment->order_id_midtrans }}</dd></div>
                <div><dt>Metode / kanal</dt><dd>{{ $payment->metode_pembayaran ?: 'Belum tercatat' }}</dd></div>
                <div><dt>Status reservasi</dt><dd>{{ $payment->reservasi->status_reservasi }}</dd></div>
                <div><dt>Waktu transaksi</dt><dd>{{ $payment->waktu_transaksi ? \Carbon\Carbon::parse($payment->waktu_transaksi)->locale('id')->translatedFormat('d M Y, H:i') : 'Belum dibayar' }}</dd></div>
                <div><dt>Kedaluwarsa</dt><dd>{{ \Carbon\Carbon::parse($payment->expired_at)->locale('id')->translatedFormat('d M Y, H:i') }}</dd></div>
            </dl>
            <p class="helper-text">Status pada halaman ini adalah catatan yang diterima; sinkronisasi gateway memerlukan konfigurasi Midtrans aktif.</p>
        </section>

        <section class="panel">
            <p class="eyebrow">JEJAK NOTIFIKASI SERVER</p>
            <h2>Riwayat webhook</h2>
            @forelse ($payment->logMidtrans as $log)
                <div class="timeline-item">
                    <span class="timeline-dot"></span>
                    <div>
                        <strong>{{ $log->status_notifikasi }}</strong>
                        <span class="cell-subtitle">{{ \Carbon\Carbon::parse($log->waktu_diterima)->locale('id')->translatedFormat('d M Y, H:i:s') }}</span>
                        @if ($log->transaction_id_midtrans)
                            <span class="cell-subtitle">Transaction ID: {{ $log->transaction_id_midtrans }}</span>
                        @endif
                    </div>
                </div>
            @empty
                <p class="empty-copy">Belum ada notifikasi Midtrans untuk transaksi ini.</p>
            @endforelse
            <p class="helper-text">Payload mentah dan signature tidak ditampilkan pada panel admin.</p>
        </section>
    </div>
@endsection
