<?php

namespace App\Http\Controllers;

use App\Models\BlokirJadwal;
use App\Models\Reservasi;
use App\Models\Rumah;
use Carbon\Carbon;
use Carbon\CarbonPeriod;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class KalenderController extends Controller
{
    /**
     * Cek bentrok rentang [tanggalCi, tanggalCo) pada id_rumah
     * dengan reservasi aktif ('Lunas' atau 'Pending' belum kedaluwarsa) dan blokir_jadwal.
     */
    public function cekBentrok(int $idRumah, string $tanggalCi, string $tanggalCo): array
    {
        $ci = Carbon::parse($tanggalCi)->toDateString();
        $co = Carbon::parse($tanggalCo)->toDateString();

        $bentrokReservasi = Reservasi::query()
            ->where('id_rumah', $idRumah)
            ->where('tanggal_ci', '<', $co)
            ->where('tanggal_co', '>', $ci)
            ->where(function ($q) {
                $q->where('status_reservasi', 'Lunas')
                    ->orWhere(function ($sub) {
                        $sub->where('status_reservasi', 'Pending')
                            ->where(function ($payQ) {
                                $payQ->whereHas('pembayaran', function ($p) {
                                    $p->whereIn('status_bayar', ['pending', 'settlement'])
                                        ->where(function ($exp) {
                                            $exp->whereNull('expired_at')
                                                ->orWhere('expired_at', '>', now());
                                        });
                                })->orWhere(function ($noPay) {
                                    $noPay->whereDoesntHave('pembayaran')
                                        ->where('created_at', '>=', now()->subHours(24));
                                });
                            });
                    });
            })
            ->get(['id_reservasi', 'kode_booking', 'tanggal_ci', 'tanggal_co', 'status_reservasi']);

        $bentrokBlokir = BlokirJadwal::query()
            ->where('id_rumah', $idRumah)
            ->where('tanggal_mulai', '<', $co)
            ->where('tanggal_selesai', '>', $ci)
            ->get(['id_blokir', 'tanggal_mulai', 'tanggal_selesai', 'alasan_blokir']);

        return [
            'tersedia' => $bentrokReservasi->isEmpty() && $bentrokBlokir->isEmpty(),
            'reservasi' => $bentrokReservasi,
            'blokir' => $bentrokBlokir,
        ];
    }

    /**
     * Peta status harian ('tersedia' | 'terisi' | 'diblokir') satu bulan pada id_rumah.
     */
    public function getKalenderBulanan(int $idRumah, int $tahun, int $bulan): array
    {
        $awalBulan = Carbon::createFromDate($tahun, $bulan, 1)->startOfDay();
        $akhirBulan = $awalBulan->copy()->endOfMonth()->startOfDay();

        $tanggalMap = [];
        foreach (CarbonPeriod::create($awalBulan, $akhirBulan) as $tgl) {
            $tanggalMap[$tgl->toDateString()] = [
                'tanggal' => $tgl->toDateString(),
                'status' => 'tersedia',
                'keterangan' => null,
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
                if (isset($tanggalMap[$key])) {
                    $tanggalMap[$key]['status'] = 'diblokir';
                    $tanggalMap[$key]['keterangan'] = $blokir->alasan_blokir;
                }
            }
        }

        $reservasiAktif = Reservasi::query()
            ->where('id_rumah', $idRumah)
            ->where('tanggal_ci', '<=', $akhirBulan->toDateString())
            ->where('tanggal_co', '>=', $awalBulan->toDateString())
            ->where(function ($q) {
                $q->where('status_reservasi', 'Lunas')
                    ->orWhere(function ($sub) {
                        $sub->where('status_reservasi', 'Pending')
                            ->where(function ($payQ) {
                                $payQ->whereHas('pembayaran', function ($p) {
                                    $p->whereIn('status_bayar', ['pending', 'settlement'])
                                        ->where(function ($exp) {
                                            $exp->whereNull('expired_at')
                                                ->orWhere('expired_at', '>', now());
                                        });
                                })->orWhere(function ($noPay) {
                                    $noPay->whereDoesntHave('pembayaran')
                                        ->where('created_at', '>=', now()->subHours(24));
                                });
                            });
                    });
            })
            ->get();

        foreach ($reservasiAktif as $res) {
            $mulai = Carbon::parse($res->tanggal_ci)->max($awalBulan);
            $selesaiMalam = Carbon::parse($res->tanggal_co)->subDay()->min($akhirBulan);

            if ($mulai->lte($selesaiMalam)) {
                foreach (CarbonPeriod::create($mulai, $selesaiMalam) as $tgl) {
                    $key = $tgl->toDateString();
                    if (isset($tanggalMap[$key])) {
                        $tanggalMap[$key]['status'] = 'terisi';
                        $tanggalMap[$key]['keterangan'] = 'Reservasi ' . $res->kode_booking;
                    }
                }
            }
        }

        return array_values($tanggalMap);
    }

    /**
     * Halaman kalender ketersediaan publik (bebas diakses tanpa login).
     */
    public function indexPublik(Request $request)
    {
        $rumahList = Rumah::query()
            ->where('status_aktif', true)
            ->orderBy('id_rumah')
            ->get();

        $selectedRumah = $rumahList->firstWhere('id_rumah', (int) $request->query('id_rumah'))
            ?? $rumahList->first();

        $tahun = (int) $request->query('tahun', now()->year);
        $bulan = (int) $request->query('bulan', now()->month);
        $periode = Carbon::createFromDate($tahun, $bulan, 1);

        $kalender = $selectedRumah
            ? $this->getKalenderBulanan(
                (int) $selectedRumah->id_rumah,
                (int) $periode->year,
                (int) $periode->month
            )
            : [];

        return view('public.reservasi.kalender', [
            'rumahList' => $rumahList,
            'selectedRumah' => $selectedRumah,
            'tahun' => (int) $periode->year,
            'bulan' => (int) $periode->month,
            'labelBulan' => $periode->translatedFormat('F Y'),
            'kalender' => $kalender,
        ]);
    }

    /**
     * Endpoint JSON real-time untuk kalender bulanan & cek rentang check-in/check-out.
     */
    public function dataKalenderJson(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'id_rumah' => ['required', 'integer', 'exists:rumah,id_rumah'],
            'tahun' => ['nullable', 'integer', 'min:2020', 'max:2100'],
            'bulan' => ['nullable', 'integer', 'min:1', 'max:12'],
            'tanggal_ci' => ['nullable', 'date'],
            'tanggal_co' => ['nullable', 'date', 'after:tanggal_ci'],
        ]);

        $periode = Carbon::createFromDate(
            $validated['tahun'] ?? now()->year,
            $validated['bulan'] ?? now()->month,
            1
        );

        $tanggalList = $this->getKalenderBulanan(
            (int) $validated['id_rumah'],
            (int) $periode->year,
            (int) $periode->month
        );

        $cekRentang = null;
        if (!empty($validated['tanggal_ci']) && !empty($validated['tanggal_co'])) {
            $cekRentang = $this->cekBentrok(
                (int) $validated['id_rumah'],
                $validated['tanggal_ci'],
                $validated['tanggal_co']
            );
        }

        return response()->json([
            'id_rumah' => (int) $validated['id_rumah'],
            'tahun' => (int) $periode->year,
            'bulan' => (int) $periode->month,
            'label_bulan' => $periode->translatedFormat('F Y'),
            'tanggal' => $tanggalList,
            'cek_rentang' => $cekRentang,
        ]);
    }

    /**
     * Halaman Kelola Kalender Admin (mode rentang tanggal & bulan penuh).
     */
    public function indexAdmin(Request $request)
    {
        $rumahList = Rumah::query()->orderBy('id_rumah')->get();
        $selectedRumahId = $request->query('id_rumah');

        $tahun = (int) $request->query('tahun', now()->year);
        $bulan = (int) $request->query('bulan', now()->month);
        $periode = Carbon::createFromDate($tahun, $bulan, 1);

        $previewRumah = $selectedRumahId
            ? $rumahList->firstWhere('id_rumah', (int) $selectedRumahId)
            : $rumahList->first();

        $kalenderPreview = $previewRumah
            ? $this->getKalenderBulanan(
                (int) $previewRumah->id_rumah,
                (int) $periode->year,
                (int) $periode->month
            )
            : [];

        $aturanAktif = BlokirJadwal::query()
            ->with('rumah')
            ->when($selectedRumahId, fn ($q) => $q->where('id_rumah', (int) $selectedRumahId))
            ->orderByDesc('tanggal_mulai')
            ->get();

        return view('admin.kalender.index', [
            'rumahList' => $rumahList,
            'selectedRumahId' => $selectedRumahId ? (int) $selectedRumahId : null,
            'previewRumah' => $previewRumah,
            'tahun' => (int) $periode->year,
            'bulan' => (int) $periode->month,
            'labelBulan' => $periode->translatedFormat('F Y'),
            'kalenderPreview' => $kalenderPreview,
            'aturanAktif' => $aturanAktif,
        ]);
    }

    /**
     * Simpan blokir jadwal (mode 'rentang_tanggal' atau 'bulan_penuh').
     */
    public function simpanBlokir(Request $request)
    {
        $validated = $request->validate([
            'mode' => ['required', 'in:rentang_tanggal,bulan_penuh'],
            'id_rumah' => ['nullable', 'integer', 'exists:rumah,id_rumah'],
            'tanggal_mulai' => ['required_if:mode,rentang_tanggal', 'nullable', 'date'],
            'tanggal_selesai' => ['required_if:mode,rentang_tanggal', 'nullable', 'date', 'after_or_equal:tanggal_mulai'],
            'bulan_mulai' => ['required_if:mode,bulan_penuh', 'nullable', 'date_format:Y-m'],
            'bulan_akhir' => ['required_if:mode,bulan_penuh', 'nullable', 'date_format:Y-m', 'after_or_equal:bulan_mulai'],
            'alasan_blokir' => ['required', 'string', 'max:500'],
        ]);

        if ($validated['mode'] === 'bulan_penuh') {
            $tanggalMulai = Carbon::createFromFormat('Y-m', $validated['bulan_mulai'])->startOfMonth()->toDateString();
            $tanggalSelesai = Carbon::createFromFormat('Y-m', $validated['bulan_akhir'])->endOfMonth()->toDateString();
        } else {
            $tanggalMulai = Carbon::parse($validated['tanggal_mulai'])->toDateString();
            $tanggalSelesai = Carbon::parse($validated['tanggal_selesai'])->toDateString();
        }

        $targetRumahIds = !empty($validated['id_rumah'])
            ? [(int) $validated['id_rumah']]
            : Rumah::query()->pluck('id_rumah')->map(fn ($id) => (int) $id)->all();

        $idAdmin = Auth::guard('admin')->id() ?? DB::table('admin')->value('id_admin');

        DB::transaction(function () use ($targetRumahIds, $idAdmin, $tanggalMulai, $tanggalSelesai, $validated) {
            foreach ($targetRumahIds as $idRumah) {
                BlokirJadwal::create([
                    'id_rumah' => $idRumah,
                    'id_admin' => $idAdmin,
                    'tanggal_mulai' => $tanggalMulai,
                    'tanggal_selesai' => $tanggalSelesai,
                    'alasan_blokir' => $validated['alasan_blokir'],
                ]);
            }
        });

        return back()->with('success', 'Pengaturan blokir jadwal berhasil disimpan.');
    }

    /**
     * Hapus/buka kembali aturan blokir jadwal oleh admin.
     */
    public function hapusBlokir(int $idBlokir)
    {
        $blokir = BlokirJadwal::findOrFail($idBlokir);
        $blokir->delete();

        return back()->with('success', 'Aturan blokir jadwal berhasil dihapus.');
    }
}