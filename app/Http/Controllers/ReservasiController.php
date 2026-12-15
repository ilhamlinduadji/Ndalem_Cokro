<?php

namespace App\Http\Controllers;

use App\Models\BlokirJadwal;
use App\Models\Diskon;
use App\Models\Penyewa;
use App\Models\Reservasi;
use App\Models\Rumah;
use Carbon\Carbon;
use Carbon\CarbonPeriod;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class ReservasiController extends Controller
{
    public function index(Request $request)
    {
        $rumahList = Rumah::query()
            ->where('status_aktif', 1)
            ->orderBy('id_rumah')
            ->get();

        $rumahParam = $request->query('rumah') ?? $request->query('id_rumah');
        $selectedRumah = $rumahList->firstWhere('id_rumah', (int) $rumahParam)
            ?? $rumahList->first();

        $tahun = (int) $request->query('tahun', now()->year);
        $bulan = (int) $request->query('bulan', now()->month);
        $periode = Carbon::createFromDate($tahun, $bulan, 1);

        $kalender = $selectedRumah
            ? $this->buildKalenderBulanan((int) $selectedRumah->id_rumah, (int) $periode->year, (int) $periode->month)
            : [];

        $penyewa = Auth::guard('penyewa')->user();

        return view('public.reservasi.index', [
            'rumahList' => $rumahList,
            'selectedRumah' => $selectedRumah,
            'tahun' => (int) $periode->year,
            'bulan' => (int) $periode->month,
            'labelBulan' => $periode->translatedFormat('F Y'),
            'kalender' => $kalender,
            'penyewa' => $penyewa,
        ]);
    }

    public function kalenderData(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'id_rumah' => ['required', 'integer', 'exists:rumah,id_rumah'],
            'tahun' => ['nullable', 'integer', 'min:2020', 'max:2100'],
            'bulan' => ['nullable', 'integer', 'min:1', 'max:12'],
        ]);

        $rumah = Rumah::query()
            ->where('id_rumah', (int) $validated['id_rumah'])
            ->where('status_aktif', 1)
            ->firstOrFail();

        $periode = Carbon::createFromDate(
            (int) ($validated['tahun'] ?? now()->year),
            (int) ($validated['bulan'] ?? now()->month),
            1
        );

        $kalender = $this->buildKalenderBulanan((int) $rumah->id_rumah, (int) $periode->year, (int) $periode->month);

        return response()->json([
            'id_rumah' => (int) $rumah->id_rumah,
            'nama_rumah' => $rumah->nama_rumah,
            'harga_per_malam' => (float) $rumah->harga_per_malam,
            'kapasitas_tamu' => (int) $rumah->kapasitas_tamu,
            'tahun' => (int) $periode->year,
            'bulan' => (int) $periode->month,
            'label_bulan' => $periode->translatedFormat('F Y'),
            'tanggal' => $kalender,
        ]);
    }

    public function cekDiskon(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'kode_diskon' => ['required', 'string', 'max:50'],
            'id_rumah' => ['required', 'integer', 'exists:rumah,id_rumah'],
            'tanggal_ci' => ['required', 'date'],
            'tanggal_co' => ['required', 'date', 'after:tanggal_ci'],
        ]);

        $rumah = Rumah::query()
            ->where('id_rumah', (int) $validated['id_rumah'])
            ->where('status_aktif', 1)
            ->firstOrFail();

        $ci = Carbon::parse($validated['tanggal_ci'])->startOfDay();
        $co = Carbon::parse($validated['tanggal_co'])->startOfDay();
        $malam = max(1, $ci->diffInDays($co));
        $subtotal = (float) $rumah->harga_per_malam * $malam;

        $diskon = $this->cariDiskonValid($validated['kode_diskon'], now()->toDateString());
        if (!$diskon) {
            return response()->json([
                'valid' => false,
                'message' => 'Kode promo tidak valid, tidak aktif, atau sudah kedaluwarsa.',
                'nominal_diskon' => 0,
                'total_bayar' => $subtotal,
            ], 422);
        }

        $nominalDiskon = $this->hitungNominalDiskon($diskon, $subtotal);
        $totalBayar = max(0, $subtotal - $nominalDiskon);

        return response()->json([
            'valid' => true,
            'message' => 'Promo ' . $diskon->nama_diskon . ' berhasil diterapkan.',
            'kode_diskon' => $diskon->kode_diskon,
            'malam' => $malam,
            'subtotal' => $subtotal,
            'nominal_diskon' => $nominalDiskon,
            'total_bayar' => $totalBayar,
        ]);
    }

    public function store(Request $request)
    {
        $rumahDipilih = Rumah::find($request->input('id_rumah'));
        $maxTamu = $rumahDipilih ? max(1, (int) $rumahDipilih->kapasitas_tamu) : 50;

        $validated = $request->validate([
            'id_rumah' => ['required', 'integer', 'exists:rumah,id_rumah'],
            'nama' => ['required', 'string', 'max:50', 'regex:/^[a-zA-Z\s]+$/'],
            'no_hp' => ['required', 'string', 'regex:/^(08|62)[0-9]{8,11}$/'],
            'email' => ['required', 'email', 'max:100'],
            'tanggal_ci' => ['required', 'date', 'after_or_equal:today'],
            'tanggal_co' => ['required', 'date', 'after:tanggal_ci'],
            'jumlah_tamu' => ['required', 'integer', 'min:1', 'max:' . $maxTamu],
            'kode_diskon' => ['nullable', 'string', 'max:50'],
        ], [
            'nama.regex' => 'Nama lengkap hanya boleh berisi huruf dan spasi.',
            'no_hp.regex' => 'Nomor WhatsApp harus diawali 08 atau 62 dan terdiri dari 10–13 digit.',
        ]);

        $ciDate = Carbon::parse($validated['tanggal_ci'])->startOfDay();
        $coDate = Carbon::parse($validated['tanggal_co'])->startOfDay();
        $malam = max(1, $ciDate->diffInDays($coDate));
        $ciStr = $ciDate->toDateString();
        $coStr = $coDate->toDateString();

        $reservasi = DB::transaction(function () use ($validated, $ciStr, $coStr, $malam) {
            $rumah = Rumah::query()
                ->where('id_rumah', (int) $validated['id_rumah'])
                ->where('status_aktif', 1)
                ->lockForUpdate()
                ->firstOrFail();

            if ((int) $validated['jumlah_tamu'] > (int) $rumah->kapasitas_tamu) {
                throw \Illuminate\Validation\ValidationException::withMessages([
                    'jumlah_tamu' => 'Jumlah tamu melebihi kapasitas maksimal unit (' . $rumah->kapasitas_tamu . ' tamu).',
                ]);
            }

            if ($this->isRentangTerisi((int) $rumah->id_rumah, $ciStr, $coStr, true)) {
                throw \Illuminate\Validation\ValidationException::withMessages([
                    'tanggal_ci' => 'Rentang tanggal check-in dan check-out bentrok dengan jadwal terisi atau tertutup.',
                ]);
            }

            $penyewaAuth = Auth::guard('penyewa')->user();
            $emailBersih = strtolower(trim($validated['email']));
            $namaBersih = trim($validated['nama']);
            $hpBersih = trim($validated['no_hp']);

            if ($penyewaAuth) {
                $penyewaAuth->update([
                    'nama' => $namaBersih,
                    'email' => $emailBersih,
                    'no_hp' => $hpBersih,
                ]);
                $penyewa = $penyewaAuth;
            } else {
                $penyewa = Penyewa::where('email', $emailBersih)->first();
                if ($penyewa) {
                    $penyewa->update([
                        'nama' => $namaBersih,
                        'no_hp' => $hpBersih,
                    ]);
                } else {
                    $penyewa = Penyewa::create([
                        'nama' => $namaBersih,
                        'email' => $emailBersih,
                        'no_hp' => $hpBersih,
                        'google_id' => 'guest-' . Str::uuid()->toString(),
                    ]);
                }
            }

            $hargaPerMalam = (float) $rumah->harga_per_malam;
            $subtotal = $hargaPerMalam * $malam;
            $diskon = null;
            $nominalDiskon = 0.0;

            if (!empty($validated['kode_diskon'])) {
                $diskon = $this->cariDiskonValid($validated['kode_diskon'], now()->toDateString());
                if (!$diskon) {
                    throw \Illuminate\Validation\ValidationException::withMessages([
                        'kode_diskon' => 'Kode promo tidak valid, tidak aktif, atau sudah kedaluwarsa.',
                    ]);
                }
                $nominalDiskon = $this->hitungNominalDiskon($diskon, $subtotal);
            }

            $totalBayar = max(0.0, $subtotal - $nominalDiskon);
            $kodeBooking = $this->generateKodeBooking();

            return Reservasi::create([
                'id_penyewa' => (int) $penyewa->id_penyewa,
                'id_rumah' => (int) $rumah->id_rumah,
                'id_diskon' => $diskon ? (int) $diskon->id_diskon : null,
                'id_admin' => null,
                'kode_booking' => $kodeBooking,
                'tanggal_ci' => $ciStr,
                'tanggal_co' => $coStr,
                'jumlah_tamu' => (int) $validated['jumlah_tamu'],
                'harga_per_malam_snapshot' => $hargaPerMalam,
                'nominal_diskon_snapshot' => $nominalDiskon,
                'total_bayar' => $totalBayar,
                'status_reservasi' => 'Pending',
            ]);
        });

        if (\Illuminate\Support\Facades\Route::has('pembayaran.show')) {
            return redirect()->route('pembayaran.show', $reservasi->kode_booking);
        }

        return redirect()
            ->route('reservasi.index')
            ->with('success', 'Reservasi berhasil dibuat: ' . $reservasi->kode_booking);
    }

    private function buildKalenderBulanan(int $idRumah, int $tahun, int $bulan): array
    {
        $awalBulan = Carbon::createFromDate($tahun, $bulan, 1)->startOfDay();
        $akhirBulan = $awalBulan->copy()->endOfMonth()->startOfDay();

        $map = [];
        foreach (CarbonPeriod::create($awalBulan, $akhirBulan) as $tgl) {
            $map[$tgl->toDateString()] = [
                'tanggal' => $tgl->toDateString(),
                'hari' => $tgl->day,
                'tersedia' => true,
                'status' => 'tersedia',
            ];
        }

        $blokirList = BlokirJadwal::query()
            ->where('id_rumah', $idRumah)
            ->where('tanggal_mulai', '<=', $akhirBulan->toDateString())
            ->where('tanggal_selesai', '>=', $awalBulan->toDateString())
            ->get();

        foreach ($blokirList as $blokir) {
            $mulai = Carbon::parse($blokir->tanggal_mulai)->max($awalBulan);
            $selesai = Carbon::parse($blokir->tanggal_selesai)->min($akhirBulan);

            foreach (CarbonPeriod::create($mulai, $selesai) as $tgl) {
                $key = $tgl->toDateString();
                if (isset($map[$key])) {
                    $map[$key]['tersedia'] = false;
                    $map[$key]['status'] = 'terisi';
                }
            }
        }

        $reservasiLunas = Reservasi::query()
            ->where('id_rumah', $idRumah)
            ->where('status_reservasi', 'Lunas')
            ->where('tanggal_ci', '<=', $akhirBulan->toDateString())
            ->where('tanggal_co', '>', $awalBulan->toDateString())
            ->get();

        foreach ($reservasiLunas as $res) {
            $mulai = Carbon::parse($res->tanggal_ci)->max($awalBulan);
            $selesaiMalam = Carbon::parse($res->tanggal_co)->subDay()->min($akhirBulan);

            if ($mulai->lte($selesaiMalam)) {
                foreach (CarbonPeriod::create($mulai, $selesaiMalam) as $tgl) {
                    $key = $tgl->toDateString();
                    if (isset($map[$key])) {
                        $map[$key]['tersedia'] = false;
                        $map[$key]['status'] = 'terisi';
                    }
                }
            }
        }

        return array_values($map);
    }

    private function isRentangTerisi(int $idRumah, string $ci, string $co, bool $lock = false): bool
    {
        $reservasiQuery = Reservasi::query()
            ->where('id_rumah', $idRumah)
            ->where('status_reservasi', 'Lunas')
            ->where('tanggal_ci', '<', $co)
            ->where('tanggal_co', '>', $ci);

        $blokirQuery = BlokirJadwal::query()
            ->where('id_rumah', $idRumah)
            ->where('tanggal_mulai', '<', $co)
            ->where('tanggal_selesai', '>=', $ci);

        if ($lock) {
            $reservasiQuery->lockForUpdate();
            $blokirQuery->lockForUpdate();
        }

        return $reservasiQuery->exists() || $blokirQuery->exists();
    }

    private function cariDiskonValid(string $kode, string $today): ?Diskon
    {
        $kodeBersih = strtoupper(trim($kode));
        if ($kodeBersih === '') {
            return null;
        }

        return Diskon::query()
            ->whereRaw('UPPER(kode_diskon) = ?', [$kodeBersih])
            ->where('status_aktif', 1)
            ->whereDate('tanggal_mulai', '<=', $today)
            ->whereDate('tanggal_selesai', '>=', $today)
            ->first();
    }

    private function hitungNominalDiskon(Diskon $diskon, float $subtotal): float
    {
        $nilai = (float) $diskon->nilai_potongan;
        if (strtolower((string) $diskon->tipe_diskon) === 'persen') {
            $potongan = ($subtotal * $nilai) / 100;
            return round(min($subtotal, max(0, $potongan)), 2);
        }

        return round(min($subtotal, max(0, $nilai)), 2);
    }

    private function generateKodeBooking(): string
    {
        $prefix = 'NC-' . now()->format('Ymd') . '-';
        do {
            $random = str_pad((string) random_int(0, 999), 3, '0', STR_PAD_LEFT);
            $kode = $prefix . $random;
        } while (Reservasi::where('kode_booking', $kode)->exists());

        return $kode;
    }
}