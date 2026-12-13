<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Kalender — Ndalem Cokro Admin</title>
    <style>
        :root {
            --sidebar-bg: #23332b;
            --sidebar-active: #b89448;
            --bg-page: #f5f1e8;
            --bg-card: #ffffff;
            --bg-input: #f4f1ea;
            --ink-main: #1f2421;
            --ink-muted: #6b726e;
            --forest: #24332b;
            --border: #e5e0d5;
            --avail-bg: #e7f6ed;
            --avail-tx: #1f7a46;
            --booked-bg: #fae6e6;
            --booked-tx: #b83232;
            --blocked-bg: #eceeed;
            --blocked-tx: #4b524e;
            --pick-bg: #fbf1d6;
            --pick-tx: #7a5812;
        }
        * { box-sizing: border-box; }
        body { margin: 0; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background: var(--bg-page); color: var(--ink-main); display: flex; min-height: 100vh; }
        .sidebar { width: 220px; background: var(--sidebar-bg); color: #fff; padding: 24px 14px; flex-shrink: 0; }
        .sidebar-title { font-size: 15px; font-weight: 700; letter-spacing: 0.4px; margin: 0; }
        .sidebar-sub { font-size: 11px; color: #c7b27c; margin: 4px 0 24px; }
        .nav-item { display: block; padding: 10px 14px; border-radius: 8px; color: #e2e7e4; text-decoration: none; font-size: 13px; margin-bottom: 6px; }
        .nav-item.active { background: var(--sidebar-active); color: #fff; font-weight: 600; }
        .main-area { flex: 1; display: flex; flex-direction: column; min-width: 0; }
        .topbar { background: #fff; border-bottom: 1px solid var(--border); padding: 14px 28px; display: flex; justify-content: space-between; align-items: center; }
        .topbar-title { font-size: 16px; font-weight: 700; }
        .topbar-user { font-size: 13px; color: var(--ink-muted); }
        .content { padding: 24px 28px 40px; max-width: 1200px; }
        .heading { font-size: 24px; font-weight: 700; margin: 0 0 4px; }
        .subheading { font-size: 13px; color: var(--ink-muted); margin: 0 0 20px; }
        .grid-2 { display: grid; grid-template-columns: 1.25fr 0.95fr; gap: 20px; align-items: start; }
        @media (max-width: 920px) { .grid-2 { grid-template-columns: 1fr; } }
        .card { background: var(--bg-card); border-radius: 14px; padding: 20px; box-shadow: 0 3px 14px rgba(31, 36, 33, 0.04); margin-bottom: 18px; }
        .cal-nav { display: flex; justify-content: space-between; align-items: center; gap: 10px; margin-bottom: 14px; flex-wrap: wrap; }
        .btn-soft { padding: 7px 12px; border: 1px solid #dcd6ca; border-radius: 8px; background: #fff; color: var(--ink-main); font-size: 12px; font-weight: 600; cursor: pointer; text-decoration: none; }
        .dow { display: grid; grid-template-columns: repeat(7, 1fr); gap: 6px; text-align: center; font-size: 11px; color: var(--ink-muted); margin-bottom: 6px; font-weight: 600; }
        .days { display: grid; grid-template-columns: repeat(7, 1fr); gap: 6px; }
        .day { border-radius: 8px; padding: 8px 6px; min-height: 54px; font-size: 12px; }
        .day strong { display: block; font-size: 13px; }
        .st-tersedia { background: var(--avail-bg); color: var(--avail-tx); }
        .st-terisi { background: var(--booked-bg); color: var(--booked-tx); }
        .st-diblokir { background: var(--blocked-bg); color: var(--blocked-tx); }
        .st-pratinjau { background: var(--pick-bg); color: var(--pick-tx); }
        .months-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 10px; margin-top: 12px; }
        .month-box { padding: 14px 10px; text-align: center; border-radius: 8px; background: #f5f2eb; font-size: 13px; font-weight: 600; cursor: pointer; border: 1px solid transparent; }
        .month-box.active-range { background: var(--pick-bg); border-color: #dfb85c; color: var(--pick-tx); }
        .mode-tabs { display: grid; grid-template-columns: 1fr 1fr; gap: 10px; margin-bottom: 14px; }
        .mode-btn { padding: 9px 12px; border-radius: 8px; border: 1px solid #d5d0c5; background: #fff; color: var(--ink-main); font-size: 13px; font-weight: 600; cursor: pointer; }
        .mode-btn.active { background: var(--forest); color: #fff; border-color: var(--forest); }
        .fg { margin-bottom: 12px; }
        .fg label { display: block; font-size: 12px; font-weight: 600; margin-bottom: 5px; }
        .fg input, .fg select, .fg textarea { width: 100%; padding: 9px 11px; border-radius: 8px; border: 1px solid #e6e1d6; background: var(--bg-input); font-size: 13px; color: var(--ink-main); }
        .row-2 { display: grid; grid-template-columns: 1fr 1fr; gap: 10px; }
        .btn-save { width: 100%; padding: 11px 14px; border: none; border-radius: 8px; background: var(--forest); color: #fff; font-size: 13px; font-weight: 600; cursor: pointer; }
        .btn-del { padding: 6px 10px; border: none; border-radius: 6px; background: #b83232; color: #fff; font-size: 12px; cursor: pointer; }
        .alert-ok { background: var(--avail-bg); color: var(--avail-tx); padding: 10px 14px; border-radius: 8px; margin-bottom: 14px; font-size: 13px; }
        .alert-err { background: var(--booked-bg); color: var(--booked-tx); padding: 10px 14px; border-radius: 8px; margin-bottom: 14px; font-size: 13px; }
        table { width: 100%; border-collapse: collapse; font-size: 13px; }
        th, td { padding: 8px; border-bottom: 1px solid #f0ece2; text-align: left; }
    </style>
</head>
<body>
<aside class="sidebar">
    <p class="sidebar-title">ADMIN PANEL</p>
    <p class="sidebar-sub">Ndalem Cokro System</p>
    <a href="{{ url('/admin/dashboard') }}" class="nav-item">Dashboard Utama</a>
    <a href="{{ route('admin.kalender.index') }}" class="nav-item active">Kelola Kalender</a>
    <a href="{{ url('/admin/pemesanan') }}" class="nav-item">Kelola Reservasi</a>
    <a href="{{ url('/admin/kelola-web') }}" class="nav-item">Informasi Website</a>
    <a href="{{ url('/admin/midtrans') }}" class="nav-item">Log Midtrans</a>
</aside>

<div class="main-area">
    <header class="topbar">
        <span class="topbar-title">Kelola Kalender</span>
        <span class="topbar-user">Selamat Datang, Admin Cokro</span>
    </header>

    <main class="content">
        <h1 class="heading">Atur ketersediaan & hari libur</h1>
        <p class="subheading">Buka check-in atau tutup pemesanan per rentang tanggal maupun bulan.</p>

        @if(session('success'))
            <div class="alert-ok">{{ session('success') }}</div>
        @endif

        @if($errors->any())
            <div class="alert-err">
                <ul style="margin:0; padding-left:18px;">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="grid-2">
            <section class="card" id="panelRentang">
                @php
                    $prevPeriode = \Carbon\Carbon::createFromDate($tahun, $bulan, 1)->subMonth();
                    $nextPeriode = \Carbon\Carbon::createFromDate($tahun, $bulan, 1)->addMonth();
                @endphp
                <div class="cal-nav">
                    <h2 style="margin:0; font-size:17px;">{{ $labelBulan }} — {{ optional($previewRumah)->nama_rumah ?? 'Semua Unit' }}</h2>
                    <div style="display:flex; gap:8px;">
                        <a href="{{ route('admin.kalender.index', ['id_rumah' => $selectedRumahId, 'tahun' => $prevPeriode->year, 'bulan' => $prevPeriode->month]) }}" class="btn-soft">Bulan sebelumnya</a>
                        <a href="{{ route('admin.kalender.index', ['id_rumah' => $selectedRumahId, 'tahun' => $nextPeriode->year, 'bulan' => $nextPeriode->month]) }}" class="btn-soft">Bulan berikutnya</a>
                    </div>
                </div>

                <div class="dow"><div>Sen</div><div>Sel</div><div>Rab</div><div>Kam</div><div>Jum</div><div>Sab</div><div>Min</div></div>
                <div class="days">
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
                        <div class="day {{ $stClass }}" data-tgl="{{ $item['tanggal'] }}">
                            <strong>{{ \Carbon\Carbon::parse($item['tanggal'])->day }}</strong>
                            <span>{{ $stText }}</span>
                        </div>
                    @endforeach
                </div>
                <p style="font-size:11px; color:var(--ink-muted); margin-top:12px; margin-bottom:0;">
                    Hijau: buka · Merah: terisi · Abu-abu: tertutup · Emas: rentang input yang akan ditutup
                </p>
            </section>

            <section class="card" id="panelBulanPenuh" style="display:none;">
                <h2 style="margin:0 0 4px; font-size:17px;">Pilih rentang bulan • {{ $tahun }}</h2>
                <p style="font-size:12px; color:var(--ink-muted); margin:0 0 12px;">Tutup atau buka seluruh tanggal pada bulan terpilih.</p>
                <div class="months-grid" id="monthsGrid">
                    @for($m = 1; $m <= 12; $m++)
                        @php $ym = sprintf('%04d-%02d', $tahun, $m); @endphp
                        <button type="button" class="month-box" data-ym="{{ $ym }}">
                            {{ \Carbon\Carbon::createFromDate($tahun, $m, 1)->translatedFormat('F') }}
                        </button>
                    @endfor
                </div>
            </section>

            <section class="card">
                <h2 style="margin:0 0 14px; font-size:17px;">Atur jadwal</h2>

                <div class="mode-tabs">
                    <button type="button" class="mode-btn active" id="tabRentang">Rentang tanggal</button>
                    <button type="button" class="mode-btn" id="tabBulan">Bulan penuh</button>
                </div>

                <form method="POST" action="{{ route('admin.kalender.blokir.simpan') }}" id="formBlokirAdmin">
                    @csrf
                    <input type="hidden" name="mode" id="modeInput" value="{{ old('mode', 'rentang_tanggal') }}">

                    <div class="fg">
                        <label for="blokir_id_rumah">Unit penginapan</label>
                        <select name="id_rumah" id="blokir_id_rumah">
                            <option value="">Semua unit</option>
                            @foreach($rumahList as $rumah)
                                <option value="{{ $rumah->id_rumah }}" {{ (string) old('id_rumah', $selectedRumahId) === (string) $rumah->id_rumah ? 'selected' : '' }}>
                                    {{ $rumah->nama_rumah }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div id="fieldsRentang">
                        <div class="row-2 fg">
                            <div>
                                <label for="tanggal_mulai">Tanggal mulai</label>
                                <input type="date" name="tanggal_mulai" id="tanggal_mulai" value="{{ old('tanggal_mulai') }}">
                            </div>
                            <div>
                                <label for="tanggal_selesai">Tanggal akhir</label>
                                <input type="date" name="tanggal_selesai" id="tanggal_selesai" value="{{ old('tanggal_selesai') }}">
                            </div>
                        </div>
                    </div>

                    <div id="fieldsBulan" style="display:none;">
                        <div class="row-2 fg">
                            <div>
                                <label for="bulan_mulai">Bulan mulai</label>
                                <input type="month" name="bulan_mulai" id="bulan_mulai" value="{{ old('bulan_mulai') }}">
                            </div>
                            <div>
                                <label for="bulan_akhir">Bulan akhir</label>
                                <input type="month" name="bulan_akhir" id="bulan_akhir" value="{{ old('bulan_akhir') }}">
                            </div>
                        </div>
                    </div>

                    <div class="fg">
                        <label for="alasan_blokir">Alasan / catatan internal</label>
                        <textarea name="alasan_blokir" id="alasan_blokir" rows="2" placeholder="Contoh: Pemeliharaan rutin penginapan" required>{{ old('alasan_blokir') }}</textarea>
                    </div>

                    <button type="submit" class="btn-save">Simpan pengaturan</button>
                </form>
            </section>
        </div>

        <section class="card">
            <h2 style="margin:0 0 10px; font-size:16px;">Aturan aktif</h2>
            <table>
                <thead>
                    <tr>
                        <th>Periode</th>
                        <th>Unit</th>
                        <th>Alasan</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($aturanAktif as $blokir)
                        <tr>
                            <td><strong>{{ $blokir->tanggal_mulai }} s.d. {{ $blokir->tanggal_selesai }}</strong></td>
                            <td>{{ optional($blokir->rumah)->nama_rumah ?? 'Semua unit' }}</td>
                            <td>{{ $blokir->alasan_blokir }}</td>
                            <td>
                                <form method="POST" action="{{ route('admin.kalender.blokir.hapus', $blokir->id_blokir) }}" onsubmit="return confirm('Hapus aturan blokir ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn-del">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="4">Belum ada aturan blokir jadwal aktif.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </section>
    </main>
</div>

<script>
const modeInput = document.getElementById('modeInput');
const tabRentang = document.getElementById('tabRentang');
const tabBulan = document.getElementById('tabBulan');
const panelRentang = document.getElementById('panelRentang');
const panelBulanPenuh = document.getElementById('panelBulanPenuh');
const fieldsRentang = document.getElementById('fieldsRentang');
const fieldsBulan = document.getElementById('fieldsBulan');

function applyMode(mode) {
    modeInput.value = mode;
    const isBulan = mode === 'bulan_penuh';
    tabBulan.classList.toggle('active', isBulan);
    tabRentang.classList.toggle('active', !isBulan);
    panelBulanPenuh.style.display = isBulan ? 'block' : 'none';
    panelRentang.style.display = isBulan ? 'none' : 'block';
    fieldsBulan.style.display = isBulan ? 'block' : 'none';
    fieldsRentang.style.display = isBulan ? 'none' : 'block';
}

function highlightRentangPreview() {
    const start = document.getElementById('tanggal_mulai').value;
    const end = document.getElementById('tanggal_selesai').value;
    document.querySelectorAll('#panelRentang .day').forEach(el => {
        el.classList.remove('st-pratinjau');
        const t = el.dataset.tgl;
        if (start && end && t >= start && t <= end) {
            el.classList.add('st-pratinjau');
        }
    });
}

function highlightBulanPreview() {
    const bStart = document.getElementById('bulan_mulai').value;
    const bEnd = document.getElementById('bulan_akhir').value;
    document.querySelectorAll('#monthsGrid .month-box').forEach(box => {
        const ym = box.dataset.ym;
        box.classList.toggle('active-range', Boolean(bStart && bEnd && ym >= bStart && ym <= bEnd));
    });
}

tabRentang.addEventListener('click', () => applyMode('rentang_tanggal'));
tabBulan.addEventListener('click', () => applyMode('bulan_penuh'));
document.getElementById('tanggal_mulai').addEventListener('change', highlightRentangPreview);
document.getElementById('tanggal_selesai').addEventListener('change', highlightRentangPreview);
document.getElementById('bulan_mulai').addEventListener('change', highlightBulanPreview);
document.getElementById('bulan_akhir').addEventListener('change', highlightBulanPreview);

applyMode(modeInput.value || 'rentang_tanggal');
highlightRentangPreview();
highlightBulanPreview();
</script>
</body>
</html> 