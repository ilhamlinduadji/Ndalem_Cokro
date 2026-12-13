<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ndalem Cokro — Kalender & Reservasi</title>
    <style>
        :root {
            --bg-page: #f5f1e8;
            --bg-card: #ffffff;
            --bg-soft: #f3efe6;
            --ink-main: #1f2421;
            --ink-muted: #6b726e;
            --forest: #24332b;
            --forest-hover: #1a2620;
            --gold: #b89448;
            --avail-bg: #e7f6ed;
            --avail-bd: #88cfa6;
            --avail-tx: #1f7a46;
            --booked-bg: #fae6e6;
            --booked-bd: #e59a9a;
            --booked-tx: #b83232;
            --blocked-bg: #eceeed;
            --blocked-bd: #c6cac8;
            --blocked-tx: #4b524e;
            --pick-bg: #fbf1d6;
            --pick-bd: #dfb85c;
            --border: #e5e0d5;
        }
        * { box-sizing: border-box; }
        body {
            margin: 0;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: var(--bg-page);
            color: var(--ink-main);
        }
        .topbar {
            background: #ffffff;
            border-bottom: 1px solid var(--border);
            padding: 16px 36px;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }
        .brand { font-size: 20px; font-weight: 700; color: var(--ink-main); text-decoration: none; }
        .btn-outline {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 8px 14px;
            border: 1px solid #d5d0c5;
            border-radius: 8px;
            background: #fff;
            color: var(--ink-main);
            text-decoration: none;
            font-size: 13px;
            font-weight: 600;
        }
        .wrap { max-width: 1180px; margin: 28px auto; padding: 0 24px 40px; }
        .page-title { font-size: 28px; font-weight: 700; margin: 0 0 18px; }
        .toolbar {
            display: flex;
            flex-wrap: wrap;
            gap: 12px;
            align-items: center;
            margin-bottom: 18px;
        }
        .toolbar select, .toolbar input {
            padding: 9px 12px;
            border-radius: 8px;
            border: 1px solid #dcd6ca;
            background: #fff;
            font-size: 13px;
            color: var(--ink-main);
        }
        .layout-2col {
            display: grid;
            grid-template-columns: 1.35fr 0.85fr;
            gap: 24px;
            align-items: start;
        }
        @media (max-width: 900px) {
            .layout-2col { grid-template-columns: 1fr; }
        }
        .card {
            background: var(--bg-card);
            border-radius: 16px;
            padding: 24px;
            box-shadow: 0 4px 18px rgba(31, 36, 33, 0.04);
            border: 1px solid rgba(229, 224, 213, 0.7);
        }
        .card h2 { font-size: 19px; margin: 0 0 16px; font-weight: 700; }
        .cal-head {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 14px;
            gap: 10px;
            flex-wrap: wrap;
        }
        .cal-title { font-size: 18px; font-weight: 700; margin: 0; }
        .legend { display: flex; flex-wrap: wrap; gap: 14px; font-size: 12px; color: var(--ink-muted); margin-bottom: 14px; }
        .dot { display: inline-block; width: 10px; height: 10px; border-radius: 50%; margin-right: 5px; vertical-align: middle; }
        .dow {
            display: grid;
            grid-template-columns: repeat(7, 1fr);
            gap: 8px;
            text-align: center;
            font-size: 12px;
            color: var(--ink-muted);
            font-weight: 600;
            margin-bottom: 8px;
        }
        .days-grid {
            display: grid;
            grid-template-columns: repeat(7, 1fr);
            gap: 8px;
        }
        .day-cell {
            border-radius: 10px;
            padding: 10px 8px;
            min-height: 68px;
            border: 1px solid transparent;
            text-align: left;
            cursor: pointer;
            transition: transform 0.12s ease;
            font-family: inherit;
        }
        .day-cell:hover:not(:disabled) { transform: translateY(-1px); }
        .day-cell:disabled { cursor: not-allowed; opacity: 0.92; }
        .day-num { display: block; font-size: 14px; font-weight: 700; }
        .day-st { display: block; font-size: 11px; margin-top: 4px; font-weight: 600; }
        .st-tersedia { background: var(--avail-bg); border-color: var(--avail-bd); color: var(--avail-tx); }
        .st-terisi { background: var(--booked-bg); border-color: var(--booked-bd); color: var(--booked-tx); }
        .st-diblokir { background: var(--blocked-bg); border-color: var(--blocked-bd); color: var(--blocked-tx); }
        .st-dipilih { background: var(--pick-bg); border-color: var(--pick-bd); color: #7a5812; }
        .form-group { margin-bottom: 14px; }
        .form-group label { display: block; font-size: 13px; font-weight: 600; margin-bottom: 6px; }
        .form-group input, .form-group select {
            width: 100%;
            padding: 10px 12px;
            border-radius: 8px;
            border: 1px solid #e6e1d6;
            background: #f4f1ea;
            font-size: 14px;
            color: var(--ink-main);
        }
        .btn-submit {
            width: 100%;
            padding: 13px 16px;
            border: none;
            border-radius: 8px;
            background: var(--forest);
            color: #fff;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            margin-top: 6px;
        }
        .btn-submit:hover { background: var(--forest-hover); }
        .alert-err { background: #fdecec; color: #991b1b; padding: 12px; border-radius: 8px; margin-bottom: 14px; font-size: 13px; }
        .alert-info { background: #f3efe6; color: #3b423e; padding: 10px 12px; border-radius: 8px; margin-bottom: 14px; font-size: 12px; }
        .summary-box { background: #faf8f3; border: 1px solid var(--border); border-radius: 10px; padding: 12px; margin-bottom: 12px; font-size: 13px; }
        .status-msg { font-size: 12px; margin-top: 6px; min-height: 18px; }
    </style>
</head>
<body>
<header class="topbar">
    <a href="{{ url('/') }}" class="brand">Ndalem Cokro</a>
    <a href="{{ url('/') }}" class="btn-outline">← Kembali ke Beranda</a>
</header>

<main class="wrap">
    <h1 class="page-title">Pilih Tanggal & Isi Form Reservasi Tamu</h1>

    <form method="GET" action="{{ route('kalender.publik') }}" class="toolbar" id="filterKalenderForm">
        <select name="id_rumah" id="filter_rumah">
            @foreach($rumahList as $rumah)
                <option value="{{ $rumah->id_rumah }}" {{ optional($selectedRumah)->id_rumah == $rumah->id_rumah ? 'selected' : '' }}>
                    {{ $rumah->nama_rumah }} (Maks. {{ $rumah->kapasitas_tamu }} tamu · Rp {{ number_format($rumah->harga_per_malam, 0, ',', '.') }}/malam)
                </option>
            @endforeach
        </select>

        <select name="bulan" id="filter_bulan">
            @for($m = 1; $m <= 12; $m++)
                <option value="{{ $m }}" {{ (int) $bulan === $m ? 'selected' : '' }}>
                    {{ \Carbon\Carbon::createFromDate(null, $m, 1)->translatedFormat('F') }}
                </option>
            @endfor
        </select>

        <input type="number" name="tahun" id="filter_tahun" value="{{ $tahun }}" min="2020" max="2100" style="width: 96px;">
        <button type="submit" class="btn-outline">Muat Kalender</button>
    </form>

    <div class="layout-2col">
        <section class="card">
            <div class="cal-head">
                <h2 class="cal-title" id="labelKalender">Kalender Ketersediaan Rumah ({{ $labelBulan }})</h2>
            </div>

            <div class="legend">
                <span><i class="dot" style="background:#279b59;"></i>Tersedia (klik untuk pilih tanggal)</span>
                <span><i class="dot" style="background:#d14343;"></i>Terisi</span>
                <span><i class="dot" style="background:#757d78;"></i>Diblokir</span>
                <span><i class="dot" style="background:#d4a73c;"></i>Rentang dipilih</span>
            </div>

            <div class="dow">
                <div>Sen</div><div>Sel</div><div>Rab</div><div>Kam</div><div>Jum</div><div>Sab</div><div>Min</div>
            </div>

            <div class="days-grid" id="kalenderGrid">
                @forelse($kalender as $item)
                    @php
                        $tglCarbon = \Carbon\Carbon::parse($item['tanggal']);
                        $labelStatus = match($item['status']) {
                            'terisi' => 'Terisi',
                            'diblokir' => 'Diblokir',
                            default => 'Tersedia',
                        };
                        $kelasStatus = match($item['status']) {
                            'terisi' => 'st-terisi',
                            'diblokir' => 'st-diblokir',
                            default => 'st-tersedia',
                        };
                    @endphp
                    <button
                        type="button"
                        class="day-cell {{ $kelasStatus }}"
                        data-tanggal="{{ $item['tanggal'] }}"
                        data-status="{{ $item['status'] }}"
                        {{ $item['status'] !== 'tersedia' ? 'disabled' : '' }}
                        title="{{ $item['keterangan'] ?? $labelStatus }}"
                    >
                        <span class="day-num">{{ $tglCarbon->day }}</span>
                        <span class="day-st">{{ $labelStatus }}</span>
                    </button>
                @empty
                    <p style="grid-column: 1 / -1;">Belum ada unit rumah aktif.</p>
                @endforelse
            </div>
        </section>

        <section class="card">
            <h2>Data Reservasi Tamu</h2>

            @if(session('info'))
                <div class="alert-info">{{ session('info') }}</div>
            @endif

            @unless(Auth::guard('penyewa')->check())
                <div class="alert-info">
                    Anda dapat memeriksa jadwal tanpa login. Login Google akan diminta saat melanjutkan pemesanan.
                </div>
            @endunless

            @if($errors->any())
                <div class="alert-err">
                    <ul style="margin:0; padding-left:18px;">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('reservasi.store') }}" id="formReservasiPublik">
                @csrf

                <div class="form-group">
                    <label for="res_id_rumah">Unit Rumah</label>
                    <select name="id_rumah" id="res_id_rumah" required>
                        @foreach($rumahList as $rumah)
                            <option
                                value="{{ $rumah->id_rumah }}"
                                data-harga="{{ (float) $rumah->harga_per_malam }}"
                                data-kapasitas="{{ (int) $rumah->kapasitas_tamu }}"
                                {{ optional($selectedRumah)->id_rumah == $rumah->id_rumah ? 'selected' : '' }}
                            >
                                {{ $rumah->nama_rumah }} — Rp {{ number_format($rumah->harga_per_malam, 0, ',', '.') }}/malam
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="form-group">
                    <label for="tanggal_ci">Tanggal Check-In</label>
                    <input type="date" name="tanggal_ci" id="tanggal_ci" value="{{ old('tanggal_ci') }}" required>
                </div>

                <div class="form-group">
                    <label for="tanggal_co">Tanggal Check-Out</label>
                    <input type="date" name="tanggal_co" id="tanggal_co" value="{{ old('tanggal_co') }}" required>
                    <div class="status-msg" id="pesanCekRentang"></div>
                </div>

                <div class="form-group">
                    <label for="jumlah_tamu">Jumlah Tamu</label>
                    <input type="number" name="jumlah_tamu" id="jumlah_tamu" min="1" value="{{ old('jumlah_tamu', 1) }}" required>
                    <small id="catatanKapasitas" style="color: var(--ink-muted);"></small>
                </div>

                <div class="form-group">
                    <label for="kode_diskon">Kode Diskon (Opsional)</label>
                    <input type="text" name="kode_diskon" id="kode_diskon" value="{{ old('kode_diskon') }}" placeholder="Contoh: MEMBER10">
                </div>

                <div class="summary-box">
                    <div>Durasi: <strong id="ringkasMalam">0 malam</strong></div>
                    <div>Estimasi Tarif Dasar: <strong id="ringkasHarga">Rp 0</strong></div>
                </div>

                <button type="submit" class="btn-submit">Pilih metode pembayaran →</button>
            </form>
        </section>
    </div>
</main>

<script>
const ciInput = document.getElementById('tanggal_ci');
const coInput = document.getElementById('tanggal_co');
const rumahSelect = document.getElementById('res_id_rumah');
const filterRumah = document.getElementById('filter_rumah');

function syncRumahSelect(fromFilter) {
    if (fromFilter) {
        rumahSelect.value = filterRumah.value;
    } else if (filterRumah) {
        filterRumah.value = rumahSelect.value;
    }
    updateRingkasan();
    cekRentangRealTime();
}

function updateRingkasan() {
    const opt = rumahSelect.options[rumahSelect.selectedIndex];
    const harga = opt ? parseFloat(opt.dataset.harga || 0) : 0;
    const kap = opt ? parseInt(opt.dataset.kapasitas || 0, 10) : 0;
    document.getElementById('catatanKapasitas').textContent = kap ? `Kapasitas maksimal: ${kap} tamu` : '';

    let malam = 0;
    if (ciInput.value && coInput.value) {
        const d1 = new Date(ciInput.value + 'T00:00:00');
        const d2 = new Date(coInput.value + 'T00:00:00');
        const diff = Math.round((d2 - d1) / (1000 * 60 * 60 * 24));
        if (diff > 0) malam = diff;
    }

    document.getElementById('ringkasMalam').textContent = `${malam} malam`;
    document.getElementById('ringkasHarga').textContent = `Rp ${(malam * harga).toLocaleString('id-ID')}`;
    warnaiRentangDipilih();
}

function warnaiRentangDipilih() {
    document.querySelectorAll('.day-cell').forEach(btn => btn.classList.remove('st-dipilih'));
    if (!ciInput.value || !coInput.value) return;

    document.querySelectorAll('.day-cell').forEach(btn => {
        const tgl = btn.dataset.tanggal;
        if (tgl >= ciInput.value && tgl < coInput.value && btn.dataset.status === 'tersedia') {
            btn.classList.add('st-dipilih');
        }
    });
}

async function cekRentangRealTime() {
    const el = document.getElementById('pesanCekRentang');
    if (!ciInput.value || !coInput.value || coInput.value <= ciInput.value) {
        el.textContent = '';
        return;
    }

    const params = new URLSearchParams({
        id_rumah: rumahSelect.value,
        tanggal_ci: ciInput.value,
        tanggal_co: coInput.value,
    });

    const res = await fetch(`{{ route('kalender.json') }}?${params.toString()}`);
    if (!res.ok) return;
    const data = await res.json();

    if (data.cek_rentang && data.cek_rentang.tersedia) {
        el.style.color = '#1f7a46';
        el.textContent = 'Tanggal tersedia untuk dipesan.';
    } else {
        el.style.color = '#b83232';
        el.textContent = 'Tanggal bentrok dengan jadwal terisi atau diblokir.';
    }
}

document.querySelectorAll('.day-cell[data-status="tersedia"]').forEach(btn => {
    btn.addEventListener('click', () => {
        const tgl = btn.dataset.tanggal;
        if (!ciInput.value || (ciInput.value && coInput.value)) {
            ciInput.value = tgl;
            coInput.value = '';
        } else if (tgl > ciInput.value) {
            coInput.value = tgl;
        } else {
            ciInput.value = tgl;
            coInput.value = '';
        }
        updateRingkasan();
        cekRentangRealTime();
    });
});

if (filterRumah) {
    filterRumah.addEventListener('change', () => syncRumahSelect(true));
}
rumahSelect.addEventListener('change', () => syncRumahSelect(false));
ciInput.addEventListener('change', () => { updateRingkasan(); cekRentangRealTime(); });
coInput.addEventListener('change', () => { updateRingkasan(); cekRentangRealTime(); });
updateRingkasan();
</script>
</body>
</html>