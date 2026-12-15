<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Kalender — Ndalem Cokro Admin</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        cokroPage: '#f5f1e8',
                        cokroCard: '#ffffff',
                        cokroInput: '#f4f1ea',
                        cokroSidebar: '#23332b',
                        cokroActive: '#b89448',
                        cokroForest: '#24332b',
                        cokroBorder: '#e5e0d5',
                        cokroInk: '#1f2421',
                        cokroMuted: '#6b726e',
                    }
                }
            }
        };
    </script>
    <style>
        .st-tersedia {
            background-color: #c8f0d8;
            border-color: #52b77b;
            color: #145c32;
        }
        .st-terisi {
            background-color: #f9caca;
            border-color: #dc6868;
            color: #961c1c;
        }
        .st-diblokir {
            background-color: #d4d7d9;
            border-color: #989fa3;
            color: #343a3e;
        }
        .st-pratinjau {
            background-color: #fae39c;
            border-color: #d4a32a;
            color: #6b4c06;
        }
        .mode-btn.active {
            background-color: #24332b;
            color: #ffffff;
            border-color: #24332b;
        }
        .month-box.active-range {
            background-color: #fae39c;
            border-color: #d4a32a;
            color: #6b4c06;
        }
    </style>
</head>
<body class="m-0 bg-cokroPage text-cokroInk flex min-h-screen font-sans">
    <aside class="w-[220px] bg-cokroSidebar text-white py-6 px-3.5 shrink-0">
        <p class="text-[15px] font-bold tracking-[0.4px] m-0">ADMIN PANEL</p>
        <p class="text-[11px] text-[#c7b27c] mt-1 mb-6">Ndalem Cokro System</p>
        <a href="{{ url('/admin/dashboard') }}" class="block py-2.5 px-3.5 rounded-lg text-[#e2e7e4] no-underline text-[13px] mb-1.5 hover:bg-white/10">Dashboard Utama</a>
        <a href="{{ route('admin.kalender.index') }}" class="block py-2.5 px-3.5 rounded-lg bg-cokroActive text-white font-semibold no-underline text-[13px] mb-1.5">Kelola Kalender</a>
        <a href="{{ url('/admin/pemesanan') }}" class="block py-2.5 px-3.5 rounded-lg text-[#e2e7e4] no-underline text-[13px] mb-1.5 hover:bg-white/10">Kelola Reservasi</a>
        <a href="{{ url('/admin/kelola-web') }}" class="block py-2.5 px-3.5 rounded-lg text-[#e2e7e4] no-underline text-[13px] mb-1.5 hover:bg-white/10">Informasi Website</a>
        <a href="{{ url('/admin/midtrans') }}" class="block py-2.5 px-3.5 rounded-lg text-[#e2e7e4] no-underline text-[13px] mb-1.5 hover:bg-white/10">Log Midtrans</a>
        @if(\Illuminate\Support\Facades\Route::has('admin.logout'))
            <form method="POST" action="{{ route('admin.logout') }}" class="mt-2">
                @csrf
                <button type="submit" class="w-full text-left bg-transparent border-0 cursor-pointer py-2.5 px-3.5 rounded-lg text-[#e2e7e4] text-[13px] mb-1.5 hover:bg-white/10">Keluar (Logout)</button>
            </form>
        @elseif(\Illuminate\Support\Facades\Route::has('logout'))
            <form method="POST" action="{{ route('logout') }}" class="mt-2">
                @csrf
                <button type="submit" class="w-full text-left bg-transparent border-0 cursor-pointer py-2.5 px-3.5 rounded-lg text-[#e2e7e4] text-[13px] mb-1.5 hover:bg-white/10">Keluar (Logout)</button>
            </form>
        @else
            <a href="{{ url('/') }}" class="block py-2.5 px-3.5 rounded-lg text-[#e2e7e4] no-underline text-[13px] mb-1.5 mt-2 hover:bg-white/10">Keluar (Logout)</a>
        @endif
    </aside>

    <div class="flex-1 flex flex-col min-w-0">
        <header class="bg-cokroCard border-b border-cokroBorder py-3.5 px-7 flex justify-between items-center">
            <span class="text-[16px] font-bold">Kelola Kalender</span>
            <span class="text-[13px] text-cokroMuted">Selamat Datang, Admin Cokro</span>
        </header>

        <main class="pt-6 px-7 pb-10 max-w-[1200px] w-full">
            <h1 class="text-[24px] font-bold m-0 mb-1">Atur ketersediaan & hari libur</h1>
            <p class="text-[13px] text-cokroMuted m-0 mb-5">Buka check-in atau tutup pemesanan per rentang tanggal maupun bulan.</p>

            @if(session('success'))
                <div class="bg-[#c8f0d8] text-[#145c32] py-2.5 px-3.5 rounded-lg mb-3.5 text-[13px]">{{ session('success') }}</div>
            @endif

            @if($errors->any())
                <div class="bg-[#f9caca] text-[#961c1c] py-2.5 px-3.5 rounded-lg mb-3.5 text-[13px]">
                    <ul class="m-0 pl-[18px] list-disc">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @php
                $isSemuaUnit = empty($selectedRumahId);
                $labelUnitPratinjau = $isSemuaUnit
                    ? ('Semua Unit (Pratinjau: ' . (optional($previewRumah)->nama_rumah ?? 'Unit Pertama') . ')')
                    : (optional($previewRumah)->nama_rumah ?? 'Unit Terpilih');
            @endphp

            <div class="grid grid-cols-1 lg:grid-cols-[1.25fr_0.95fr] gap-5 items-start">
                <div>
                    <section class="bg-cokroCard rounded-[14px] p-5 shadow-[0_3px_14px_rgba(31,36,33,0.04)] mb-[18px]" id="panelRentang">
                        @php
                            $prevPeriode = \Carbon\Carbon::createFromDate($tahun, $bulan, 1)->subMonth();
                            $nextPeriode = \Carbon\Carbon::createFromDate($tahun, $bulan, 1)->addMonth();
                        @endphp
                        <div class="flex justify-between items-center gap-2.5 mb-2 flex-wrap">
                            <h2 class="m-0 text-[17px] font-bold">{{ $labelBulan }} — {{ $labelUnitPratinjau }}</h2>
                            <div class="flex gap-2">
                                <a href="{{ route('admin.kalender.index', ['id_rumah' => $selectedRumahId, 'mode' => $selectedMode ?? 'rentang_tanggal', 'tahun' => $prevPeriode->year, 'bulan' => $prevPeriode->month]) }}" class="py-[7px] px-3 border border-[#dcd6ca] rounded-lg bg-cokroCard text-cokroInk text-[12px] font-semibold cursor-pointer no-underline">Bulan sebelumnya</a>
                                <a href="{{ route('admin.kalender.index', ['id_rumah' => $selectedRumahId, 'mode' => $selectedMode ?? 'rentang_tanggal', 'tahun' => $nextPeriode->year, 'bulan' => $nextPeriode->month]) }}" class="py-[7px] px-3 border border-[#dcd6ca] rounded-lg bg-cokroCard text-cokroInk text-[12px] font-semibold cursor-pointer no-underline">Bulan berikutnya</a>
                            </div>
                        </div>
                        @if($isSemuaUnit)
                            <p class="text-[12px] text-cokroMuted m-0 mb-3">Kalender menampilkan pratinjau unit acuan {{ optional($previewRumah)->nama_rumah ?? 'pertama' }}; penyimpanan akan berlaku ke semua unit.</p>
                        @endif

                        <div class="grid grid-cols-7 gap-1.5 text-center text-[11px] text-cokroMuted mb-1.5 font-semibold">
                            <div>Sen</div><div>Sel</div><div>Rab</div><div>Kam</div><div>Jum</div><div>Sab</div><div>Min</div>
                        </div>
                        <div class="grid grid-cols-7 gap-1.5">
                            @foreach($kalenderPreview as $item)
                                @php
                                    $stClass = match($item['status']) {
                                        'terisi' => 'st-terisi',
                                        'diblokir' => 'st-diblokir',
                                        default => 'st-tersedia',
                                    };
                                    $stText = match($item['status']) {
                                        'terisi' => 'Terisi',
                                        'diblokir' => 'Tutup',
                                        default => 'Buka',
                                    };
                                @endphp
                                <div class="day rounded-lg py-2 px-1.5 min-h-[54px] text-[12px] border {{ $stClass }}" data-tgl="{{ $item['tanggal'] }}">
                                    <strong class="block text-[13px]">{{ \Carbon\Carbon::parse($item['tanggal'])->day }}</strong>
                                    <span>{{ $stText }}</span>
                                </div>
                            @endforeach
                        </div>
                        <div class="flex flex-wrap gap-3.5 items-center text-[12px] text-cokroMuted mt-3">
                            <span class="inline-flex items-center gap-1.5"><i class="w-3.5 h-3.5 rounded-[4px] inline-block border bg-[#c8f0d8] border-[#52b77b]"></i>Buka</span>
                            <span class="inline-flex items-center gap-1.5"><i class="w-3.5 h-3.5 rounded-[4px] inline-block border bg-[#f9caca] border-[#dc6868]"></i>Terisi</span>
                            <span class="inline-flex items-center gap-1.5"><i class="w-3.5 h-3.5 rounded-[4px] inline-block border bg-[#d4d7d9] border-[#989fa3]"></i>Tutup</span>
                            <span class="inline-flex items-center gap-1.5"><i class="w-3.5 h-3.5 rounded-[4px] inline-block border bg-[#fae39c] border-[#d4a32a]"></i>Rentang input yang akan ditutup</span>
                        </div>
                    </section>

                    <section class="bg-cokroCard rounded-[14px] p-5 shadow-[0_3px_14px_rgba(31,36,33,0.04)] mb-[18px] hidden" id="panelBulanPenuh">
                        <div class="flex justify-between items-center gap-2.5 mb-1 flex-wrap">
                            <h2 class="m-0 text-[17px] font-bold">Pilih rentang bulan • {{ $tahun }} — {{ $labelUnitPratinjau }}</h2>
                            <button type="button" id="btnResetBulan" class="py-1 px-2.5 border border-[#dcd6ca] rounded-lg bg-cokroCard text-cokroInk text-[12px] font-semibold cursor-pointer">Reset bulan</button>
                        </div>
                        <p class="text-[12px] text-cokroMuted m-0 mb-3">
                            Klik bulan awal lalu bulan akhir untuk memilih rentang bulan yang akan ditutup atau dibuka.
                            @if($isSemuaUnit)
                                Pratinjau status bulan mengacu pada {{ optional($previewRumah)->nama_rumah ?? 'unit pertama' }}, dan saat disimpan berlaku untuk semua unit.
                            @endif
                        </p>
                        <div class="grid grid-cols-3 gap-2.5 mt-3" id="monthsGrid">
                            @for($m = 1; $m <= 12; $m++)
                                @php
                                    $ym = sprintf('%04d-%02d', $tahun, $m);
                                    $stBulan = $statusBulanTahunan[$ym] ?? 'tersedia';
                                    $bulanClass = match($stBulan) {
                                        'terisi' => 'st-terisi',
                                        'diblokir', 'sebagian_tutup' => 'st-diblokir',
                                        default => 'st-tersedia',
                                    };
                                    $bulanSubLabel = match($stBulan) {
                                        'terisi' => 'Ada reservasi',
                                        'diblokir' => 'Tutup',
                                        'sebagian_tutup' => 'Sebagian tutup',
                                        default => 'Buka',
                                    };
                                @endphp
                                <button type="button" class="month-box py-3 px-2.5 text-center rounded-lg text-[13px] font-semibold cursor-pointer border {{ $bulanClass }}" data-ym="{{ $ym }}">
                                    <span class="block">{{ \Carbon\Carbon::createFromDate($tahun, $m, 1)->translatedFormat('F') }}</span>
                                    <span class="block text-[11px] font-normal mt-0.5 opacity-90">{{ $bulanSubLabel }}</span>
                                </button>
                            @endfor
                        </div>
                        <div class="flex flex-wrap gap-3.5 items-center text-[12px] text-cokroMuted mt-3">
                            <span class="inline-flex items-center gap-1.5"><i class="w-3.5 h-3.5 rounded-[4px] inline-block border bg-[#c8f0d8] border-[#52b77b]"></i>Buka</span>
                            <span class="inline-flex items-center gap-1.5"><i class="w-3.5 h-3.5 rounded-[4px] inline-block border bg-[#f9caca] border-[#dc6868]"></i>Terisi</span>
                            <span class="inline-flex items-center gap-1.5"><i class="w-3.5 h-3.5 rounded-[4px] inline-block border bg-[#d4d7d9] border-[#989fa3]"></i>Tutup</span>
                            <span class="inline-flex items-center gap-1.5"><i class="w-3.5 h-3.5 rounded-[4px] inline-block border bg-[#fae39c] border-[#d4a32a]"></i>Rentang bulan terpilih</span>
                        </div>
                    </section>
                </div>

                <section class="bg-cokroCard rounded-[14px] p-5 shadow-[0_3px_14px_rgba(31,36,33,0.04)] mb-[18px]">
                    <h2 class="m-0 mb-3.5 text-[17px] font-bold">Atur jadwal</h2>

                    <div class="grid grid-cols-2 gap-2.5 mb-3.5">
                        <button type="button" class="mode-btn active py-[9px] px-3 rounded-lg border border-[#d5d0c5] bg-cokroCard text-cokroInk text-[13px] font-semibold cursor-pointer" id="tabRentang">Rentang tanggal</button>
                        <button type="button" class="mode-btn py-[9px] px-3 rounded-lg border border-[#d5d0c5] bg-cokroCard text-cokroInk text-[13px] font-semibold cursor-pointer" id="tabBulan">Bulan penuh</button>
                    </div>

                    <form method="POST" action="{{ route('admin.kalender.blokir.simpan') }}" id="formBlokirAdmin">
                        @csrf
                        <input type="hidden" name="mode" id="modeInput" value="{{ old('mode', $selectedMode ?? 'rentang_tanggal') }}">
                        <input type="hidden" name="status_ketersediaan" id="statusKetersediaanInput" value="{{ old('status_ketersediaan', 'tutup') }}">

                        <div class="mb-3">
                            <label for="blokir_id_rumah" class="block text-[12px] font-semibold mb-[5px]">Unit penginapan</label>
                            <select name="id_rumah" id="blokir_id_rumah" class="w-full min-w-0 py-[9px] px-2.5 rounded-lg border border-[#e6e1d6] bg-cokroInput text-[13px] text-cokroInk">
                                <option value="">Semua unit</option>
                                @foreach($rumahList as $rumah)
                                    <option value="{{ $rumah->id_rumah }}" {{ (string) old('id_rumah', $selectedRumahId) === (string) $rumah->id_rumah ? 'selected' : '' }}>
                                        {{ $rumah->nama_rumah }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div id="fieldsRentang">
                            <div class="grid grid-cols-[minmax(0,1fr)_minmax(0,1fr)] gap-3.5 mb-3">
                                <div class="min-w-0">
                                    <label for="tanggal_mulai" class="block text-[12px] font-semibold mb-[5px]">Tanggal mulai</label>
                                    <input type="date" name="tanggal_mulai" id="tanggal_mulai" value="{{ old('tanggal_mulai') }}" class="w-full min-w-0 py-[9px] px-2.5 rounded-lg border border-[#e6e1d6] bg-cokroInput text-[13px] text-cokroInk">
                                </div>
                                <div class="min-w-0">
                                    <label for="tanggal_selesai" class="block text-[12px] font-semibold mb-[5px]">Tanggal akhir</label>
                                    <input type="date" name="tanggal_selesai" id="tanggal_selesai" value="{{ old('tanggal_selesai') }}" class="w-full min-w-0 py-[9px] px-2.5 rounded-lg border border-[#e6e1d6] bg-cokroInput text-[13px] text-cokroInk">
                                </div>
                            </div>
                        </div>

                        <div id="fieldsBulan" class="hidden">
                            <div class="grid grid-cols-[minmax(0,1fr)_minmax(0,1fr)] gap-3.5 mb-3">
                                <div class="min-w-0">
                                    <label for="bulan_mulai" class="block text-[12px] font-semibold mb-[5px]">Bulan mulai</label>
                                    <input type="month" name="bulan_mulai" id="bulan_mulai" value="{{ old('bulan_mulai') }}" class="w-full min-w-0 py-[9px] px-2.5 rounded-lg border border-[#e6e1d6] bg-cokroInput text-[13px] text-cokroInk">
                                </div>
                                <div class="min-w-0">
                                    <label for="bulan_akhir" class="block text-[12px] font-semibold mb-[5px]">Bulan akhir</label>
                                    <input type="month" name="bulan_akhir" id="bulan_akhir" value="{{ old('bulan_akhir') }}" class="w-full min-w-0 py-[9px] px-2.5 rounded-lg border border-[#e6e1d6] bg-cokroInput text-[13px] text-cokroInk">
                                </div>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="block text-[12px] font-semibold mb-[5px]">Status ketersediaan</label>
                            <div class="grid grid-cols-2 gap-2.5 mb-0">
                                <button type="button" class="mode-btn {{ old('status_ketersediaan', 'tutup') === 'buka' ? 'active' : '' }} py-[9px] px-3 rounded-lg border border-[#d5d0c5] bg-cokroCard text-cokroInk text-[13px] font-semibold cursor-pointer" id="btnBukaCheckin">Buka check-in</button>
                                <button type="button" class="mode-btn {{ old('status_ketersediaan', 'tutup') !== 'buka' ? 'active' : '' }} py-[9px] px-3 rounded-lg border border-[#d5d0c5] bg-cokroCard text-cokroInk text-[13px] font-semibold cursor-pointer" id="btnTutupLibur">Tutup / libur</button>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="alasan_blokir" class="block text-[12px] font-semibold mb-[5px]">Alasan / catatan internal</label>
                            <textarea name="alasan_blokir" id="alasan_blokir" rows="2" placeholder="Contoh: Pemeliharaan rutin penginapan" required class="w-full min-w-0 py-[9px] px-2.5 rounded-lg border border-[#e6e1d6] bg-cokroInput text-[13px] text-cokroInk">{{ old('alasan_blokir') }}</textarea>
                        </div>

                        <p class="text-[12px] text-cokroMuted mt-1 mb-3 leading-[1.45]" id="catatanPratinjauForm">
                            Pratinjau: rentang terpilih akan ditutup. Reservasi lunas tidak dibatalkan otomatis.
                        </p>

                        <button type="submit" class="w-full py-[11px] px-3.5 border-0 rounded-lg bg-cokroForest text-white text-[13px] font-semibold cursor-pointer">Simpan pengaturan</button>
                    </form>
                </section>
            </div>

            <section class="bg-cokroCard rounded-[14px] p-5 shadow-[0_3px_14px_rgba(31,36,33,0.04)] mb-[18px]">
                <h2 class="m-0 mb-2.5 text-[16px] font-bold">Aturan aktif</h2>
                <div class="overflow-x-auto">
                    <table class="w-full border-collapse text-[13px]">
                        <thead>
                            <tr>
                                <th class="p-2 border-b border-[#f0ece2] text-left">Periode</th>
                                <th class="p-2 border-b border-[#f0ece2] text-left">Unit</th>
                                <th class="p-2 border-b border-[#f0ece2] text-left">Alasan</th>
                                <th class="p-2 border-b border-[#f0ece2] text-left">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($aturanAktif as $blokir)
                                <tr>
                                    <td class="p-2 border-b border-[#f0ece2]"><strong>{{ $blokir->tanggal_mulai }} s.d. {{ $blokir->tanggal_selesai }}</strong></td>
                                    <td class="p-2 border-b border-[#f0ece2]">{{ optional($blokir->rumah)->nama_rumah ?? 'Semua unit' }}</td>
                                    <td class="p-2 border-b border-[#f0ece2]">{{ $blokir->alasan_blokir }}</td>
                                    <td class="p-2 border-b border-[#f0ece2]">
                                        <div class="flex gap-1.5 items-center">
                                            <button
                                                type="button"
                                                class="btn-ubah-aturan py-1.5 px-2.5 border border-[#d5d0c5] rounded-[6px] bg-cokroCard text-cokroInk text-[12px] font-semibold cursor-pointer"
                                                data-id-rumah="{{ $blokir->id_rumah }}"
                                                data-mulai="{{ $blokir->tanggal_mulai }}"
                                                data-selesai="{{ $blokir->tanggal_selesai }}"
                                                data-alasan="{{ $blokir->alasan_blokir }}"
                                            >Ubah</button>
                                            <form method="POST" action="{{ route('admin.kalender.blokir.hapus', $blokir->id_blokir) }}" onsubmit="return confirm('Hapus aturan blokir ini?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="py-1.5 px-2.5 border-0 rounded-[6px] bg-[#b83232] text-white text-[12px] cursor-pointer">Hapus</button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="4" class="p-2 border-b border-[#f0ece2]">Belum ada aturan blokir jadwal aktif.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </section>
        </main>
    </div>

    <script>
    const modeInput = document.getElementById('modeInput');
    const statusKetersediaanInput = document.getElementById('statusKetersediaanInput');
    const tabRentang = document.getElementById('tabRentang');
    const tabBulan = document.getElementById('tabBulan');
    const panelRentang = document.getElementById('panelRentang');
    const panelBulanPenuh = document.getElementById('panelBulanPenuh');
    const fieldsRentang = document.getElementById('fieldsRentang');
    const fieldsBulan = document.getElementById('fieldsBulan');
    const blokirRumahSelect = document.getElementById('blokir_id_rumah');
    const btnBukaCheckin = document.getElementById('btnBukaCheckin');
    const btnTutupLibur = document.getElementById('btnTutupLibur');
    const catatanPratinjauForm = document.getElementById('catatanPratinjauForm');
    const bulanMulaiInput = document.getElementById('bulan_mulai');
    const bulanAkhirInput = document.getElementById('bulan_akhir');
    const btnResetBulan = document.getElementById('btnResetBulan');

    function applyStatusKetersediaan(status) {
        const val = status === 'buka' ? 'buka' : 'tutup';
        if (statusKetersediaanInput) {
            statusKetersediaanInput.value = val;
        }
        if (btnBukaCheckin && btnTutupLibur) {
            btnBukaCheckin.classList.toggle('active', val === 'buka');
            btnTutupLibur.classList.toggle('active', val === 'tutup');
        }
        updateCatatanPratinjau();
    }

    function applyMode(mode) {
        modeInput.value = mode;
        const isBulan = mode === 'bulan_penuh';
        tabBulan.classList.toggle('active', isBulan);
        tabRentang.classList.toggle('active', !isBulan);
        panelBulanPenuh.classList.toggle('hidden', !isBulan);
        panelRentang.classList.toggle('hidden', isBulan);
        fieldsBulan.classList.toggle('hidden', !isBulan);
        fieldsRentang.classList.toggle('hidden', isBulan);
        updateCatatanPratinjau();
    }

    function updateCatatanPratinjau() {
        if (!catatanPratinjauForm) return;
        const isBulan = modeInput.value === 'bulan_penuh';
        const isBuka = statusKetersediaanInput && statusKetersediaanInput.value === 'buka';
        const labelRentang = isBulan
            ? ((bulanMulaiInput.value && bulanAkhirInput.value)
                ? `${bulanMulaiInput.value} s.d. ${bulanAkhirInput.value}`
                : 'bulan terpilih')
            : ((document.getElementById('tanggal_mulai').value && document.getElementById('tanggal_selesai').value)
                ? `${document.getElementById('tanggal_mulai').value} s.d. ${document.getElementById('tanggal_selesai').value}`
                : 'rentang terpilih');

        catatanPratinjauForm.textContent = isBuka
            ? `Pratinjau: ${labelRentang} akan dibuka kembali (blokir jadwal dihapus/dipotong).`
            : `Pratinjau: ${labelRentang} akan ditutup. Reservasi lunas tidak dibatalkan otomatis.`;
    }

    function highlightRentangPreview() {
        const start = document.getElementById('tanggal_mulai').value;
        const end = document.getElementById('tanggal_selesai').value;
        const isBuka = statusKetersediaanInput && statusKetersediaanInput.value === 'buka';
        document.querySelectorAll('#panelRentang .day').forEach(el => {
            el.classList.remove('st-pratinjau');
            const t = el.dataset.tgl;
            if (!isBuka && start && end && t >= start && t <= end) {
                el.classList.add('st-pratinjau');
            }
        });
        updateCatatanPratinjau();
    }

    function highlightBulanPreview() {
        const bStart = bulanMulaiInput.value;
        const bEnd = bulanAkhirInput.value;
        document.querySelectorAll('#monthsGrid .month-box').forEach(box => {
            const ym = box.dataset.ym;
            box.classList.toggle('active-range', Boolean(bStart && bEnd && ym >= bStart && ym <= bEnd));
        });
        updateCatatanPratinjau();
    }

    document.querySelectorAll('#monthsGrid .month-box').forEach(box => {
        box.addEventListener('click', () => {
            const ym = box.dataset.ym;
            if (!bulanMulaiInput.value || (bulanMulaiInput.value && bulanAkhirInput.value)) {
                bulanMulaiInput.value = ym;
                bulanAkhirInput.value = ym;
            } else if (ym < bulanMulaiInput.value) {
                bulanAkhirInput.value = bulanMulaiInput.value;
                bulanMulaiInput.value = ym;
            } else {
                bulanAkhirInput.value = ym;
            }
            highlightBulanPreview();
        });
    });

    if (btnResetBulan) {
        btnResetBulan.addEventListener('click', () => {
            bulanMulaiInput.value = '';
            bulanAkhirInput.value = '';
            highlightBulanPreview();
        });
    }

    if (btnBukaCheckin && btnTutupLibur) {
        btnBukaCheckin.addEventListener('click', () => {
            applyStatusKetersediaan('buka');
            highlightRentangPreview();
        });
        btnTutupLibur.addEventListener('click', () => {
            applyStatusKetersediaan('tutup');
            highlightRentangPreview();
        });
    }

    document.querySelectorAll('.btn-ubah-aturan').forEach(btn => {
        btn.addEventListener('click', () => {
            applyMode('rentang_tanggal');
            applyStatusKetersediaan('tutup');
            if (blokirRumahSelect && btn.dataset.idRumah) {
                blokirRumahSelect.value = btn.dataset.idRumah;
            }
            document.getElementById('tanggal_mulai').value = btn.dataset.mulai || '';
            document.getElementById('tanggal_selesai').value = btn.dataset.selesai || '';
            document.getElementById('alasan_blokir').value = btn.dataset.alasan || '';
            highlightRentangPreview();
            document.getElementById('formBlokirAdmin').scrollIntoView({ behavior: 'smooth', block: 'center' });
        });
    });

    if (blokirRumahSelect) {
        blokirRumahSelect.addEventListener('change', () => {
            const url = new URL(window.location.href);
            if (blokirRumahSelect.value) {
                url.searchParams.set('id_rumah', blokirRumahSelect.value);
            } else {
                url.searchParams.delete('id_rumah');
            }
            if (modeInput && modeInput.value) {
                url.searchParams.set('mode', modeInput.value);
            }
            window.location.href = url.toString();
        });
    }

    tabRentang.addEventListener('click', () => applyMode('rentang_tanggal'));
    tabBulan.addEventListener('click', () => applyMode('bulan_penuh'));
    document.getElementById('tanggal_mulai').addEventListener('change', highlightRentangPreview);
    document.getElementById('tanggal_selesai').addEventListener('change', highlightRentangPreview);
    bulanMulaiInput.addEventListener('change', highlightBulanPreview);
    bulanAkhirInput.addEventListener('change', highlightBulanPreview);

    applyMode(modeInput.value || 'rentang_tanggal');
    applyStatusKetersediaan(statusKetersediaanInput ? statusKetersediaanInput.value : 'tutup');
    highlightRentangPreview();
    highlightBulanPreview();
    </script>
</body>
</html>