@extends('layouts.admin')

@section('title', 'Kelola Reservasi')
@section('page-title', 'Kelola Reservasi')

@section('content')
    <div class="page-intro">
        <div>
            <h2>Kelola reservasi tamu</h2>
            <p>Pantau pembayaran, tanggal menginap, dan status reservasi dari satu tempat.</p>
        </div>
    </div>

    <section class="panel filter-panel">
        <form method="GET" action="{{ route('admin.reservasi.index') }}" class="filter-form">
            <label class="sr-only" for="reservation-search">Cari reservasi</label>
            <input id="reservation-search" name="q" type="search" placeholder="Cari ID order, nama, atau WhatsApp" value="{{ $filters['q'] ?? '' }}">
            <label class="sr-only" for="reservation-status">Status reservasi</label>
            <select id="reservation-status" name="status">
                <option value="">Semua status</option>
                @foreach (['Pending', 'Lunas', 'Batal'] as $status)
                    <option value="{{ $status }}" @selected(($filters['status'] ?? '') === $status)>{{ $status }}</option>
                @endforeach
            </select>
            <label class="sr-only" for="reservation-month">Bulan check-in</label>
            <input id="reservation-month" name="month" type="month" value="{{ $filters['month'] ?? '' }}">
            <button type="submit" class="button button-outline">Terapkan filter</button>
        </form>
    </section>

    <section class="panel table-panel">
        <div class="section-heading">
            <div>
                <p class="eyebrow">DATA RESERVASI</p>
                <h2>{{ $reservations->total() }} reservasi</h2>
            </div>
            <span class="helper-text">Data tamu dan harga sesuai snapshot transaksi</span>
        </div>
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>ID order</th>
                        <th>Nama tamu</th>
                        <th>Check-in / out</th>
                        <th>Pembayaran</th>
                        <th>Total</th>
                        <th>Kedatangan</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($reservations as $reservation)
                        @php($latestPayment = $reservation->pembayaran->first())
                        <tr>
                            <td><a class="table-link" href="{{ route('admin.reservasi.show', $reservation) }}">{{ $reservation->kode_booking }}</a></td>
                            <td>
                                <strong>{{ $reservation->penyewa->nama }}</strong>
                                <span class="cell-subtitle">{{ $reservation->rumah->nama_rumah }}</span>
                            </td>
                            <td>{{ \Carbon\Carbon::parse($reservation->tanggal_ci)->locale('id')->translatedFormat('d M') }} – {{ \Carbon\Carbon::parse($reservation->tanggal_co)->locale('id')->translatedFormat('d M Y') }}</td>
                            <td>
                                <span @class(['badge', 'badge-success' => $latestPayment?->status_bayar === 'settlement', 'badge-warning' => $latestPayment?->status_bayar === 'pending', 'badge-muted' => ! $latestPayment || in_array($latestPayment->status_bayar, ['expire', 'cancel'], true)])>
                                    {{ $latestPayment?->status_bayar ?? 'Belum ada' }}
                                </span>
                            </td>
                            <td>Rp {{ number_format((float) $reservation->total_bayar, 0, ',', '.') }}</td>
                            <td>{{ $reservation->status_reservasi === 'Batal' ? 'Dibatalkan' : ($reservation->tanggal_ci > today()->toDateString() ? 'Belum tiba' : ($reservation->tanggal_co <= today()->toDateString() ? 'Sudah check-out' : 'Sedang menginap')) }}</td>
                            <td><a class="button button-outline button-small" href="{{ route('admin.reservasi.show', $reservation) }}">Detail</a></td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="empty-state">Tidak ada reservasi yang cocok dengan filter.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="pagination-wrap">{{ $reservations->links() }}</div>
    </section>
@endsection
