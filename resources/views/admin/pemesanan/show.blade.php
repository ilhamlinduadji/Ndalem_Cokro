@extends('layouts.admin')

@section('title', 'Detail Reservasi')
@section('page-title', 'Detail Reservasi')

@section('content')
    <div class="page-intro detail-intro">
        <div>
            <a class="back-link" href="{{ route('admin.reservasi.index') }}">← Kembali ke daftar reservasi</a>
            <h2>Reservasi · {{ $reservation->kode_booking }}</h2>
            <p>{{ $reservation->rumah->nama_rumah }} · {{ \Carbon\Carbon::parse($reservation->tanggal_ci)->locale('id')->translatedFormat('d M Y') }} – {{ \Carbon\Carbon::parse($reservation->tanggal_co)->locale('id')->translatedFormat('d M Y') }}</p>
        </div>
        <span @class(['badge badge-large', 'badge-success' => $reservation->status_reservasi === 'Lunas', 'badge-warning' => $reservation->status_reservasi === 'Pending', 'badge-muted' => $reservation->status_reservasi === 'Batal'])>{{ $reservation->status_reservasi }}</span>
    </div>

    <div class="detail-grid">
        <section class="panel">
            <p class="eyebrow">INFORMASI TAMU</p>
            <h2>{{ $reservation->penyewa->nama }}</h2>
            <dl class="detail-list">
                <div><dt>Email</dt><dd>{{ $reservation->penyewa->email }}</dd></div>
                <div><dt>WhatsApp</dt><dd>{{ $reservation->penyewa->no_hp ?: 'Belum diatur' }}</dd></div>
                <div><dt>Alamat</dt><dd>{{ $reservation->penyewa->alamat ?: 'Belum diatur' }}</dd></div>
                <div><dt>Jumlah tamu</dt><dd>{{ $reservation->jumlah_tamu }} orang</dd></div>
                <div><dt>Status kedatangan</dt><dd><span class="badge badge-neutral">{{ $arrivalStatus }}</span></dd></div>
            </dl>
            <p class="helper-text">Status kedatangan diturunkan dari tanggal check-in/check-out dan tidak disimpan sebagai status terpisah.</p>
        </section>

        <section class="panel">
            <p class="eyebrow">RINGKASAN TAGIHAN</p>
            <div class="amount-highlight">Rp {{ number_format((float) $reservation->total_bayar, 0, ',', '.') }}</div>
            <dl class="detail-list">
                <div><dt>Harga per malam (snapshot)</dt><dd>Rp {{ number_format((float) $reservation->harga_per_malam_snapshot, 0, ',', '.') }}</dd></div>
                <div><dt>Diskon (snapshot)</dt><dd>Rp {{ number_format((float) $reservation->nominal_diskon_snapshot, 0, ',', '.') }}</dd></div>
                <div><dt>Jumlah malam</dt><dd>{{ \Carbon\Carbon::parse($reservation->tanggal_ci)->diffInDays(\Carbon\Carbon::parse($reservation->tanggal_co)) }} malam</dd></div>
                <div><dt>Dibuat</dt><dd>{{ \Carbon\Carbon::parse($reservation->created_at)->locale('id')->translatedFormat('d M Y, H:i') }}</dd></div>
            </dl>
        </section>
    </div>

    <section class="panel">
        <div class="section-heading">
            <div>
                <p class="eyebrow">RIWAYAT TRANSAKSI</p>
                <h2>Pembayaran</h2>
            </div>
            <a class="text-link" href="{{ route('admin.pembayaran.index', ['q' => $reservation->kode_booking]) }}">Buka log pembayaran →</a>
        </div>
        @forelse ($reservation->pembayaran as $payment)
            <div class="payment-row">
                <div>
                    <a class="table-link" href="{{ route('admin.pembayaran.show', $payment) }}">{{ $payment->order_id_midtrans }}</a>
                    <span class="cell-subtitle">{{ $payment->metode_pembayaran ?: 'Metode belum tercatat' }}</span>
                </div>
                <strong>Rp {{ number_format((float) $payment->jumlah_bayar, 0, ',', '.') }}</strong>
                <span @class(['badge', 'badge-success' => $payment->status_bayar === 'settlement', 'badge-warning' => $payment->status_bayar === 'pending', 'badge-muted' => in_array($payment->status_bayar, ['expire', 'cancel'], true)])>{{ $payment->status_bayar }}</span>
                <span class="helper-text">{{ $payment->waktu_transaksi ? \Carbon\Carbon::parse($payment->waktu_transaksi)->locale('id')->translatedFormat('d M Y, H:i') : 'Belum dibayar' }}</span>
            </div>
        @empty
            <p class="empty-copy">Belum ada transaksi pembayaran untuk reservasi ini.</p>
        @endforelse
    </section>

    @if ($canCancel)
        <section class="panel danger-panel">
            <div>
                <h2>Batalkan reservasi pending</h2>
                <p>Reservasi hanya dapat dibatalkan di sini bila belum ada transaksi Midtrans yang masih pending atau settlement.</p>
            </div>
            <form method="POST" action="{{ route('admin.reservasi.cancel', $reservation) }}" onsubmit="return confirm('Yakin ingin membatalkan reservasi ini?')">
                @csrf
                <button class="button button-danger" type="submit">Batalkan reservasi</button>
            </form>
        </section>
    @endif
@endsection
