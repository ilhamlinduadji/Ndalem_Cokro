@extends('layouts.admin')

@section('title', 'Kelola Kalender')
@section('page-title', 'Kelola Kalender')

@section('content')
    <div class="flex items-end justify-between gap-[18px]">
        <div>
            <h2 class="mb-[7px] text-[22px] font-bold tracking-[-0.025em]">Atur ketersediaan & hari libur</h2>
            <p class="m-0 text-[12px] leading-[1.6] text-admin-muted">Buka check-in atau tutup pemesanan untuk rentang tanggal maupun bulan.</p>
        </div>
    </div>

    <div class="grid gap-[18px] lg:grid-cols-[minmax(0,1.6fr)_minmax(290px,.9fr)]">
        <section class="min-w-0 rounded-xl border border-[#2d3b35]/4 bg-white p-[22px] shadow-[0_4px_18px_rgb(34_49_42/3%)]">
            <div class="mb-[17px] flex items-center justify-between gap-4">
                <div>
                    <p class="mb-[7px] text-[9px] font-bold tracking-[0.13em] text-[#87918a]">KETERSEDIAAN RUMAH</p>
                    @if ($scheduleMode === 'month')
                        <h2>Pilih rentang bulan · {{ $month->year }}</h2>
                    @else
                        <h2>{{ $month->locale('id')->translatedFormat('F Y') }}</h2>
                    @endif
                </div>
                <div class="flex gap-[7px] max-md:flex-col">
                    @if ($scheduleMode === 'month')
                        <a class="inline-flex min-h-[31px] items-center justify-center rounded-[7px] border border-[#dfe4df] px-[11px] text-[9px] font-bold text-[#2d3b35] hover:border-admin-green" href="{{ route('admin.kalender.index', ['month' => $month->subYear()->format('Y-m'), 'mode' => 'month']) }}">← Sebelumnya</a>
                        <a class="inline-flex min-h-[31px] items-center justify-center rounded-[7px] border border-[#dfe4df] px-[11px] text-[9px] font-bold text-[#2d3b35] hover:border-admin-green" href="{{ route('admin.kalender.index', ['month' => $month->addYear()->format('Y-m'), 'mode' => 'month']) }}">Berikutnya →</a>
                    @else
                        <a class="inline-flex min-h-[31px] items-center justify-center rounded-[7px] border border-[#dfe4df] px-[11px] text-[9px] font-bold text-[#2d3b35] hover:border-admin-green" href="{{ route('admin.kalender.index', ['month' => $month->subMonth()->format('Y-m'), 'mode' => 'range']) }}">← Sebelumnya</a>
                        <a class="inline-flex min-h-[31px] items-center justify-center rounded-[7px] border border-[#dfe4df] px-[11px] text-[9px] font-bold text-[#2d3b35] hover:border-admin-green" href="{{ route('admin.kalender.index', ['month' => $month->addMonth()->format('Y-m'), 'mode' => 'range']) }}">Berikutnya →</a>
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
                <div class="grid grid-cols-3 gap-2.5">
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
                            'flex min-h-[92px] flex-col items-center justify-center gap-2 rounded-lg',
                            'border border-transparent bg-[#f6f6f3] text-[#2d3b35]' => true,
                            'border-[#f1dca0] bg-[#a98e4e] text-white' => $isSelected,
                            'border-admin-gold bg-admin-gold font-bold text-white' => $isStart || $isEnd,
                        ])>
                            <span>{{ $monthName }}</span>
                            <small>{{ $isSelected ? 'Ditutup' : 'Tersedia' }}</small>
                        </div>
                    @endfor
                </div>
                <div class="mt-[14px] flex flex-wrap gap-[14px] text-[9px] text-admin-muted">
                    <span class="flex items-center gap-[6px]"><i class="size-2 rounded-full bg-[#71ac7d]"></i>Tersedia</span>
                    <span class="flex items-center gap-[6px]"><i class="size-2 rounded-full bg-[#cb7368]"></i>Ditutup / dipilih</span>
                </div>
                <p class="mt-[18px] text-[10px] text-[#a97821]">
                    Pratinjau tutup:
                    <strong>{{ $startMonth->locale('id')->translatedFormat('F Y') }}–{{ $endMonth->locale('id')->translatedFormat('F Y') }}</strong>
                </p>
            @else
                <div class="mb-2 grid grid-cols-7 gap-[7px]" aria-hidden="true">
                    @foreach (['Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab', 'Min'] as $weekday)
                        <span class="p-1 text-center text-[9px] font-bold text-[#7c867f]">{{ $weekday }}</span>
                    @endforeach
                </div>
                <div class="grid grid-cols-7 gap-[7px]">
                    @foreach ($calendarDays as $day)
                        <div @class([
                            'calendar-day',
                            'flex min-h-[68px] flex-col justify-between rounded-[7px] p-2 text-[10px]',
                            'border border-transparent bg-[#e9f4ec] text-[#365646]' => true,
                            'bg-[#f6f6f3] text-[#a3aaa5]' => ! $day['inMonth'],
                            'bg-[#eff0ec] text-[#8d9690]' => $day['isPast'],
                            'bg-[#f8e9e6] text-[#9c4c45]' => $day['isFull'],
                            'border border-admin-gold bg-[#f3ead1] text-[#7a5b2a]' => $day['isToday'],
                        ])>
                            <span class="font-bold">{{ $day['date']->day }}</span>
                            @if ($day['inMonth'])
                                <span class="text-[8px]">{{ $day['isPast'] ? 'Lewat' : ($day['isFull'] ? 'Penuh / tutup' : 'Tersedia') }}</span>
                            @endif
                        </div>
                    @endforeach
                </div>
                <div class="mt-[17px] flex flex-wrap gap-[14px] text-[9px] text-admin-muted">
                    <span class="flex items-center gap-[6px]"><i class="size-2 rounded-full bg-[#71ac7d]"></i>Tersedia</span>
                    <span class="flex items-center gap-[6px]"><i class="size-2 rounded-full bg-[#cb7368]"></i>Penuh atau ditutup</span>
                    <span class="flex items-center gap-[6px]"><i class="size-2 rounded-full bg-admin-gold"></i>Hari ini</span>
                </div>
            @endif
        </section>

        <section class="min-w-0 rounded-xl border border-[#2d3b35]/4 bg-white p-[22px] shadow-[0_4px_18px_rgb(34_49_42/3%)]">
            <p class="mb-[7px] text-[9px] font-bold tracking-[0.13em] text-[#87918a]">PENGATURAN</p>
            <h2 class="mb-[17px] text-[16px]">Atur jadwal</h2>
            @if ($houses->isEmpty())
                <p class="text-[9px] leading-[1.5] text-[#838d86]">Belum ada unit rumah aktif yang dapat diatur.</p>
            @else
                <form method="POST" action="{{ route('admin.kalender.store') }}" class="grid gap-[9px]">
                    @csrf
                    <span class="text-[10px] font-bold text-[#49564f]">Jenis periode</span>
                    <div class="grid grid-cols-2 gap-[7px]">
                        <a
                            href="{{ route('admin.kalender.index', ['month' => $month->format('Y-m'), 'mode' => 'range']) }}"
                            class="grid min-h-[36px] place-items-center rounded-[7px] border px-[5px] text-center text-[9px] {{ $scheduleMode === 'range' ? 'border-admin-green bg-admin-green text-white' : 'border-[#dfe4df] bg-white text-[#49564f]' }}"
                            aria-current="{{ $scheduleMode === 'range' ? 'true' : 'false' }}"
                        >Rentang tanggal</a>
                        <a
                            href="{{ route('admin.kalender.index', ['month' => $month->format('Y-m'), 'mode' => 'month']) }}"
                            class="grid min-h-[36px] place-items-center rounded-[7px] border px-[5px] text-center text-[9px] {{ $scheduleMode === 'month' ? 'border-admin-green bg-admin-green text-white' : 'border-[#dfe4df] bg-white text-[#49564f]' }}"
                            aria-current="{{ $scheduleMode === 'month' ? 'true' : 'false' }}"
                        >Bulan penuh</a>
                    </div>
                    <input type="hidden" name="mode" value="{{ $scheduleMode }}">
                    <div class="grid gap-[9px]">
                        @if ($scheduleMode === 'range')
                        <div class="grid gap-[9px]">
                            <label class="text-[10px] font-bold text-[#49564f]" for="tanggal_mulai">Tanggal mulai</label>
                            <input class="min-h-[39px] w-full rounded-[7px] border border-[#e1e5df] px-[11px] py-[9px] text-[11px]" id="tanggal_mulai" name="tanggal_mulai" type="date" min="{{ today()->toDateString() }}" value="{{ old('tanggal_mulai') }}">
                            <label class="text-[10px] font-bold text-[#49564f]" for="tanggal_selesai">Tanggal akhir</label>
                            <input class="min-h-[39px] w-full rounded-[7px] border border-[#e1e5df] px-[11px] py-[9px] text-[11px]" id="tanggal_selesai" name="tanggal_selesai" type="date" min="{{ today()->toDateString() }}" value="{{ old('tanggal_selesai') }}">
                        </div>
                        @else
                        <div class="grid gap-[9px]">
                            <label class="text-[10px] font-bold text-[#49564f]" for="bulan_mulai">Bulan mulai</label>
                            <input class="min-h-[39px] w-full rounded-[7px] border border-[#e1e5df] px-[11px] py-[9px] text-[11px]" id="bulan_mulai" name="bulan_mulai" type="month" value="{{ old('bulan_mulai', $month->format('Y-m')) }}">
                            <label class="text-[10px] font-bold text-[#49564f]" for="bulan_selesai">Bulan akhir</label>
                            <input class="min-h-[39px] w-full rounded-[7px] border border-[#e1e5df] px-[11px] py-[9px] text-[11px]" id="bulan_selesai" name="bulan_selesai" type="month" value="{{ old('bulan_selesai', $month->format('Y-m')) }}">
                        </div>
                        @endif
                    </div>

                    <span class="text-[10px] font-bold text-[#49564f]">Status ketersediaan</span>
                    <div class="grid grid-cols-2 gap-[7px]">
                        <input class="peer sr-only" id="availability-open" name="status" type="radio" value="open" @checked(old('status', 'close') === 'open')>
                        <label class="grid min-h-[36px] place-items-center rounded-[7px] border border-[#dfe4df] p-[5px] text-center text-[9px] font-bold text-[#49564f] peer-checked:border-admin-green peer-checked:bg-admin-green peer-checked:text-white" for="availability-open">Buka check-in</label>
                        <input class="peer sr-only" id="availability-close" name="status" type="radio" value="close" @checked(old('status', 'close') === 'close')>
                        <label class="grid min-h-[36px] place-items-center rounded-[7px] border border-[#dfe4df] p-[5px] text-center text-[9px] font-bold text-[#49564f] peer-checked:border-admin-green peer-checked:bg-admin-green peer-checked:text-white" for="availability-close">Tutup / libur</label>
                    </div>

                    <label class="text-[10px] font-bold text-[#49564f]" for="id_rumah">Unit penginapan</label>
                    <select class="min-h-[39px] w-full rounded-[7px] border border-[#e1e5df] px-[11px] py-[9px] text-[11px]" id="id_rumah" name="id_rumah" required>
                        <option value="all" selected>Semua unit</option>
                    </select>

                    <label class="text-[10px] font-bold text-[#49564f]" for="alasan_blokir">Alasan / catatan internal</label>
                    <textarea class="min-h-[80px] w-full resize-y rounded-[7px] border border-[#e1e5df] px-[11px] py-[9px] text-[11px]" id="alasan_blokir" name="alasan_blokir" rows="3" maxlength="1000">{{ old('alasan_blokir') }}</textarea>
                    <p class="text-[9px] leading-[1.5] text-[#838d86]">Tanggal yang sudah memiliki reservasi aktif tidak dapat ditutup.</p>
                    <button class="min-h-[38px] w-full rounded-[7px] bg-admin-green px-[15px] text-[10px] font-bold text-white hover:bg-admin-green-dark" type="submit">Simpan pengaturan</button>
                </form>
            @endif
        </section>
    </div>

    <section class="rounded-xl border border-[#2d3b35]/4 bg-white px-[22px] py-[18px] shadow-[0_4px_18px_rgb(34_49_42/3%)]">
        <div class="mb-[17px] flex items-center justify-between gap-4">
            <div>
                <p class="mb-[5px] text-[9px] font-bold tracking-[0.13em] text-[#87918a]">JADWAL ADMIN</p>
                <h2 class="text-[16px]">Aturan aktif pada bulan ini</h2>
            </div>
        </div>
        @forelse ($blocks as $block)
            <div class="grid grid-cols-[minmax(150px,.8fr)_minmax(100px,1fr)_auto] items-center gap-4 border-t border-[#eef0eb] py-[14px] max-md:grid-cols-[1fr_auto]">
                <div class="grid gap-[5px] text-[10px]">
                    <strong>{{ \Carbon\Carbon::parse($block->tanggal_mulai)->locale('id')->translatedFormat('d M Y') }} – {{ \Carbon\Carbon::parse($block->tanggal_selesai)->locale('id')->translatedFormat('d M Y') }}</strong>
                    <span class="text-admin-muted">Semua unit</span>
                </div>
                <p class="m-0 text-[10px] text-admin-muted">{{ $block->alasan_blokir }}</p>
                <form method="POST" action="{{ route('admin.kalender.destroy', $block) }}" onsubmit="return confirm('Hapus aturan penutupan ini?')">
                    @csrf
                    @method('DELETE')
                    <button class="inline-flex min-h-[31px] items-center justify-center rounded-[7px] border border-[#dfe4df] px-[11px] text-[9px] font-bold" type="submit">Hapus</button>
                </form>
            </div>
        @empty
            <p class="pt-[18px] text-[11px] text-admin-muted">Belum ada aturan penutupan pada bulan ini.</p>
        @endforelse
    </section>
@endsection
