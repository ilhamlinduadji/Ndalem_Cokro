<?php

namespace App\Http\Controllers;

use App\Models\BlokirJadwal;
use App\Models\Reservasi;
use App\Models\Rumah;
use Carbon\CarbonImmutable;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class KalenderController extends Controller
{
    public function index(Request $request): View
    {
        $filters = $request->validate([
            'month' => ['nullable', 'date_format:Y-m'],
            'mode' => ['nullable', Rule::in(['range', 'month'])],
        ]);
        $month = CarbonImmutable::createFromFormat('!Y-m', $filters['month'] ?? now()->format('Y-m'));
        $monthStart = $month->startOfMonth();
        $monthEnd = $month->endOfMonth();
        $calendarStart = $monthStart->startOfWeek(1);
        $calendarEnd = $monthEnd->endOfWeek(0);
        $scheduleMode = $filters['mode'] ?? old('mode') ?? session('schedule_mode', 'range');
        $houses = Rumah::query()->where('status_aktif', true)->orderBy('nama_rumah')->get();
        $houseIds = $houses->modelKeys();
        $closedHouseIdsByDate = [];

        $reservations = Reservasi::query()
            ->holdingAvailability()
            ->whereIn('id_rumah', $houseIds)
            ->whereDate('tanggal_ci', '<=', $monthEnd->toDateString())
            ->whereDate('tanggal_co', '>', $monthStart->toDateString())
            ->get(['id_rumah', 'tanggal_ci', 'tanggal_co']);

        foreach ($reservations as $reservation) {
            $date = CarbonImmutable::parse($reservation->tanggal_ci);
            $checkOut = CarbonImmutable::parse($reservation->tanggal_co);
            $calendarLimit = $monthEnd->addDay();

            if ($date->lt($monthStart)) {
                $date = $monthStart;
            }

            if ($checkOut->gt($calendarLimit)) {
                $checkOut = $calendarLimit;
            }

            while ($date->lt($checkOut)) {
                $closedHouseIdsByDate[$date->toDateString()][] = $reservation->id_rumah;
                $date = $date->addDay();
            }
        }

        $blocks = BlokirJadwal::query()
            ->with('rumah')
            ->whereIn('id_rumah', $houseIds)
            ->whereDate('tanggal_mulai', '<=', $monthEnd->toDateString())
            ->whereDate('tanggal_selesai', '>=', $monthStart->toDateString())
            ->orderBy('tanggal_mulai')
            ->get();

        foreach ($blocks as $block) {
            $date = CarbonImmutable::parse($block->tanggal_mulai);
            $end = CarbonImmutable::parse($block->tanggal_selesai);

            while ($date->lte($end)) {
                $closedHouseIdsByDate[$date->toDateString()][] = $block->id_rumah;
                $date = $date->addDay();
            }
        }

        $calendarDays = [];
        for ($date = $calendarStart; $date->lte($calendarEnd); $date = $date->addDay()) {
            $closedHouseIds = array_unique($closedHouseIdsByDate[$date->toDateString()] ?? []);
            $calendarDays[] = [
                'date' => $date,
                'inMonth' => $date->month === $month->month,
                'isPast' => $date->lt(CarbonImmutable::today()),
                'isToday' => $date->isToday(),
                'isFull' => $houseIds === [] || \count(array_diff($houseIds, $closedHouseIds)) === 0,
            ];
        }

        return view('admin.kalender.index', [
            'month' => $month,
            'calendarDays' => $calendarDays,
            'houses' => $houses,
            'blocks' => $blocks,
            'scheduleMode' => $scheduleMode,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $base = $request->validate([
            'mode' => ['required', Rule::in(['range', 'month'])],
            'status' => ['required', Rule::in(['open', 'close'])],
            'id_rumah' => ['required', 'string', Rule::in(['all'])],
            'alasan_blokir' => ['nullable', 'string', 'max:1000'],
        ]);
        $base['alasan_blokir'] = trim((string) ($base['alasan_blokir'] ?? ''));
        if ($base['alasan_blokir'] === '') {
            $base['alasan_blokir'] = $base['status'] === 'open'
                ? 'Buka check-in'
                : 'Libur operasional';
        }
        $activeHouseIds = Rumah::query()->where('status_aktif', true)->pluck('id_rumah');

        if ($base['mode'] === 'range') {
            $range = $request->validate([
                'tanggal_mulai' => ['required', 'date', 'after_or_equal:today'],
                'tanggal_selesai' => ['required', 'date', 'after_or_equal:tanggal_mulai'],
            ]);
            $start = CarbonImmutable::parse($range['tanggal_mulai']);
            $end = CarbonImmutable::parse($range['tanggal_selesai']);
        } else {
            $range = $request->validate([
                'bulan_mulai' => ['required', 'date_format:Y-m'],
                'bulan_selesai' => ['required', 'date_format:Y-m', 'after_or_equal:bulan_mulai'],
            ]);
            $start = CarbonImmutable::createFromFormat('!Y-m', $range['bulan_mulai'])->startOfMonth();
            $end = CarbonImmutable::createFromFormat('!Y-m', $range['bulan_selesai'])->endOfMonth();

            if ($start->startOfMonth()->isBefore(today()->startOfMonth())) {
                throw ValidationException::withMessages([
                    'bulan_mulai' => 'Bulan mulai tidak boleh berada sebelum bulan ini.',
                ]);
            }
            if ($end->isBefore($start)) {
                throw ValidationException::withMessages([
                    'bulan_selesai' => 'Bulan akhir tidak boleh berada sebelum bulan mulai.',
                ]);
            }
        }

        DB::transaction(function () use ($base, $start, $end, $activeHouseIds): void {
            $houses = Rumah::query()
                ->whereIn('id_rumah', $base['id_rumah'] === 'all' ? $activeHouseIds : [(int) $base['id_rumah']])
                ->where('status_aktif', true)
                ->orderBy('id_rumah')
                ->lockForUpdate()
                ->get();

            if ($houses->isEmpty()) {
                throw ValidationException::withMessages([
                    'id_rumah' => 'Pilih setidaknya satu unit rumah yang aktif.',
                ]);
            }

            if ($base['status'] === 'open') {
                foreach ($houses as $house) {
                    BlokirJadwal::query()
                        ->where('id_rumah', $house->id_rumah)
                        ->whereDate('tanggal_mulai', '<=', $end->toDateString())
                        ->whereDate('tanggal_selesai', '>=', $start->toDateString())
                        ->delete();
                }

                return;
            }

            foreach ($houses as $house) {
                $overlapsReservation = Reservasi::query()
                    ->holdingAvailability()
                    ->where('id_rumah', $house->id_rumah)
                    ->whereDate('tanggal_ci', '<=', $end->toDateString())
                    ->whereDate('tanggal_co', '>', $start->toDateString())
                    ->exists();
                $overlapsBlock = BlokirJadwal::query()
                    ->where('id_rumah', $house->id_rumah)
                    ->whereDate('tanggal_mulai', '<=', $end->toDateString())
                    ->whereDate('tanggal_selesai', '>=', $start->toDateString())
                    ->exists();

                if ($overlapsReservation || $overlapsBlock) {
                    throw ValidationException::withMessages([
                        'tanggal_mulai' => "Rentang tanggal bertabrakan dengan reservasi atau aturan aktif di {$house->nama_rumah}.",
                    ]);
                }
            }

            foreach ($houses as $house) {
                BlokirJadwal::query()->create([
                    'id_rumah' => $house->id_rumah,
                    'id_admin' => Auth::guard('admin')->id(),
                    'tanggal_mulai' => $start->toDateString(),
                    'tanggal_selesai' => $end->toDateString(),
                    'alasan_blokir' => $base['alasan_blokir'],
                ]);
            }
        });

        return redirect()
            ->route('admin.kalender.index', ['month' => $start->format('Y-m')])
            ->with('schedule_mode', $base['mode'])
            ->with('bulan_mulai', $base['mode'] === 'month' ? $range['bulan_mulai'] : null)
            ->with('bulan_selesai', $base['mode'] === 'month' ? $range['bulan_selesai'] : null)
            ->with('success', $base['status'] === 'open'
                ? 'Check-in berhasil dibuka untuk rentang yang dipilih.'
                : 'Jadwal penutupan berhasil disimpan.');
    }

    public function destroy(BlokirJadwal $blokirJadwal): RedirectResponse
    {
        $month = CarbonImmutable::parse($blokirJadwal->tanggal_mulai)->format('Y-m');
        $blokirJadwal->delete();

        return redirect()
            ->route('admin.kalender.index', ['month' => $month])
            ->with('success', 'Aturan penutupan berhasil dihapus.');
    }
}
