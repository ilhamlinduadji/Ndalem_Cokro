@extends('layouts.admin')

@section('title', 'Dashboard Utama')
@section('page-title', 'Ringkasan Statistik & Audit Data Reservasi')

@section('content')
    <div class="stats-grid">
        <article class="stat-card">
            <span class="stat-label">Total reservasi bulan ini</span>
            <strong>{{ number_format($reservationsThisMonth, 0, ',', '.') }} transaksi</strong>
            <span class="stat-note">Dibuat pada {{ now()->locale('id')->translatedFormat('F Y') }}</span>
        </article>
        <article class="stat-card">
            <span class="stat-label">Pendapatan terkonfirmasi bulan ini</span>
            <strong>Rp {{ number_format((float) $revenueThisMonth, 0, ',', '.') }}</strong>
            <span class="stat-note">Hanya pembayaran settlement</span>
        </article>
        <article class="stat-card">
            <span class="stat-label">Unit penuh hari ini</span>
            <strong>{{ $fullHouseCount }} dari {{ $activeHouseCount }} unit</strong>
            <span class="stat-note">Reservasi aktif dan jadwal ditutup</span>
        </article>
        <article class="stat-card">
            <span class="stat-label">Pembayaran menunggu</span>
            <strong>{{ number_format($pendingPaymentCount, 0, ',', '.') }} transaksi</strong>
            <span class="stat-note">Status terakhir yang tercatat</span>
        </article>
    </div>

    <section class="panel">
        <div class="section-heading">
            <div>
                <p class="eyebrow">PEMANTAUAN TERBARU</p>
                <h2>Daftar reservasi terbaru</h2>
            </div>
            <a class="text-link" href="{{ route('admin.reservasi.index') }}">Lihat semua <span aria-hidden="true">→</span></a>
        </div>
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>ID order</th>
                        <th>Nama tamu</th>
                        <th>Rumah</th>
                        <th>Check-in</th>
                        <th>Check-out</th>
                        <th>Status</th>
                        <th>Total tagihan</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($latestReservations as $reservation)
                        <tr>
                            <td><a class="table-link" href="{{ route('admin.reservasi.show', $reservation) }}">{{ $reservation->kode_booking }}</a></td>
                            <td>{{ $reservation->penyewa->nama }}</td>
                            <td>{{ $reservation->rumah->nama_rumah }}</td>
                            <td>{{ \Carbon\Carbon::parse($reservation->tanggal_ci)->locale('id')->translatedFormat('d M Y') }}</td>
                            <td>{{ \Carbon\Carbon::parse($reservation->tanggal_co)->locale('id')->translatedFormat('d M Y') }}</td>
                            <td><span @class(['badge', 'badge-success' => $reservation->status_reservasi === 'Lunas', 'badge-warning' => $reservation->status_reservasi === 'Pending', 'badge-muted' => $reservation->status_reservasi === 'Batal'])>{{ $reservation->status_reservasi }}</span></td>
                            <td>Rp {{ number_format((float) $reservation->total_bayar, 0, ',', '.') }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="empty-state">Belum ada data reservasi.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
@endsection
