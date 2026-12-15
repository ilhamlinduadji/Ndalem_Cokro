@extends('layouts.admin')

@section('title', 'Kelola Reservasi')
@section('page-title', 'Kelola Reservasi')

@section('content')
    <div>
        <div>
            <h2 class="mb-[7px] text-[22px] font-bold tracking-[-0.025em]">Kelola reservasi tamu</h2>
            <p class="m-0 text-[12px] leading-[1.6] text-admin-muted">Pantau pembayaran, tanggal menginap, dan status reservasi dari satu tempat.</p>
        </div>
    </div>

    <section class="rounded-xl border border-[#2d3b35]/4 bg-white p-[17px] shadow-[0_4px_18px_rgb(34_49_42/3%)]">
        <form method="GET" action="{{ route('admin.reservasi.index') }}" class="grid grid-cols-[minmax(200px,1.5fr)_minmax(135px,.7fr)_minmax(150px,.7fr)_auto] gap-3 max-md:grid-cols-2">
            <label class="sr-only" for="reservation-search">Cari reservasi</label>
            <input class="min-h-[39px] w-full rounded-[7px] border border-[#e1e5df] bg-[#f7f6f0] px-[11px] py-[9px] text-[11px] max-md:col-span-2" id="reservation-search" name="q" type="search" placeholder="Cari ID order, nama, atau WhatsApp" value="{{ $filters['q'] ?? '' }}">
            <label class="sr-only" for="reservation-status">Status reservasi</label>
            <select class="min-h-[39px] w-full rounded-[7px] border border-[#e1e5df] bg-[#f7f6f0] px-[11px] py-[9px] text-[11px]" id="reservation-status" name="status">
                <option value="">Semua status</option>
                @foreach (['Pending', 'Lunas', 'Batal'] as $status)
                    <option value="{{ $status }}" @selected(($filters['status'] ?? '') === $status)>{{ $status }}</option>
                @endforeach
            </select>
            <label class="sr-only" for="reservation-month">Bulan check-in</label>
            <input class="min-h-[39px] w-full rounded-[7px] border border-[#e1e5df] bg-[#f7f6f0] px-[11px] py-[9px] text-[11px]" id="reservation-month" name="month" type="month" value="{{ $filters['month'] ?? '' }}">
            <button type="submit" class="inline-flex min-h-[38px] items-center justify-center rounded-[7px] border border-[#dfe4df] px-[15px] text-[10px] font-bold max-md:col-span-2">Terapkan filter</button>
        </form>
    </section>

    <section class="rounded-xl border border-[#2d3b35]/4 bg-white p-[20px] shadow-[0_4px_18px_rgb(34_49_42/3%)]">
        <div class="mb-[17px] flex items-center justify-between gap-4">
            <div>
                <p class="mb-[5px] text-[9px] font-bold tracking-[0.13em] text-[#87918a]">DATA RESERVASI</p>
                <h2 class="text-[16px]">{{ $reservations->total() }} reservasi</h2>
            </div>
            <span class="text-[9px] leading-[1.5] text-[#838d86]">Data tamu dan harga sesuai snapshot transaksi</span>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full border-collapse text-left">
                <thead>
                    <tr>
                        @foreach (['ID order','Nama tamu','Check-in / out','Pembayaran','Total','Kedatangan','Aksi'] as $heading)
                            <th class="border-b border-[#eef0eb] px-[10px] py-[13px] text-[9px] font-bold uppercase tracking-[0.06em] text-[#79837d]">{{ $heading }}</th>
                        @endforeach
                    </tr>
                </thead>
                <tbody>
                    @forelse ($reservations as $reservation)
                        @php($latestPayment = $reservation->pembayaran->first())
                        <tr class="hover:bg-[#fafaf7]">
                            <td class="border-b border-[#eef0eb] px-[10px] py-[13px] text-[11px] text-[#4b5851]"><a class="font-bold text-admin-green" href="{{ route('admin.reservasi.show', $reservation) }}">{{ $reservation->kode_booking }}</a></td>
                            <td class="border-b border-[#eef0eb] px-[10px] py-[13px] text-[11px] text-[#4b5851]">
                                <strong>{{ $reservation->penyewa->nama }}</strong>
                                <span class="mt-[5px] block text-[9px] text-[#8a938d]">{{ $reservation->rumah->nama_rumah }}</span>
                            </td>
                            <td class="border-b border-[#eef0eb] px-[10px] py-[13px] text-[11px] text-[#4b5851]">{{ \Carbon\Carbon::parse($reservation->tanggal_ci)->locale('id')->translatedFormat('d M') }} – {{ \Carbon\Carbon::parse($reservation->tanggal_co)->locale('id')->translatedFormat('d M Y') }}</td>
                            <td class="border-b border-[#eef0eb] px-[10px] py-[13px] text-[11px] text-[#4b5851]">
                                <span @class(['inline-flex min-h-[23px] items-center rounded-full px-[9px] py-[3px] text-[9px] font-bold', 'bg-[#e8f4eb] text-[#287044]' => $latestPayment?->status_bayar === 'settlement', 'bg-[#fbf0d7] text-[#8a611d]' => $latestPayment?->status_bayar === 'pending', 'bg-[#eef0ed] text-[#6f7772]' => ! $latestPayment || in_array($latestPayment->status_bayar, ['expire', 'cancel'], true)])>
                                    {{ $latestPayment?->status_bayar ?? 'Belum ada' }}
                                </span>
                            </td>
                            <td class="border-b border-[#eef0eb] px-[10px] py-[13px] text-[11px] text-[#4b5851]">Rp {{ number_format((float) $reservation->total_bayar, 0, ',', '.') }}</td>
                            <td class="border-b border-[#eef0eb] px-[10px] py-[13px] text-[11px] text-[#4b5851]">{{ $reservation->status_reservasi === 'Batal' ? 'Dibatalkan' : ($reservation->tanggal_ci > today()->toDateString() ? 'Belum tiba' : ($reservation->tanggal_co <= today()->toDateString() ? 'Sudah check-out' : 'Sedang menginap')) }}</td>
                            <td class="border-b border-[#eef0eb] px-[10px] py-[13px] text-[11px] text-[#4b5851]"><a class="inline-flex min-h-[31px] items-center justify-center rounded-[7px] border border-[#dfe4df] px-[11px] text-[9px] font-bold" href="{{ route('admin.reservasi.show', $reservation) }}">Detail</a></td>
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
