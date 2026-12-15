<?php

namespace App\Http\Controllers;

use App\Models\Reservasi;
use Carbon\CarbonImmutable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class PemesananController extends Controller
{
    public function index(Request $request): View
    {
        $filters = $request->validate([
            'q' => ['nullable', 'string', 'max:100'],
            'status' => ['nullable', Rule::in(['Pending', 'Lunas', 'Batal'])],
            'month' => ['nullable', 'date_format:Y-m'],
        ]);
        $query = Reservasi::query()->with([
            'penyewa',
            'rumah',
            'pembayaran' => fn ($query) => $query->orderByDesc('id_pembayaran'),
        ]);

        if (! empty($filters['q'])) {
            $search = '%'.$filters['q'].'%';
            $query->where(function (Builder $query) use ($search): void {
                $query->where('kode_booking', 'like', $search)
                    ->orWhereHas('penyewa', function (Builder $query) use ($search): void {
                        $query->where('nama', 'like', $search)
                            ->orWhere('no_hp', 'like', $search)
                            ->orWhere('email', 'like', $search);
                    });
            });
        }

        if (! empty($filters['status'])) {
            $query->where('status_reservasi', $filters['status']);
        }

        if (! empty($filters['month'])) {
            $month = CarbonImmutable::createFromFormat('!Y-m', $filters['month']);
            $query->whereBetween('tanggal_ci', [$month->startOfMonth()->toDateString(), $month->endOfMonth()->toDateString()]);
        }

        return view('admin.pemesanan.index', [
            'reservations' => $query->latest('created_at')->paginate(10)->withQueryString(),
            'filters' => $filters,
        ]);
    }

    public function show(Reservasi $reservasi): View
    {
        $reservasi->load([
            'penyewa',
            'rumah',
            'pembayaran' => fn ($query) => $query->orderByDesc('id_pembayaran'),
        ]);

        $today = today()->toDateString();
        $arrivalStatus = match (true) {
            $reservasi->status_reservasi === 'Batal' => 'Dibatalkan',
            $reservasi->tanggal_ci > $today => 'Belum tiba',
            $reservasi->tanggal_co <= $today => 'Sudah check-out',
            default => 'Sedang menginap',
        };
        $hasUnsettledPayment = $reservasi->pembayaran->contains(
            fn ($payment): bool => \in_array($payment->status_bayar, ['pending', 'settlement'], true)
        );

        return view('admin.pemesanan.show', [
            'reservation' => $reservasi,
            'arrivalStatus' => $arrivalStatus,
            'canCancel' => $reservasi->status_reservasi === 'Pending' && ! $hasUnsettledPayment,
        ]);
    }

    public function cancel(Reservasi $reservasi): RedirectResponse
    {
        DB::transaction(function () use ($reservasi): void {
            $reservation = Reservasi::query()
                ->whereKey($reservasi->getKey())
                ->lockForUpdate()
                ->firstOrFail();

            if ($reservation->status_reservasi !== 'Pending') {
                throw ValidationException::withMessages([
                    'reservation' => 'Hanya reservasi yang masih pending yang dapat dibatalkan.',
                ]);
            }

            if ($reservation->pembayaran()->whereIn('status_bayar', ['pending', 'settlement'])->exists()) {
                throw ValidationException::withMessages([
                    'reservation' => 'Batalkan atau tunggu transaksi Midtrans selesai terlebih dahulu. Reservasi lunas memerlukan proses refund terpisah.',
                ]);
            }

            $reservation->update(['status_reservasi' => 'Batal']);
        });

        return redirect()
            ->route('admin.reservasi.show', $reservasi)
            ->with('success', 'Reservasi berhasil dibatalkan.');
    }
}
