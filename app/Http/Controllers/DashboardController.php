<?php

namespace App\Http\Controllers;

use App\Models\BlokirJadwal;
use App\Models\Pembayaran;
use App\Models\Reservasi;
use App\Models\Rumah;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $today = today();
        $monthStart = now()->startOfMonth();
        $monthEnd = now()->endOfMonth();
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

        $latestReservations = Reservasi::query()
            ->with([
                'penyewa',
                'rumah',
                'pembayaran' => fn ($query) => $query->orderByDesc('id_pembayaran'),
            ])
            ->latest('created_at')
            ->limit(8)
            ->get();

        return view('admin.dashboard.index', [
            'admin' => Auth::guard('admin')->user(),
            'reservationsThisMonth' => Reservasi::query()
                ->whereBetween('created_at', [$monthStart, $monthEnd])
                ->count(),
            'revenueThisMonth' => Pembayaran::query()
                ->where('status_bayar', 'settlement')
                ->whereBetween('waktu_transaksi', [$monthStart, $monthEnd])
                ->sum('jumlah_bayar'),
            'fullHouseCount' => $occupiedHouseIds->intersect($activeHouses->modelKeys())->count(),
            'activeHouseCount' => $activeHouses->count(),
            'pendingPaymentCount' => Pembayaran::query()->where('status_bayar', 'pending')->count(),
            'latestReservations' => $latestReservations,
        ]);
    }
}
