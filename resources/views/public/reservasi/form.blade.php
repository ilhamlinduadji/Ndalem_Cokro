<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ndalem Cokro — Form Reservasi</title>
    <style>
        :root {
            --bg-page: #f5f1e8;
            --bg-card: #ffffff;
            --ink-main: #1f2421;
            --ink-muted: #6b726e;
            --forest: #24332b;
            --forest-hover: #1a2620;
            --border: #e5e0d5;
        }
        * { box-sizing: border-box; }
        body { margin: 0; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background: var(--bg-page); color: var(--ink-main); }
        .topbar {
            background: #fff; border-bottom: 1px solid var(--border); padding: 16px 36px;
            display: flex; align-items: center; justify-content: space-between;
        }
        .brand { font-size: 20px; font-weight: 700; color: var(--ink-main); text-decoration: none; }
        .btn-outline {
            padding: 8px 14px; border: 1px solid #d5d0c5; border-radius: 8px;
            background: #fff; color: var(--ink-main); text-decoration: none; font-size: 13px; font-weight: 600;
        }
        .wrap { max-width: 1120px; margin: 28px auto; padding: 0 24px 40px; }
        .page-title { font-size: 28px; font-weight: 700; margin: 0 0 18px; }
        .grid-2 { display: grid; grid-template-columns: 1fr 1fr; gap: 24px; align-items: start; }
        @media (max-width: 860px) { .grid-2 { grid-template-columns: 1fr; } }
        .card {
            background: var(--bg-card); border-radius: 16px; padding: 24px;
            box-shadow: 0 4px 18px rgba(31, 36, 33, 0.04); border: 1px solid rgba(229, 224, 213, 0.7);
        }
        .card h2 { font-size: 19px; margin: 0 0 14px; }
        .form-group { margin-bottom: 14px; }
        .form-group label { display: block; font-size: 13px; font-weight: 600; margin-bottom: 6px; }
        .form-group input, .form-group select {
            width: 100%; padding: 10px 12px; border-radius: 8px;
            border: 1px solid #e6e1d6; background: #f4f1ea; font-size: 14px; color: var(--ink-main);
        }
        .btn-submit {
            width: 100%; padding: 13px 16px; border: none; border-radius: 8px;
            background: var(--forest); color: #fff; font-size: 14px; font-weight: 600; cursor: pointer;
        }
        .btn-submit:hover { background: var(--forest-hover); }
        .alert-err { background: #fdecec; color: #991b1b; padding: 12px; border-radius: 8px; margin-bottom: 14px; font-size: 13px; }
        .alert-info { background: #f3efe6; color: #3b423e; padding: 12px; border-radius: 8px; margin-bottom: 14px; font-size: 13px; }
        .info-row { display: flex; justify-content: space-between; padding: 8px 0; border-bottom: 1px solid #f0ece2; font-size: 14px; }
    </style>
</head>
<body>
<header class="topbar">
    <a href="{{ url('/') }}" class="brand">Ndalem Cokro</a>
    <a href="{{ route('kalender.publik', ['id_rumah' => optional($selectedRumah)->id_rumah]) }}" class="btn-outline">← Cek Kalender</a>
</header>

<main class="wrap">
    <h1 class="page-title">Pilih Tanggal & Isi Form Reservasi Tamu</h1>

    <div class="grid-2">
        <section class="card">
            <h2>Ringkasan Unit & Estimasi</h2>
            <div class="info-row"><span>Unit Dipilih</span><strong id="infoNama">{{ optional($selectedRumah)->nama_rumah ?? '-' }}</strong></div>
            <div class="info-row"><span>Tarif per Malam</span><strong id="infoTarif">Rp {{ number_format(optional($selectedRumah)->harga_per_malam ?? 0, 0, ',', '.') }}</strong></div>
            <div class="info-row"><span>Kapasitas Maksimal</span><strong id="infoKap">{{ optional($selectedRumah)->kapasitas_tamu ?? 0 }} Tamu</strong></div>
            <div class="info-row"><span>Estimasi Durasi</span><strong id="infoMalam">0 malam</strong></div>
            <div class="info-row" style="border-bottom:none;"><span>Estimasi Subtotal</span><strong id="infoSub">Rp 0</strong></div>

            <p style="margin-top: 16px; font-size: 13px; color: var(--ink-muted);">
                Ingin melihat visualisasi tanggal terisi & diblokir sebelum memesan?
                <a href="{{ route('kalender.publik', ['id_rumah' => optional($selectedRumah)->id_rumah]) }}">Buka Kalender Ketersediaan</a>.
            </p>
        </section>

        <section class="card">
            <h2>Data Reservasi Tamu</h2>

            @if(session('info'))
                <div class="alert-info">{{ session('info') }}</div>
            @endif

            @if($penyewa)
                <div class="alert-info">Akun Google aktif: <strong>{{ $penyewa->nama }}</strong> ({{ $penyewa->email }})</div>
            @else
                <div class="alert-info">Login Google akan diminta saat menekan tombol lanjut pembayaran/reservasi.</div>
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

            <form method="POST" action="{{ route('reservasi.store') }}">
                @csrf

                <div class="form-group">
                    <label for="id_rumah">Unit Rumah</label>
                    <select name="id_rumah" id="id_rumah" required>
                        @foreach($rumahList as $rumah)
                            <option
                                value="{{ $rumah->id_rumah }}"
                                data-nama="{{ $rumah->nama_rumah }}"
                                data-harga="{{ (float) $rumah->harga_per_malam }}"
                                data-kapasitas="{{ (int) $rumah->kapasitas_tamu }}"
                                {{ (int) old('id_rumah', optional($selectedRumah)->id_rumah) === (int) $rumah->id_rumah ? 'selected' : '' }}
                            >
                                {{ $rumah->nama_rumah }} — Rp {{ number_format($rumah->harga_per_malam, 0, ',', '.') }}/malam
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="form-group">
                    <label for="tanggal_ci">Tanggal Check-In</label>
                    <input type="date" name="tanggal_ci" id="tanggal_ci" value="{{ old('tanggal_ci', $tanggalCi) }}" required>
                </div>

                <div class="form-group">
                    <label for="tanggal_co">Tanggal Check-Out</label>
                    <input type="date" name="tanggal_co" id="tanggal_co" value="{{ old('tanggal_co', $tanggalCo) }}" required>
                </div>

                <div class="form-group">
                    <label for="jumlah_tamu">Jumlah Tamu</label>
                    <input type="number" name="jumlah_tamu" id="jumlah_tamu" min="1" value="{{ old('jumlah_tamu', 1) }}" required>
                </div>

                <div class="form-group">
                    <label for="kode_diskon">Kode Diskon (Opsional)</label>
                    <input type="text" name="kode_diskon" id="kode_diskon" value="{{ old('kode_diskon') }}" placeholder="Contoh: MEMBER10">
                </div>

                <button type="submit" class="btn-submit">Pilih metode pembayaran →</button>
            </form>
        </section>
    </div>
</main>

<script>
function refreshRingkasan() {
    const sel = document.getElementById('id_rumah');
    const opt = sel.options[sel.selectedIndex];
    const harga = opt ? parseFloat(opt.dataset.harga || 0) : 0;
    const kap = opt ? parseInt(opt.dataset.kapasitas || 0, 10) : 0;
    const nama = opt ? opt.dataset.nama : '-';

    document.getElementById('infoNama').textContent = nama;
    document.getElementById('infoTarif').textContent = `Rp ${harga.toLocaleString('id-ID')}`;
    document.getElementById('infoKap').textContent = `${kap} Tamu`;

    const ci = document.getElementById('tanggal_ci').value;
    const co = document.getElementById('tanggal_co').value;
    let malam = 0;
    if (ci && co) {
        const diff = Math.round((new Date(co + 'T00:00:00') - new Date(ci + 'T00:00:00')) / 86400000);
        if (diff > 0) malam = diff;
    }

    document.getElementById('infoMalam').textContent = `${malam} malam`;
    document.getElementById('infoSub').textContent = `Rp ${(malam * harga).toLocaleString('id-ID')}`;
}
['id_rumah', 'tanggal_ci', 'tanggal_co'].forEach(id => document.getElementById(id).addEventListener('change', refreshRingkasan));
refreshRingkasan();
</script>
</body>
</html>