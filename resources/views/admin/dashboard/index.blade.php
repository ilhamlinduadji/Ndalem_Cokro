@extends('layouts.admin')

@section('title', 'Dashboard — Ndalem Cokro')
@section('header_title', 'Dashboard')

@section('content')

{{-- ── Filter Periode ───────────────────────────────────────────────────── --}}
<form method="GET" action="{{ route('admin.dashboard') }}" class="flex flex-wrap items-end gap-3">
    <div class="flex flex-col gap-1">
        <label for="filter-bulan" class="text-[10px] font-semibold uppercase tracking-wider text-[#6B7268]">Bulan</label>
        <select id="filter-bulan" name="month"
            class="h-9 rounded-lg border border-[#E0DAC8] bg-white px-3 text-sm text-[#24342B] focus:border-[#B59A5B] focus:outline-none focus:ring-2 focus:ring-[#B59A5B]/20">
            @foreach (range(1, 12) as $m)
                <option value="{{ $m }}" @selected($m === $selectedMonth)>
                    {{ \Carbon\Carbon::create(null, $m)->locale('id')->translatedFormat('F') }}
                </option>
            @endforeach
        </select>
    </div>

    <div class="flex flex-col gap-1">
        <label for="filter-tahun" class="text-[10px] font-semibold uppercase tracking-wider text-[#6B7268]">Tahun</label>
        <select id="filter-tahun" name="year"
            class="h-9 rounded-lg border border-[#E0DAC8] bg-white px-3 text-sm text-[#24342B] focus:border-[#B59A5B] focus:outline-none focus:ring-2 focus:ring-[#B59A5B]/20">
            @foreach ($availableYears as $y)
                <option value="{{ $y }}" @selected($y === $selectedYear)>{{ $y }}</option>
            @endforeach
        </select>
    </div>

    <button type="submit"
        class="h-9 rounded-lg bg-[#26382E] px-5 text-sm font-semibold text-white transition hover:bg-[#1D2C24]">
        Terapkan
    </button>

    @if ($selectedYear !== now()->year || $selectedMonth !== now()->month)
        <a href="{{ route('admin.dashboard') }}"
            class="flex h-9 items-center rounded-lg border border-[#E0DAC8] px-4 text-sm font-medium text-[#6B7268] transition hover:border-[#B59A5B] hover:text-[#B59A5B]">
            Reset ke bulan ini
        </a>
    @endif
</form>

{{-- ── KPI Cards ────────────────────────────────────────────────────────── --}}
<div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">

    <article class="rounded-2xl border border-[#ECE7DA] bg-white p-5 space-y-2">
        <div class="flex items-start justify-between gap-2">
            <p class="text-xs font-semibold uppercase tracking-wider text-[#6B7268]">Reservasi Bulan Ini</p>
            <span class="rounded-md bg-[#F6F3EA] px-2 py-0.5 text-[10px] font-semibold text-[#B59A5B]">
                {{ \Carbon\Carbon::create($selectedYear, $selectedMonth)->locale('id')->translatedFormat('M Y') }}
            </span>
        </div>
        @if ($isPeriodEmpty)
            <p class="text-sm font-medium text-[#6B7268]">Data belum tersedia</p>
        @else
            <p class="text-2xl font-extrabold tracking-tight text-[#24342B]">{{ number_format($reservationsThisMonth) }}</p>
        @endif
        <p class="text-xs text-[#6B7268]">Total reservasi yang masuk</p>
    </article>

    <article class="rounded-2xl border border-[#ECE7DA] bg-white p-5 space-y-2">
        <div class="flex items-start justify-between gap-2">
            <p class="text-xs font-semibold uppercase tracking-wider text-[#6B7268]">Pendapatan Lunas</p>
            <span class="rounded-md bg-[#F6F3EA] px-2 py-0.5 text-[10px] font-semibold text-[#B59A5B]">Settlement</span>
        </div>
        @if ($isPeriodEmpty)
            <p class="text-sm font-medium text-[#6B7268]">Data belum tersedia</p>
        @else
            <p class="text-2xl font-extrabold tracking-tight text-[#24342B]">Rp {{ number_format((float) $revenueThisMonth, 0, ',', '.') }}</p>
        @endif
        <p class="text-xs text-[#6B7268]">Hanya pembayaran settlement</p>
    </article>

    <article class="rounded-2xl border border-[#ECE7DA] bg-white p-5 space-y-2">
        <div class="flex items-start justify-between gap-2">
            <p class="text-xs font-semibold uppercase tracking-wider text-[#6B7268]">Reservasi Pending</p>
            <span class="rounded-md bg-amber-50 px-2 py-0.5 text-[10px] font-semibold text-amber-700">Menunggu</span>
        </div>
        <p class="text-2xl font-extrabold tracking-tight text-[#24342B]">{{ number_format($pendingCount) }}</p>
        <p class="text-xs text-[#6B7268]">Belum selesai pembayaran</p>
    </article>

    <article class="rounded-2xl border border-[#ECE7DA] bg-white p-5 space-y-2">
        <div class="flex items-start justify-between gap-2">
            <p class="text-xs font-semibold uppercase tracking-wider text-[#6B7268]"> Total Unit</p>
            <span class="rounded-md bg-emerald-50 px-2 py-0.5 text-[10px] font-semibold text-emerald-700">Hari ini</span>
        </div>
        <p class="text-2xl font-extrabold tracking-tight text-[#24342B]">{{ $activeHouseCount }} unit</p>
        <p class="text-xs text-[#6B7268]">{{ $fullHouseCount }} terisi · {{ $activeHouseCount - $fullHouseCount }} tersedia</p>
    </article>

