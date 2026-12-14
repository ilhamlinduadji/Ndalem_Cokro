<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pembayaran Berhasil — Ndalem Cokro</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; background-color: #F6F3EA; color: #24342B; }
    </style>
</head>
<body class="min-h-screen flex flex-col">
    <!-- Top Navbar -->
    <header class="bg-white border-b border-[#ECE7DA]">
        <div class="max-w-6xl mx-auto px-6 h-16 flex items-center">
            <a href="{{ url('/') }}" class="text-lg font-bold tracking-tight text-[#24342B]">Ndalem Cokro</a>
        </div>
    </header>

    <!-- Main Centered Card -->
    <main class="flex-1 flex items-center justify-center px-4 py-12">
        <div class="w-full max-w-lg bg-white rounded-2xl border border-[#ECE7DA] p-9 sm:p-11">
            <p class="text-[11px] font-semibold tracking-wider uppercase text-[#6B7268]">
                KONFIRMASI STATUS MIDTRANS
            </p>

            <h1 class="text-3xl font-bold text-[#24342B] mt-3">
                Pembayaran berhasil
            </h1>
            <p class="text-base text-[#24342B] mt-2">
                Reservasimu sudah dikonfirmasi.
            </p>

            <div class="mt-8 space-y-2">
                <p class="text-sm text-[#6B7268]">{{ $reservasi->kode_booking }}</p>
                <p class="text-base font-bold text-[#24342B]">
                    {{ $reservasi->rumah->nama_rumah }} &nbsp;•&nbsp; {{ $durasiMalam }} malam
                </p>
                <p class="text-3xl font-bold text-[#24342B] pt-1">
                    Rp {{ number_format($reservasi->total_bayar, 0, ',', '.') }}
                </p>
            </div>

            <p class="text-sm text-[#6B7268] mt-6 leading-relaxed">
                Bukti reservasi dan rincian check-in dikirim ke kontak yang kamu masukkan. Simpan nomor reservasi ini.
            </p>

            <div class="mt-9 space-y-3">
                <a href="{{ url('/') }}"
                   class="block w-full text-center py-3.5 px-6 rounded-lg bg-[#26382E] hover:bg-[#1D2C24] text-white text-sm font-medium transition">
                    Kembali ke beranda
                </a>

                @php
                    $pesanWa = urlencode("Halo Admin Ndalem Cokro, pembayaran reservasi {$reservasi->kode_booking} atas nama {$reservasi->penyewa->nama} ({$reservasi->rumah->nama_rumah}) sudah berhasil.");
                @endphp
                <a href="https://wa.me/6287738001616?text={{ $pesanWa }}" target="_blank"
                   class="block w-full text-center py-3 px-6 rounded-lg border border-[#24342B] hover:bg-[#F5F1E6] text-[#24342B] text-sm font-medium transition">
                    Kirim Bukti ke WhatsApp Admin
                </a>
            </div>

            <p class="text-xs text-[#6B7268] mt-5">
                Status: <strong>{{ $reservasi->status_reservasi }}</strong>
                @if($pembayaranLunas)
                    &nbsp;•&nbsp; Metode: {{ strtoupper(str_replace('_', ' ', $pembayaranLunas->metode_pembayaran ?? 'Midtrans')) }}
                @endif
            </p>
        </div>
    </main>
</body>
</html>