<?php

namespace App\Http\Controllers;

use App\Models\BlokirJadwal;
use App\Models\Reservasi;
use App\Models\Rumah;
use Carbon\Carbon;
use Carbon\CarbonPeriod;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class KalenderController extends Controller
{
    public function index(Request $request)
    {
        $rumahList = Rumah::query()->orderBy('nama_rumah')->orderBy('id_rumah')->get();

        $selectedRumahId = (int) ($request->query('id_rumah') ?: ($rumahList->first()->id_rumah ?? 0));
        $selectedRumah = $rumahList->firstWhere('id_rumah', $selectedRumahId) ?? $rumahList->first();

        $tahun = (int) $request->query('tahun', now()->year);
        $bulan = (int) $request->query('bulan', now()->month);

        if ($bulan < 1 || $bulan > 12) {
            $bulan = now()->month;
        }
        if ($tahun < 2000 || $tahun > 2100) {
            $tahun = now()->year;
        }

        $periode = Carbon::createFromDate($tahun, $bulan, 1)->startOfDay();
        $awalBulan = $periode->copy()->startOfMonth()->startOfDay();
        $akhirBulan = $periode->copy()->endOfMonth()->startOfDay();

        $prevPeriode = $periode->copy()->subMonthNoOverflow();
        $nextPeriode = $periode->copy()->addMonthNoOverflow();

        $kalenderGrid = [];
        $blokirAktif = collect();

        if ($selectedRumah) {
            $idRumah = (int) $selectedRumah->id_rumah;

            // 1. Reservasi Lunas: rentang [tanggal_ci, tanggal_co)
            $reservasiLunas = Reservasi::query()
                ->with('penyewa')
                ->where('id_rumah', $idRumah)
                ->where('status_reservasi', 'Lunas')
                ->whereDate('tanggal_ci', '<=', $akhirBulan->toDateString())
                ->whereDate('tanggal_co', '>', $awalBulan->toDateString())
                ->orderBy('tanggal_ci')
                ->get();

            // 2. Blokir Jadwal Admin: rentang [tanggal_mulai, tanggal_selesai]
            $blokirBulanIni = BlokirJadwal::query()
                ->where('id_rumah', $idRumah)
                ->whereDate('tanggal_mulai', '<=', $akhirBulan->toDateString())
                ->whereDate('tanggal_selesai', '>=', $awalBulan->toDateString())
                ->orderBy('tanggal_mulai')
                ->get();

            $mapHari = [];
            foreach (CarbonPeriod::create($awalBulan, $akhirBulan) as $tgl) {
                $key = $tgl->toDateString();
                $mapHari[$key] = [
                    'tanggal' => $key,
                    'hari' => (int) $tgl->day,
                    'status' => 'tersedia', // tersedia | terisi | diblokir
                    'kode_booking' => null,
                    'nama_tamu' => null,
                    'keterangan' => null,
                    'id_blokir' => null,
                ];
            }

            foreach ($blokirBulanIni as $blokir) {
                $mulai = Carbon::parse($blokir->tanggal_mulai)->startOfDay()->max($awalBulan);
                $selesai = Carbon::parse($blokir->tanggal_selesai)->startOfDay()->min($akhirBulan);

                if ($mulai->lte($selesai)) {
                    foreach (CarbonPeriod::create($mulai, $selesai) as $tgl) {
                        $key = $tgl->toDateString();
                        if (isset($mapHari[$key])) {
                            $mapHari[$key]['status'] = 'diblokir';
                            $mapHari[$key]['keterangan'] = $blokir->alasan_blokir;
                            $mapHari[$key]['id_blokir'] = $blokir->id_blokir;
                        }
                    }
                }
            }

            foreach ($reservasiLunas as $res) {
                $mulai = Carbon::parse($res->tanggal_ci)->startOfDay()->max($awalBulan);
                $malamTerakhir = Carbon::parse($res->tanggal_co)->startOfDay()->subDay()->min($akhirBulan);

                if ($mulai->lte($malamTerakhir)) {
                    $namaTamu = $res->penyewa->nama
                        ?? $res->penyewa->nama_lengkap
                        ?? $res->penyewa->name
                        ?? 'Tamu Terdaftar';

                    foreach (CarbonPeriod::create($mulai, $malamTerakhir) as $tgl) {
                        $key = $tgl->toDateString();
                        if (isset($mapHari[$key])) {
                            $mapHari[$key]['status'] = 'terisi';
                            $mapHari[$key]['kode_booking'] = $res->kode_booking;
                            $mapHari[$key]['nama_tamu'] = $namaTamu;
                        }
                    }
                }
            }

            // Mulai minggu dari Senin (dayOfWeekIso: Senin=1 .. Minggu=7)
            $leadingEmpty = $awalBulan->dayOfWeekIso - 1;
            for ($i = 0; $i < $leadingEmpty; $i++) {
                $kalenderGrid[] = [
                    'kosong' => true,
                    'tanggal' => null,
                    'hari' => null,
                    'status' => null,
                    'kode_booking' => null,
                    'nama_tamu' => null,
                    'keterangan' => null,
                    'id_blokir' => null,
                ];
            }

            foreach ($mapHari as $item) {
                $kalenderGrid[] = array_merge(['kosong' => false], $item);
            }

            while (count($kalenderGrid) % 7 !== 0) {
                $kalenderGrid[] = [
                    'kosong' => true,
                    'tanggal' => null,
                    'hari' => null,
                    'status' => null,
                    'kode_booking' => null,
                    'nama_tamu' => null,
                    'keterangan' => null,
                    'id_blokir' => null,
                ];
            }

            $blokirAktif = BlokirJadwal::query()
                ->with('admin')
                ->where('id_rumah', $idRumah)
                ->orderBy('tanggal_mulai')
                ->get();
        }

        return view('admin.kalender.index', [
            'rumahList' => $rumahList,
            'selectedRumah' => $selectedRumah,
            'tahun' => (int) $periode->year,
            'bulan' => (int) $periode->month,
            'labelBulan' => $periode->translatedFormat('F Y'),
            'prevTahun' => (int) $prevPeriode->year,
            'prevBulan' => (int) $prevPeriode->month,
            'nextTahun' => (int) $nextPeriode->year,
            'nextBulan' => (int) $nextPeriode->month,
            'kalenderGrid' => $kalenderGrid,
            'blokirAktif' => $blokirAktif,
            'todayDate' => now()->toDateString(),
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'id_rumah' => ['required', 'integer', 'exists:rumah,id_rumah'],
            'tanggal_mulai' => ['required', 'date', 'after_or_equal:today'],
            'tanggal_selesai' => ['required', 'date', 'after_or_equal:tanggal_mulai'],
            'keterangan' => ['required', 'string', 'max:500'],
        ], [
            'id_rumah.required' => 'Unit rumah wajib dipilih.',
            'id_rumah.exists' => 'Unit rumah tidak ditemukan.',
            'tanggal_mulai.required' => 'Tanggal mulai wajib diisi.',
            'tanggal_mulai.after_or_equal' => 'Tanggal mulai tidak boleh sebelum hari ini.',
            'tanggal_selesai.required' => 'Tanggal selesai wajib diisi.',
            'tanggal_selesai.after_or_equal' => 'Tanggal selesai harus sama atau setelah tanggal mulai.',
            'keterangan.required' => 'Keterangan blokir wajib diisi.',
        ]);

        $idRumah = (int) $validated['id_rumah'];
        $tanggalMulai = Carbon::parse($validated['tanggal_mulai'])->toDateString();
        $tanggalSelesai = Carbon::parse($validated['tanggal_selesai'])->toDateString();

        // Anti-bentrok: reservasi Lunas di id_rumah dengan tanggal_ci <= $tanggal_selesai AND tanggal_co > $tanggal_mulai
        $bentrok = Reservasi::query()
            ->where('id_rumah', $idRumah)
            ->where('status_reservasi', 'Lunas')
            ->whereDate('tanggal_ci', '<=', $tanggalSelesai)
            ->whereDate('tanggal_co', '>', $tanggalMulai)
            ->orderBy('tanggal_ci')
            ->get(['kode_booking', 'tanggal_ci', 'tanggal_co']);

        if ($bentrok->isNotEmpty()) {
            $kodeBentrok = $bentrok->pluck('kode_booking')->filter()->implode(', ');

            return back()
                ->withInput()
                ->withErrors([
                    'bentrok_jadwal' => "Peringatan bentrokan jadwal (schedule conflict): rentang {$tanggalMulai} s/d {$tanggalSelesai} bentrok dengan reservasi Lunas (Kode Booking: {$kodeBentrok}).",
                ]);
        }

        $blokir = BlokirJadwal::create([
            'id_rumah' => $idRumah,
            'id_admin' => Auth::guard('admin')->id(),
            'tanggal_mulai' => $tanggalMulai,
            'tanggal_selesai' => $tanggalSelesai,
            'alasan_blokir' => trim($validated['keterangan']),
        ]);

        $tglMulai = Carbon::parse($blokir->tanggal_mulai);

        return redirect()->route('admin.kalender.index', [
            'id_rumah' => $idRumah,
            'tahun' => (int) $tglMulai->year,
            'bulan' => (int) $tglMulai->month,
        ])->with('success', 'Blokir jadwal berhasil disimpan.');
    }

    public function destroy(int $id_blokir)
    {
        $blokir = BlokirJadwal::findOrFail($id_blokir);
        $idRumah = (int) $blokir->id_rumah;
        $tglMulai = Carbon::parse($blokir->tanggal_mulai);

        $blokir->delete();

        return redirect()->route('admin.kalender.index', [
            'id_rumah' => $idRumah,
            'tahun' => (int) $tglMulai->year,
            'bulan' => (int) $tglMulai->month,
        ])->with('success', 'Blokir jadwal berhasil dihapus dan tanggal kembali Tersedia.');
    }
}