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
        $selectedMode = in_array($request->query('mode'), ['rentang_tanggal', 'bulan_penuh'], true)
            ? $request->query('mode')
            : 'rentang_tanggal';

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

        $statusBulanTahunan = [];
        if ($previewRumah) {
            for ($m = 1; $m <= 12; $m++) {
                $hariDalamBulan = $this->getKalenderBulanan(
                    (int) $previewRumah->id_rumah,
                    (int) $periode->year,
                    $m
                );

                $adaTerisi = collect($hariDalamBulan)->contains('status', 'terisi');
                $adaDiblokir = collect($hariDalamBulan)->contains('status', 'diblokir');
                $semuaDiblokir = count($hariDalamBulan) > 0
                    && collect($hariDalamBulan)->every(fn ($d) => $d['status'] === 'diblokir');

                if ($semuaDiblokir) {
                    $statusBulan = 'diblokir';
                } elseif ($adaTerisi) {
                    $statusBulan = 'terisi';
                } elseif ($adaDiblokir) {
                    $statusBulan = 'sebagian_tutup';
                } else {
                    $statusBulan = 'tersedia';
                }

                $statusBulanTahunan[sprintf('%04d-%02d', (int) $periode->year, $m)] = $statusBulan;
            }
        }

        $aturanAktif = BlokirJadwal::query()
            ->with('rumah')
            ->when($selectedRumahId, fn ($q) => $q->where('id_rumah', (int) $selectedRumahId))
            ->orderByDesc('tanggal_mulai')
            ->get();

        return view('admin.kalender.index', [
            'rumahList' => $rumahList,
            'selectedRumahId' => $selectedRumahId ? (int) $selectedRumahId : null,
            'selectedMode' => $selectedMode,
            'previewRumah' => $previewRumah,
            'tahun' => (int) $periode->year,
            'bulan' => (int) $periode->month,
            'labelBulan' => $periode->translatedFormat('F Y'),
            'kalenderPreview' => $kalenderPreview,
            'statusBulanTahunan' => $statusBulanTahunan,
            'aturanAktif' => $aturanAktif,
        ]);
    }

    /**
     * Simpan atau buka blokir jadwal (mode 'rentang_tanggal' atau 'bulan_penuh').
     */
    public function simpanBlokir(Request $request)
    {
        $validated = $request->validate([
            'mode' => ['required', 'in:rentang_tanggal,bulan_penuh'],
            'status_ketersediaan' => ['nullable', 'in:tutup,buka'],
            'id_rumah' => ['nullable', 'integer', 'exists:rumah,id_rumah'],
            'tanggal_mulai' => ['required_if:mode,rentang_tanggal', 'nullable', 'date'],
            'tanggal_selesai' => ['required_if:mode,rentang_tanggal', 'nullable', 'date', 'after_or_equal:tanggal_mulai'],
            'bulan_mulai' => ['required_if:mode,bulan_penuh', 'nullable', 'date_format:Y-m'],
            'bulan_akhir' => ['required_if:mode,bulan_penuh', 'nullable', 'date_format:Y-m', 'after_or_equal:bulan_mulai'],
            'alasan_blokir' => ['required', 'string', 'max:500'],
        ]);

        $statusKetersediaan = $validated['status_ketersediaan'] ?? 'tutup';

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

        $idAdmin = (array_key_exists('admin', config('auth.guards', [])) ? Auth::guard('admin')->id() : null)
            ?? DB::table('admin')->value('id_admin');

        DB::transaction(function () use ($statusKetersediaan, $targetRumahIds, $idAdmin, $tanggalMulai, $tanggalSelesai, $validated) {
            if ($statusKetersediaan === 'buka') {
                $this->bukaRentangBlokir($targetRumahIds, $tanggalMulai, $tanggalSelesai);
                return;
            }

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

        $redirectQuery = [
            'mode' => $validated['mode'],
        ];
        if (!empty($validated['id_rumah'])) {
            $redirectQuery['id_rumah'] = (int) $validated['id_rumah'];
        }

        $pesanSukses = $statusKetersediaan === 'buka'
            ? 'Jadwal pada rentang terpilih berhasil dibuka kembali.'
            : 'Pengaturan blokir jadwal berhasil disimpan.';

        return redirect()
            ->route('admin.kalender.index', $redirectQuery)
            ->with('success', $pesanSukses);
    }

    /**
     * Menghapus atau memotong/memecah aturan blokir yang bersinggungan dengan rentang buka [bukaMulai, bukaSelesai].
     */
    private function bukaRentangBlokir(array $rumahIds, string $bukaMulai, string $bukaSelesai): void
    {
        if (empty($rumahIds)) {
            return;
        }

        $openStart = Carbon::parse($bukaMulai)->startOfDay();
        $openEnd = Carbon::parse($bukaSelesai)->startOfDay();

        $blokirTerkait = BlokirJadwal::query()
            ->whereIn('id_rumah', $rumahIds)
            ->whereDate('tanggal_mulai', '<=', $openEnd->toDateString())
            ->whereDate('tanggal_selesai', '>=', $openStart->toDateString())
            ->get();

        foreach ($blokirTerkait as $blokir) {
            $blokStart = Carbon::parse($blokir->tanggal_mulai)->startOfDay();
            $blokEnd = Carbon::parse($blokir->tanggal_selesai)->startOfDay();

            if ($blokStart->gte($openStart) && $blokEnd->lte($openEnd)) {
                $blokir->delete();
                continue;
            }

            if ($blokStart->lt($openStart) && $blokEnd->gt($openEnd)) {
                $sisaKiriAkhir = $openStart->copy()->subDay()->toDateString();
                $sisaKananMulai = $openEnd->copy()->addDay()->toDateString();

                $blokir->update([
                    'tanggal_selesai' => $sisaKiriAkhir,
                ]);

                BlokirJadwal::create([
                    'id_rumah' => $blokir->id_rumah,
                    'id_admin' => $blokir->id_admin,
                    'tanggal_mulai' => $sisaKananMulai,
                    'tanggal_selesai' => $blokEnd->toDateString(),
                    'alasan_blokir' => $blokir->alasan_blokir,
                ]);
                continue;
            }

            if ($blokStart->gte($openStart) && $blokStart->lte($openEnd) && $blokEnd->gt($openEnd)) {
                $blokir->update([
                    'tanggal_mulai' => $openEnd->copy()->addDay()->toDateString(),
                ]);
                continue;
            }

            if ($blokEnd->gte($openStart) && $blokEnd->lte($openEnd) && $blokStart->lt($openStart)) {
                $blokir->update([
                    'tanggal_selesai' => $openStart->copy()->subDay()->toDateString(),
                ]);
            }
        }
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