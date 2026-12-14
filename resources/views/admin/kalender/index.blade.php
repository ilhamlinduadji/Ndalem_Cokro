@extends('layouts.admin')

@section('title', 'Kelola Kalender')
@section('page-title', 'Kelola Kalender')

@section('content')
    <div class="page-intro">
        <div>
            <h2>Atur ketersediaan & hari libur</h2>
            <p>Buka check-in atau tutup pemesanan untuk rentang tanggal maupun bulan.</p>
        </div>
    </div>

    <div class="calendar-layout">
        <section class="panel calendar-panel">
            <div class="section-heading">
                <div>
                    <p class="eyebrow">KETERSEDIAAN RUMAH</p>
                    @if ($scheduleMode === 'month')
                        <h2>Pilih rentang bulan · {{ $month->year }}</h2>
                    @else
                        <h2>{{ $month->locale('id')->translatedFormat('F Y') }}</h2>
                    @endif
                </div>
                <div class="calendar-controls">
                    @if ($scheduleMode === 'month')
                        <a class="button button-outline button-small" href="{{ route('admin.kalender.index', ['month' => $month->subYear()->format('Y-m')]) }}">← Sebelumnya</a>
                        <a class="button button-outline button-small" href="{{ route('admin.kalender.index', ['month' => $month->addYear()->format('Y-m')]) }}">Berikutnya →</a>
                    @else
                        <a class="button button-outline button-small" href="{{ route('admin.kalender.index', ['month' => $month->subMonth()->format('Y-m')]) }}">← Sebelumnya</a>
                        <a class="button button-outline button-small" href="{{ route('admin.kalender.index', ['month' => $month->addMonth()->format('Y-m')]) }}">Berikutnya →</a>
                    @endif
                </div>
            </div>
            @if ($scheduleMode === 'month')
                @php
                    $startMonthValue = old('bulan_mulai', session('bulan_mulai', $month->format('Y-m')));
                    $endMonthValue = old('bulan_selesai', session('bulan_selesai', $month->format('Y-m')));
                    $startMonth = \Carbon\CarbonImmutable::createFromFormat('!Y-m', $startMonthValue);
                    $endMonth = \Carbon\CarbonImmutable::createFromFormat('!Y-m', $endMonthValue);
                    $displayYear = $month->year;
                @endphp
                <div class="month-grid">
                    @for ($monthNumber = 1; $monthNumber <= 12; $monthNumber++)
                        @php
                            $calendarMonth = \Carbon\CarbonImmutable::create($displayYear, $monthNumber, 1);
                            $isStart = $calendarMonth->format('Y-m') === $startMonth->format('Y-m');
                            $isEnd = $calendarMonth->format('Y-m') === $endMonth->format('Y-m');
                            $isSelected = $calendarMonth->gte($startMonth->startOfMonth())
                                && $calendarMonth->lte($endMonth->endOfMonth());
                            $monthName = $calendarMonth->locale('id')->translatedFormat('F');
                        @endphp
                        <div @class([
                            'month-option',
                            'is-selected' => $isSelected,
                            'is-start' => $isStart,
                            'is-end' => $isEnd,
                        ])>
                            <span>{{ $monthName }}</span>
                            <small>{{ $isSelected ? 'Ditutup' : 'Tersedia' }}</small>
                        </div>
                    @endfor
                </div>
                <div class="calendar-legend month-status-legend">
                    <span><i class="legend-dot dot-open"></i>Tersedia</span>
                    <span><i class="legend-dot dot-closed"></i>Ditutup / dipilih</span>
                </div>
                <p class="month-range-summary">
                    Pratinjau tutup:
                    <strong>{{ $startMonth->locale('id')->translatedFormat('F Y') }}–{{ $endMonth->locale('id')->translatedFormat('F Y') }}</strong>
                </p>
            @else
                <div class="calendar-grid calendar-weekdays" aria-hidden="true">
                    @foreach (['Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab', 'Min'] as $weekday)
                        <span>{{ $weekday }}</span>
                    @endforeach
                </div>
                <div class="calendar-grid">
                    @foreach ($calendarDays as $day)
                        <div @class([
                            'calendar-day',
                            'is-outside' => ! $day['inMonth'],
                            'is-past' => $day['isPast'],
                            'is-full' => $day['isFull'],
                            'is-today' => $day['isToday'],
                        ])>
                            <span class="calendar-number">{{ $day['date']->day }}</span>
                            @if ($day['inMonth'])
                                <span class="calendar-state">{{ $day['isPast'] ? 'Lewat' : ($day['isFull'] ? 'Penuh / tutup' : 'Tersedia') }}</span>
                            @endif
                        </div>
                    @endforeach
                </div>
                <div class="calendar-legend">
                    <span><i class="legend-dot dot-open"></i>Tersedia</span>
                    <span><i class="legend-dot dot-closed"></i>Penuh atau ditutup</span>
                    <span><i class="legend-dot dot-today"></i>Hari ini</span>
                </div>
            @endif
        </section>

        <section class="panel schedule-panel">
            <p class="eyebrow">PENGATURAN</p>
            <h2>Atur jadwal</h2>
            @if ($houses->isEmpty())
                <p class="helper-text">Belum ada unit rumah aktif yang dapat diatur.</p>
            @else
                <form method="POST" action="{{ route('admin.kalender.store') }}" class="form-stack schedule-form">
                    @csrf
                    <span class="field-label">Jenis periode</span>
                    <div class="schedule-mode-select">
                        <a
                            href="{{ route('admin.kalender.index', ['month' => $month->format('Y-m'), 'mode' => 'range']) }}"
                            class="schedule-mode-tab {{ $scheduleMode === 'range' ? 'is-active' : '' }}"
                            aria-current="{{ $scheduleMode === 'range' ? 'true' : 'false' }}"
                        >Rentang tanggal</a>
                        <a
                            href="{{ route('admin.kalender.index', ['month' => $month->format('Y-m'), 'mode' => 'month']) }}"
                            class="schedule-mode-tab {{ $scheduleMode === 'month' ? 'is-active' : '' }}"
                            aria-current="{{ $scheduleMode === 'month' ? 'true' : 'false' }}"
                        >Bulan penuh</a>
                    </div>
                    <input type="hidden" name="mode" value="{{ $scheduleMode }}">
                    <div class="schedule-fields">
                        @if ($scheduleMode === 'range')
                        <div class="schedule-range-fields">
                            <label for="tanggal_mulai">Tanggal mulai</label>
                            <input id="tanggal_mulai" name="tanggal_mulai" type="date" min="{{ today()->toDateString() }}" value="{{ old('tanggal_mulai') }}">
                            <label for="tanggal_selesai">Tanggal akhir</label>
                            <input id="tanggal_selesai" name="tanggal_selesai" type="date" min="{{ today()->toDateString() }}" value="{{ old('tanggal_selesai') }}">
                        </div>
                        @else
                        <div class="schedule-month-fields">
                            <label for="bulan_mulai">Bulan mulai</label>
                            <input id="bulan_mulai" name="bulan_mulai" type="month" value="{{ old('bulan_mulai', $month->format('Y-m')) }}">
                            <label for="bulan_selesai">Bulan akhir</label>
                            <input id="bulan_selesai" name="bulan_selesai" type="month" value="{{ old('bulan_selesai', $month->format('Y-m')) }}">
                        </div>
                        @endif
                    </div>

                    <span class="field-label">Status ketersediaan</span>
                    <div class="availability-status-select">
                        <input id="availability-open" name="status" type="radio" value="open" @checked(old('status', 'close') === 'open')>
                        <label for="availability-open">Buka check-in</label>
                        <input id="availability-close" name="status" type="radio" value="close" @checked(old('status', 'close') === 'close')>
                        <label for="availability-close">Tutup / libur</label>
                    </div>

                    <label for="id_rumah">Unit penginapan</label>
                    <select id="id_rumah" name="id_rumah" required>
                        <option value="all" @selected(old('id_rumah', 'all') === 'all')>Semua unit</option>
                        @foreach ($houses as $house)
                            <option value="{{ $house->id_rumah }}" @selected((string) old('id_rumah') === (string) $house->id_rumah)>
                                Ndalem Cokro Unit {{ $loop->iteration }}
                            </option>
                        @endforeach
                    </select>

                    <label for="alasan_blokir">Alasan / catatan internal</label>
                    <textarea id="alasan_blokir" name="alasan_blokir" rows="3" maxlength="1000">{{ old('alasan_blokir') }}</textarea>
                    <p class="helper-text">Tanggal yang sudah memiliki reservasi aktif tidak dapat ditutup.</p>
                    <button class="button button-primary button-wide" type="submit">Simpan pengaturan</button>
                </form>
            @endif
        </section>
    </div>

    <section class="panel rules-panel">
        <div class="section-heading">
            <div>
                <p class="eyebrow">JADWAL ADMIN</p>
                <h2>Aturan aktif pada bulan ini</h2>
            </div>
        </div>
        @forelse ($blocks as $block)
            <div class="rule-row">
                <div class="rule-dates">
                    <strong>{{ \Carbon\Carbon::parse($block->tanggal_mulai)->locale('id')->translatedFormat('d M Y') }} – {{ \Carbon\Carbon::parse($block->tanggal_selesai)->locale('id')->translatedFormat('d M Y') }}</strong>
                    <span>{{ $block->rumah->nama_rumah }}</span>
                </div>
                <p>{{ $block->alasan_blokir }}</p>
                <form method="POST" action="{{ route('admin.kalender.destroy', $block) }}" onsubmit="return confirm('Hapus aturan penutupan ini?')">
                    @csrf
                    @method('DELETE')
                    <button class="button button-outline button-small" type="submit">Hapus</button>
                </form>
            </div>
        @empty
            <p class="empty-copy">Belum ada aturan penutupan pada bulan ini.</p>
        @endforelse
    </section>
@endsection
