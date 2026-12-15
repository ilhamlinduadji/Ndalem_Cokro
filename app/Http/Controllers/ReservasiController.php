<?php

namespace App\Http\Controllers;

<<<<<<< HEAD
use App\Models\Diskon;
use App\Models\Reservasi;
use App\Models\Rumah;
use Carbon\Carbon;
=======
use App\Models\BlokirJadwal;
use App\Models\Diskon;
use App\Models\Penyewa;
use App\Models\Reservasi;
use App\Models\Rumah;
use Carbon\Carbon;
use Carbon\CarbonPeriod;
use Illuminate\Http\JsonResponse;
>>>>>>> origin/main
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
<<<<<<< HEAD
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
=======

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
>>>>>>> origin/main
                'status_reservasi' => 'Pending',
            ]);
        });

        if (\Illuminate\Support\Facades\Route::has('pembayaran.show')) {
<<<<<<< HEAD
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
=======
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
>>>>>>> origin/main
    }
}