<?php

namespace App\Http\Controllers;

use App\Models\Pembayaran;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class PembayaranController extends Controller
{
    public function index(Request $request): View
    {
        $filters = $request->validate([
            'q' => ['nullable', 'string', 'max:100'],
            'status' => ['nullable', Rule::in(['pending', 'settlement', 'expire', 'cancel'])],
        ]);
        $query = Pembayaran::query()->with([
            'reservasi.penyewa',
            'reservasi.rumah',
            'logMidtrans' => fn ($query) => $query->orderByDesc('waktu_diterima'),
        ]);

        if (! empty($filters['q'])) {
            $search = '%'.$filters['q'].'%';
            $query->where(function (Builder $query) use ($search): void {
                $query->where('order_id_midtrans', 'like', $search)
                    ->orWhereHas('reservasi', function (Builder $query) use ($search): void {
                        $query->where('kode_booking', 'like', $search)
                            ->orWhereHas('penyewa', function (Builder $query) use ($search): void {
                                $query->where('nama', 'like', $search)
                                    ->orWhere('no_hp', 'like', $search);
                            });
                    });
            });
        }

        if (! empty($filters['status'])) {
            $query->where('status_bayar', $filters['status']);
        }

        return view('admin.pembayaran.index', [
            'payments' => $query->latest('id_pembayaran')->paginate(10)->withQueryString(),
            'filters' => $filters,
            'pendingCount' => Pembayaran::query()->where('status_bayar', 'pending')->count(),
            'settlementCount' => Pembayaran::query()->where('status_bayar', 'settlement')->count(),
            'settlementTotal' => Pembayaran::query()->where('status_bayar', 'settlement')->sum('jumlah_bayar'),
        ]);
    }

    public function show(Pembayaran $pembayaran): View
    {
        $pembayaran->load([
            'reservasi.penyewa',
            'reservasi.rumah',
            'logMidtrans' => fn ($query) => $query->orderBy('waktu_diterima'),
        ]);

        return view('admin.pembayaran.show', ['payment' => $pembayaran]);
    }
}
