<?php

namespace App\Http\Controllers;

use App\Models\BlokirJadwal;
use App\Models\Pembayaran;
use App\Models\Reservasi;
use App\Models\Rumah;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(Request $request): View
    {
        // ── Filter periode ────────────────────────────────────────────────────
        $currentYear  = now()->year;
        $currentMonth = now()->month;

        $year  = (int) $request->input('year', $currentYear);
        $month = (int) $request->input('month', $currentMonth);

        $year  = max($currentYear - 2, min($currentYear, $year));
        $month = max(1, min(12, $month));

        $periodStart = Carbon::create($year, $month, 1)->startOfMonth();
        $periodEnd   = Carbon::create($year, $month, 1)->endOfMonth();

        // ── KPI periode terpilih ──────────────────────────────────────────────
        $reservationsThisMonth = Reservasi::query()
            ->whereBetween('created_at', [$periodStart, $periodEnd])
            ->count();

        $revenueThisMonth = Pembayaran::query()
            ->where('status_bayar', 'settlement')
            ->whereBetween('waktu_transaksi', [$periodStart, $periodEnd])
            ->sum('jumlah_bayar');

        $pendingCount = Reservasi::query()
            ->where('status_reservasi', 'Pending')
            ->count();

        // ── Unit aktif & terisi hari ini ──────────────────────────────────────
        $today        = today();
        $activeHouses = Rumah::query()
            ->where('status_aktif', true)
            ->orderBy('nama_rumah')
            ->get();

        $occupiedHouseIds = Reservasi::query()
            ->holdingAvailability()
            ->whereDate('tanggal_ci', '<=', $today)
            ->whereDate('tanggal_co', '>', $today)
            ->pluck('id_rumah')
            ->merge(
                BlokirJadwal::query()
                    ->whereDate('tanggal_mulai', '<=', $today)
                    ->whereDate('tanggal_selesai', '>=', $today)
                    ->pluck('id_rumah')
            )
            ->unique();

        // ── 8 Reservasi terbaru ───────────────────────────────────────────────
        $latestReservations = Reservasi::query()
            ->with([
                'penyewa',
                'rumah',
                'pembayaran' => fn ($q) => $q->orderByDesc('id_pembayaran'),
            ])
            ->latest('created_at')
            ->limit(8)
            ->get();

        // ── Data grafik 12 bulan dalam tahun terpilih ─────────────────────────
        $chartLabels     = [];
        $chartReservasi  = [];
        $chartPendapatan = [];

        for ($m = 1; $m <= 12; $m++) {
            $start = Carbon::create($year, $m, 1)->startOfMonth();
            $end   = Carbon::create($year, $m, 1)->endOfMonth();

            $chartLabels[]     = $start->locale('id')->translatedFormat('M');
            $chartReservasi[]  = Reservasi::query()
                ->whereBetween('created_at', [$start, $end])
                ->count();
            $chartPendapatan[] = (float) Pembayaran::query()
                ->where('status_bayar', 'settlement')
                ->whereBetween('waktu_transaksi', [$start, $end])
                ->sum('jumlah_bayar');
        }

        $availableYears = range($currentYear, $currentYear - 2);

        return view('admin.dashboard.index', [
            'admin'                 => Auth::guard('admin')->user(),
            'selectedYear'          => $year,
            'selectedMonth'         => $month,
            'availableYears'        => $availableYears,
            'reservationsThisMonth' => $reservationsThisMonth,
            'revenueThisMonth'      => $revenueThisMonth,
            'pendingCount'          => $pendingCount,
            'activeHouseCount'      => $activeHouses->count(),
            'fullHouseCount'        => $occupiedHouseIds->intersect($activeHouses->modelKeys())->count(),
            'latestReservations'    => $latestReservations,
            'chartLabels'           => $chartLabels,
            'chartReservasi'        => $chartReservasi,
            'chartPendapatan'       => $chartPendapatan,
            'isPeriodEmpty'         => $reservationsThisMonth === 0 && (float) $revenueThisMonth === 0.0,
        ]);
    }
}