</div>

{{-- ── Grafik Statistik ─────────────────────────────────────────────────── --}}
<section class="rounded-2xl border border-[#ECE7DA] bg-white p-6">
    <div class="mb-5 flex flex-wrap items-center justify-between gap-3">
        <div>
            <p class="text-[10px] font-semibold uppercase tracking-wider text-[#6B7268]">Statistik Tahunan</p>
            <h2 class="text-base font-bold text-[#24342B]">Reservasi & Pendapatan {{ $selectedYear }}</h2>
        </div>
        <div class="flex items-center gap-4 text-xs text-[#6B7268]">
            <span class="flex items-center gap-1.5">
                <span class="inline-block h-2.5 w-2.5 rounded-full bg-[#26382E]"></span> Reservasi
            </span>
            <span class="flex items-center gap-1.5">
                <span class="inline-block h-2.5 w-2.5 rounded-full bg-[#B59A5B]"></span> Pendapatan
            </span>
        </div>
    </div>

    @php $totalGrafik = array_sum($chartReservasi) + array_sum($chartPendapatan); @endphp

    @if ($totalGrafik == 0)
        <div class="flex flex-col items-center justify-center gap-3 py-16 text-center text-[#6B7268]">
            <svg class="h-10 w-10 text-[#E0DAC8]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                    d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
            </svg>
            <p class="text-sm font-semibold">Data belum tersedia</p>
            <p class="text-xs">Belum ada transaksi yang tercatat untuk tahun {{ $selectedYear }}.</p>
        </div>
    @else
        <div class="relative h-72">
            <canvas id="chartDashboard"></canvas>
        </div>
    @endif
</section>

