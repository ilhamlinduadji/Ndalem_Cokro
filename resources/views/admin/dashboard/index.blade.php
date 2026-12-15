@extends('layouts.admin')

@section('title', 'Dashboard Utama')
@section('page-title', 'Ringkasan Statistik & Audit Data Reservasi')

@section('content')
    <div class="grid gap-[14px] sm:grid-cols-2 xl:grid-cols-4">
        <article class="flex min-h-[116px] flex-col justify-center gap-2 rounded-xl border border-[#2d3b35]/4 bg-white px-[18px] py-[18px] shadow-[0_4px_18px_rgb(34_49_42/3%)]">
            <span class="text-[10px] text-admin-muted">Total reservasi bulan ini</span>
            <strong class="text-[18px] tracking-[-0.02em]">{{ number_format($reservationsThisMonth, 0, ',', '.') }} transaksi</strong>
            <span class="text-[9px] text-admin-muted">Dibuat pada {{ now()->locale('id')->translatedFormat('F Y') }}</span>
        </article>
        <article class="flex min-h-[116px] flex-col justify-center gap-2 rounded-xl border border-[#2d3b35]/4 bg-white px-[18px] py-[18px] shadow-[0_4px_18px_rgb(34_49_42/3%)]">
            <span class="text-[10px] text-admin-muted">Pendapatan terkonfirmasi bulan ini</span>
            <strong class="text-[18px] tracking-[-0.02em]">Rp {{ number_format((float) $revenueThisMonth, 0, ',', '.') }}</strong>
            <span class="text-[9px] text-admin-muted">Hanya pembayaran settlement</span>
        </article>
        <article class="flex min-h-[116px] flex-col justify-center gap-2 rounded-xl border border-[#2d3b35]/4 bg-white px-[18px] py-[18px] shadow-[0_4px_18px_rgb(34_49_42/3%)]">
            <span class="text-[10px] text-admin-muted">Unit penuh hari ini</span>
            <strong class="text-[18px] tracking-[-0.02em]">{{ $fullHouseCount }} dari {{ $activeHouseCount }} unit</strong>
            <span class="text-[9px] text-admin-muted">Reservasi aktif dan jadwal ditutup</span>
        </article>
        <article class="flex min-h-[116px] flex-col justify-center gap-2 rounded-xl border border-[#2d3b35]/4 bg-white px-[18px] py-[18px] shadow-[0_4px_18px_rgb(34_49_42/3%)]">
            <span class="text-[10px] text-admin-muted">Pembayaran menunggu</span>
            <strong class="text-[18px] tracking-[-0.02em]">{{ number_format($pendingPaymentCount, 0, ',', '.') }} transaksi</strong>
            <span class="text-[9px] text-admin-muted">Status terakhir yang tercatat</span>
        </article>
    </div>

    <section class="rounded-xl border border-[#2d3b35]/4 bg-white p-[22px] shadow-[0_4px_18px_rgb(34_49_42/3%)]">
        <div class="mb-[17px] flex items-center justify-between gap-4">
            <div>
                <p class="mb-[5px] text-[9px] font-bold tracking-[0.13em] text-[#87918a]">PEMANTAUAN TERBARU</p>
                <h2 class="m-0 text-[16px]">Daftar reservasi terbaru</h2>
            </div>
            <a class="text-[11px] font-bold text-admin-green hover:text-admin-gold" href="{{ route('admin.reservasi.index') }}">Lihat semua <span aria-hidden="true">→</span></a>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full border-collapse text-left">
                <thead>
                    <tr>
                        <th class="border-b border-[#eef0eb] px-[10px] py-[13px] text-[9px] font-bold uppercase tracking-[0.06em] text-[#79837d]">ID order</th>
                        <th class="border-b border-[#eef0eb] px-[10px] py-[13px] text-[9px] font-bold uppercase tracking-[0.06em] text-[#79837d]">Nama tamu</th>
                        <th class="border-b border-[#eef0eb] px-[10px] py-[13px] text-[9px] font-bold uppercase tracking-[0.06em] text-[#79837d]">Rumah</th>
                        <th class="border-b border-[#eef0eb] px-[10px] py-[13px] text-[9px] font-bold uppercase tracking-[0.06em] text-[#79837d]">Check-in</th>
                        <th class="border-b border-[#eef0eb] px-[10px] py-[13px] text-[9px] font-bold uppercase tracking-[0.06em] text-[#79837d]">Check-out</th>
                        <th class="border-b border-[#eef0eb] px-[10px] py-[13px] text-[9px] font-bold uppercase tracking-[0.06em] text-[#79837d]">Status</th>
                        <th class="border-b border-[#eef0eb] px-[10px] py-[13px] text-[9px] font-bold uppercase tracking-[0.06em] text-[#79837d]">Total tagihan</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($latestReservations as $reservation)
                        <tr class="hover:bg-[#fafaf7]">
                            <td class="border-b border-[#eef0eb] px-[10px] py-[13px] text-[11px] text-[#4b5851]"><a class="font-bold text-admin-green hover:text-admin-gold" href="{{ route('admin.reservasi.show', $reservation) }}">{{ $reservation->kode_booking }}</a></td>
                            <td class="border-b border-[#eef0eb] px-[10px] py-[13px] text-[11px] text-[#4b5851]">{{ $reservation->penyewa->nama }}</td>
                            <td class="border-b border-[#eef0eb] px-[10px] py-[13px] text-[11px] text-[#4b5851]">{{ $reservation->rumah->nama_rumah }}</td>
                            <td class="border-b border-[#eef0eb] px-[10px] py-[13px] text-[11px] text-[#4b5851]">{{ \Carbon\Carbon::parse($reservation->tanggal_ci)->locale('id')->translatedFormat('d M Y') }}</td>
                            <td class="border-b border-[#eef0eb] px-[10px] py-[13px] text-[11px] text-[#4b5851]">{{ \Carbon\Carbon::parse($reservation->tanggal_co)->locale('id')->translatedFormat('d M Y') }}</td>
                            <td class="border-b border-[#eef0eb] px-[10px] py-[13px] text-[11px] text-[#4b5851]"><span @class(['inline-flex min-h-[23px] items-center rounded-full px-[9px] py-[3px] text-[9px] font-bold capitalize', 'bg-[#e8f4eb] text-[#287044]' => $reservation->status_reservasi === 'Lunas', 'bg-[#fbf0d7] text-[#8a611d]' => $reservation->status_reservasi === 'Pending', 'bg-[#eef0ed] text-[#6f7772]' => $reservation->status_reservasi === 'Batal'])>{{ $reservation->status_reservasi }}</span></td>
                            <td class="border-b border-[#eef0eb] px-[10px] py-[13px] text-[11px] text-[#4b5851]">Rp {{ number_format((float) $reservation->total_bayar, 0, ',', '.') }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="empty-state">Belum ada data reservasi.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
@endsection
