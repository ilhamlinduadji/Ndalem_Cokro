<?php

namespace App\Http\Controllers;

use App\Models\Diskon;
use App\Models\Reservasi;
use App\Models\Rumah;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class ReservasiController extends Controller
{
    public function __construct(private readonly KalenderController $kalenderController)
    {
    }

    /**
     * Menampilkan form reservasi unit rumah (penyewa per rumah, bukan per kamar).
     */
    public function create(Request $request)
    {
        $rumahList = Rumah::query()
            ->where('status_aktif', true)
            ->orderBy('id_rumah')
            ->get();

        $selectedRumahId = (int) ($request->query('id_rumah') ?? old('id_rumah') ?? ($rumahList->first()->id_rumah ?? 0));
        $selectedRumah = $rumahList->firstWhere('id_rumah', $selectedRumahId) ?? $rumahList->first();

        return view('public.reservasi.form', [
            'rumahList' => $rumahList,
            'selectedRumah' => $selectedRumah,
            'tanggalCi' => $request->query('tanggal_ci', old('tanggal_ci')),
            'tanggalCo' => $request->query('tanggal_co', old('tanggal_co')),
            'penyewa' => $this->getAuthenticatedPenyewa(),
        ]);
    }

    /**
     * Memproses pembuatan reservasi baru.
     * Wajib login Google sebelum transaksi reservasi disimpan.
     */
    public function store(Request $request)
    {
        $penyewa = $this->getAuthenticatedPenyewa();
        if (!$penyewa) {
            $request->flash();
            session(['url.intended' => route('reservasi.create', [
                'id_rumah' => $request->input('id_rumah'),
                'tanggal_ci' => $request->input('tanggal_ci'),
                'tanggal_co' => $request->input('tanggal_co'),
            ])]);

            if (\Illuminate\Support\Facades\Route::has('auth.google')) {
                return redirect()->route('auth.google')
                    ->with('info', 'Silakan login menggunakan akun Google terlebih dahulu untuk melanjutkan pemesanan.');
            }

            return back()
                ->withInput()
                ->withErrors([
                    'auth' => 'Calon penyewa wajib login menggunakan akun Google sebelum melakukan reservasi.',
                ]);
        }

        $validated = $request->validate([
            'id_rumah' => ['required', 'integer', 'exists:rumah,id_rumah'],
            'tanggal_ci' => ['required', 'date', 'after_or_equal:today'],
            'tanggal_co' => ['required', 'date', 'after:tanggal_ci'],
            'jumlah_tamu' => ['required', 'integer', 'min:1'],
            'kode_diskon' => ['nullable', 'string', 'max:50'],
        ]);

        $tanggalCi = Carbon::parse($validated['tanggal_ci'])->startOfDay();
        $tanggalCo = Carbon::parse($validated['tanggal_co'])->startOfDay();
        $jumlahMalam = $tanggalCi->diffInDays($tanggalCo);

        if ($jumlahMalam < 1) {
            throw ValidationException::withMessages([
                'tanggal_co' => 'Tanggal check-out harus minimal 1 malam setelah tanggal check-in.',
            ]);
        }

        $reservasi = DB::transaction(function () use ($validated, $tanggalCi, $tanggalCo, $jumlahMalam, $penyewa) {
            $rumah = Rumah::query()
                ->where('id_rumah', (int) $validated['id_rumah'])
                ->where('status_aktif', true)
                ->lockForUpdate()
                ->first();

            if (!$rumah) {
                throw ValidationException::withMessages([
                    'id_rumah' => 'Unit rumah tidak ditemukan atau sedang tidak aktif.',
                ]);
            }

            if ((int) $validated['jumlah_tamu'] > (int) $rumah->kapasitas_tamu) {
                throw ValidationException::withMessages([
                    'jumlah_tamu' => "Jumlah tamu melebihi kapasitas maksimal {$rumah->nama_rumah} ({$rumah->kapasitas_tamu} tamu).",
                ]);
            }

            $cekBentrok = $this->kalenderController->cekBentrok(
                (int) $rumah->id_rumah,
                $tanggalCi->toDateString(),
                $tanggalCo->toDateString()
            );

            if (!$cekBentrok['tersedia']) {
                throw ValidationException::withMessages([
                    'tanggal_ci' => 'Tanggal yang dipilih sudah terisi atau diblokir. Silakan pilih rentang tanggal lain.',
                ]);
            }

            $hargaPerMalam = (float) $rumah->harga_per_malam;
            $subtotal = round($hargaPerMalam * $jumlahMalam, 2);

            $idDiskon = null;
            $nominalDiskon = 0.0;

            if (!empty($validated['kode_diskon'])) {
                $kode = strtoupper(trim($validated['kode_diskon']));
                $today = now()->toDateString();

                $diskon = Diskon::query()
                    ->whereRaw('UPPER(kode_diskon) = ?', [$kode])
                    ->where('status_aktif', true)
                    ->whereDate('tanggal_mulai', '<=', $today)
                    ->whereDate('tanggal_selesai', '>=', $today)
                    ->first();

                if (!$diskon) {
                    throw ValidationException::withMessages([
                        'kode_diskon' => 'Kode diskon tidak valid, tidak aktif, atau sudah melewati masa berlaku.',
                    ]);
                }

                $idDiskon = (int) $diskon->id_diskon;
                if ($diskon->tipe_diskon === 'Persen') {
                    $nominalDiskon = round($subtotal * ((float) $diskon->nilai_potongan / 100), 2);
                } else {
                    $nominalDiskon = round((float) $diskon->nilai_potongan, 2);
                }

                $nominalDiskon = min($nominalDiskon, $subtotal);
            }

            $totalBayar = max(0.0, round($subtotal - $nominalDiskon, 2));

            $kodeBooking = 'NC-' . now()->format('Ymd') . '-' . strtoupper(Str::random(5));

            return Reservasi::create([
                'id_penyewa' => (int) $penyewa->getKey(),
                'id_rumah' => (int) $rumah->id_rumah,
                'id_diskon' => $idDiskon,
                'id_admin' => null,
                'kode_booking' => $kodeBooking,
                'tanggal_ci' => $tanggalCi->toDateString(),
                'tanggal_co' => $tanggalCo->toDateString(),
                'jumlah_tamu' => (int) $validated['jumlah_tamu'],
                'total_bayar' => $totalBayar,
                'harga_per_malam_snapshot' => $hargaPerMalam,
                'nominal_diskon_snapshot' => $nominalDiskon,
                'status_reservasi' => 'Pending',
            ]);
        });

        if (\Illuminate\Support\Facades\Route::has('pembayaran.show')) {
            return redirect()->route('pembayaran.show', ['kode_booking' => $reservasi->kode_booking])
                ->with('success', "Reservasi {$reservasi->kode_booking} berhasil dibuat. Silakan lanjutkan pembayaran.");
        }

        return redirect()->route('reservasi.show', ['kode_booking' => $reservasi->kode_booking])
            ->with('success', "Reservasi {$reservasi->kode_booking} berhasil dibuat dengan status Pending.");
    }

    /**
     * Menampilkan ringkasan/detail reservasi berdasarkan kode booking.
     */
    public function show(string $kodeBooking)
    {
        $reservasi = Reservasi::query()
            ->with(['rumah', 'penyewa', 'diskon', 'pembayaran'])
            ->where('kode_booking', $kodeBooking)
            ->firstOrFail();

        return view('public.reservasi.show', [
            'reservasi' => $reservasi,
        ]);
    }

    /**
     * Mengambil penyewa yang sedang login via Google OAuth (guard 'penyewa' atau default).
     */
    private function getAuthenticatedPenyewa()
    {
        if (Auth::guard('penyewa')->check()) {
            return Auth::guard('penyewa')->user();
        }

        $user = Auth::user();
        if ($user && $user instanceof \App\Models\Penyewa) {
            return $user;
        }

        return null;
    }
}