{{-- ── Tabel Reservasi Terbaru ─────────────────────────────────────────── --}}
<section class="rounded-2xl border border-[#ECE7DA] bg-white p-6">
    <div class="mb-5 flex flex-wrap items-center justify-between gap-3">
        <div>
            <p class="text-[10px] font-semibold uppercase tracking-wider text-[#6B7268]">Pemantauan</p>
            <h2 class="text-base font-bold text-[#24342B]">Reservasi Terbaru</h2>
        </div>
        <a href="{{ route('admin.reservasi.index') }}"
            class="text-sm font-semibold text-[#26382E] transition hover:text-[#B59A5B]">
            Lihat semua →
        </a>
    </div>

    @if ($latestReservations->isEmpty())
        <div class="flex flex-col items-center justify-center gap-2 py-12 text-center text-[#6B7268]">
            <p class="text-sm font-semibold">Data belum tersedia</p>
            <p class="text-xs">Belum ada reservasi yang masuk.</p>
        </div>
    @else
        <div class="overflow-x-auto">
            <table class="w-full border-collapse text-left text-sm">
                <thead>
                    <tr>
                        @foreach (['Kode Booking', 'Nama Tamu', 'Rumah', 'Check-in', 'Check-out', 'Status', 'Total'] as $col)
                            <th class="border-b border-[#ECE7DA] px-3 py-3 text-xs font-semibold uppercase tracking-wider text-[#6B7268]">
                                {{ $col }}
                            </th>
                        @endforeach
                    </tr>
                </thead>
                <tbody>
                    @foreach ($latestReservations as $r)
                        <tr class="transition hover:bg-[#F6F3EA]/60">
                            <td class="border-b border-[#ECE7DA] px-3 py-3">
                                <a href="{{ route('admin.reservasi.show', $r->id_reservasi) }}"
                                    class="font-semibold text-[#26382E] hover:text-[#B59A5B]">
                                    {{ $r->kode_booking }}
                                </a>
                            </td>
                            <td class="border-b border-[#ECE7DA] px-3 py-3 text-[#24342B]">{{ $r->penyewa->nama }}</td>
                            <td class="border-b border-[#ECE7DA] px-3 py-3 text-[#24342B]">{{ $r->rumah->nama_rumah }}</td>
                            <td class="border-b border-[#ECE7DA] px-3 py-3 text-[#24342B]">
                                {{ \Carbon\Carbon::parse($r->tanggal_ci)->locale('id')->translatedFormat('d M Y') }}
                            </td>
                            <td class="border-b border-[#ECE7DA] px-3 py-3 text-[#24342B]">
                                {{ \Carbon\Carbon::parse($r->tanggal_co)->locale('id')->translatedFormat('d M Y') }}
                            </td>
                            <td class="border-b border-[#ECE7DA] px-3 py-3">
                                <span @class([
                                    'inline-flex items-center rounded-full px-2.5 py-1 text-xs font-semibold',
                                    'bg-emerald-50 text-emerald-700' => $r->status_reservasi === 'Lunas',
                                    'bg-amber-50 text-amber-700'     => $r->status_reservasi === 'Pending',
                                    'bg-gray-100 text-gray-500'      => $r->status_reservasi === 'Batal',
                                ])>{{ $r->status_reservasi }}</span>
                            </td>
                            <td class="border-b border-[#ECE7DA] px-3 py-3 font-semibold text-[#24342B]">
                                Rp {{ number_format((float) $r->total_bayar, 0, ',', '.') }}
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</section>

@endsection

@push('scripts')
@if (isset($chartReservasi) && (array_sum($chartReservasi) + array_sum($chartPendapatan)) > 0)
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.3/dist/chart.umd.min.js"></script>
<script>
(function () {
    const ctx = document.getElementById('chartDashboard');
    if (!ctx) return;

    new Chart(ctx, {
        type: 'bar',
        data: {
            labels: @json($chartLabels),
            datasets: [
                {
                    label: 'Reservasi',
                    data: @json($chartReservasi),
                    backgroundColor: 'rgba(38,56,46,0.80)',
                    borderRadius: 5,
                    yAxisID: 'yRes',
                    order: 2,
                },
                {
                    label: 'Pendapatan (Rp)',
                    type: 'line',
                    data: @json($chartPendapatan),
                    borderColor: '#B59A5B',
                    backgroundColor: 'rgba(181,154,91,0.08)',
                    borderWidth: 2,
                    pointBackgroundColor: '#B59A5B',
                    pointRadius: 4,
                    tension: 0.35,
                    fill: true,
                    yAxisID: 'yRev',
                    order: 1,
                },
            ],
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            interaction: { mode: 'index', intersect: false },
            plugins: {
                legend: { display: false },
                tooltip: {
                    callbacks: {
                        label: (c) => c.datasetIndex === 1
                            ? ' Rp ' + c.parsed.y.toLocaleString('id-ID')
                            : ' ' + c.parsed.y + ' reservasi',
                    },
                },
            },
            scales: {
                x: {
                    grid: { display: false },
                    ticks: { font: { size: 11 }, color: '#6B7268' },
                },
                yRes: {
                    position: 'left',
                    beginAtZero: true,
                    ticks: { precision: 0, font: { size: 11 }, color: '#6B7268' },
                    grid: { color: 'rgba(224,218,200,0.5)' },
                },
                yRev: {
                    position: 'right',
                    beginAtZero: true,
                    grid: { display: false },
                    ticks: {
                        font: { size: 11 },
                        color: '#B59A5B',
                        callback: (v) => 'Rp ' + (v / 1_000_000).toFixed(0) + 'jt',
                    },
                },
            },
        },
    });
})();
</script>
@endif
@endpush
