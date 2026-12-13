<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Reservasi {{ $reservasi->kode_booking }} — Ndalem Cokro</title>
    <style>
        :root { --bg-page: #f5f1e8; --bg-card: #ffffff; --ink-main: #1f2421; --forest: #24332b; --border: #e5e0d5; }
        * { box-sizing: border-box; }
        body { margin: 0; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background: var(--bg-page); color: var(--ink-main); }
        .topbar { background: #fff; border-bottom: 1px solid var(--border); padding: 16px 36px; display: flex; justify-content: space-between; align-items: center; }
        .brand { font-size: 20px; font-weight: 700; color: var(--ink-main); text-decoration: none; }
        .wrap { max-width: 760px; margin: 28px auto; padding: 0 24px 40px; }
        .card { background: var(--bg-card); border-radius: 16px; padding: 24px; box-shadow: 0 4px 18px rgba(31, 36, 33, 0.04); }
        .alert-ok { background: #e7f6ed; color: #1f7a46; padding: 12px 14px; border-radius: 8px; margin-bottom: 16px; font-size: 14px; }
        table { width: 100%; border-collapse: collapse; }
        td { padding: 10px 6px; border-bottom: 1px solid #f0ece2; font-size: 14px; }
        .btn-dark { display: inline-block; margin-top: 18px; padding: 10px 16px; background: var(--forest); color: #fff; border-radius: 8px; text-decoration: none; font-size: 14px; font-weight: 600; }
    </style>
</head>
<body>
<header class="topbar">
    <a href="{{ url('/') }}" class="brand">Ndalem Cokro</a>
    <a href="{{ route('kalender.publik') }}" style="color:#1f2421; font-size:13px; text-decoration:none; font-weight:600;">← Kalender Ketersediaan</a>
</header>

<main class="wrap">
    <div class="card">
        <h1 style="margin-top:0;">Ringkasan Reservasi</h1>

        @if(session('success'))
            <div class="alert-ok">{{ session('success') }}</div>
        @endif

        <table>
            <tr><td><strong>Kode Booking</strong></td><td>{{ $reservasi->kode_booking }}</td></tr>
            <tr><td><strong>Status Reservasi</strong></td><td>{{ $reservasi->status_reservasi }}</td></tr>
            <tr><td><strong>Unit Rumah</strong></td><td>{{ optional($reservasi->rumah)->nama_rumah }}</td></tr>
            <tr><td><strong>Penyewa</strong></td><td>{{ optional($reservasi->penyewa)->nama }} ({{ optional($reservasi->penyewa)->email }})</td></tr>
            <tr><td><strong>Check-in / Check-out</strong></td><td>{{ $reservasi->tanggal_ci }} s.d. {{ $reservasi->tanggal_co }}</td></tr>
            <tr><td><strong>Jumlah Tamu</strong></td><td>{{ $reservasi->jumlah_tamu }} tamu</td></tr>
            <tr><td><strong>Tarif / Malam (Snapshot)</strong></td><td>Rp {{ number_format($reservasi->harga_per_malam_snapshot, 0, ',', '.') }}</td></tr>
            <tr><td><strong>Diskon (Snapshot)</strong></td><td>Rp {{ number_format($reservasi->nominal_diskon_snapshot, 0, ',', '.') }}</td></tr>
            <tr><td><strong>Total Bayar</strong></td><td><strong>Rp {{ number_format($reservasi->total_bayar, 0, ',', '.') }}</strong></td></tr>
        </table>

        <a href="{{ route('kalender.publik', ['id_rumah' => $reservasi->id_rumah]) }}" class="btn-dark">Kembali ke Kalender</a>
    </div>
</main>
</body>
</html>