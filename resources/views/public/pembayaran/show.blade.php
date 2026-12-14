<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pembayaran Reservasi {{ $reservasi->kode_booking }} — Ndalem Cokro</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; background-color: #F6F3EA; color: #24342B; }
    </style>
</head>
<body class="min-h-screen flex flex-col">
    <!-- Top Navbar -->
    <header class="bg-white border-b border-[#ECE7DA]">
        <div class="max-w-6xl mx-auto px-6 h-16 flex items-center justify-between">
            <a href="{{ url('/') }}" class="text-lg font-bold tracking-tight text-[#24342B]">Ndalem Cokro</a>
            <a href="{{ url('/') }}"
               class="px-5 py-2 rounded-lg border border-[#24342B] text-sm font-medium text-[#24342B] hover:bg-[#F5F1E6] transition">
                Kembali ke beranda
            </a>
        </div>
    </header>

    <!-- Main Content -->
    <main class="max-w-6xl w-full mx-auto px-6 py-10 flex-1">
        <div class="mb-8">
            <h1 class="text-3xl font-bold text-[#24342B]">Selesaikan pembayaran</h1>
            <p class="text-sm text-[#6B7268] mt-1.5">
                Reservasi &nbsp;/&nbsp; <span class="text-[#24342B] font-medium">Pembayaran Midtrans</span> &nbsp;/&nbsp; Konfirmasi
            </p>
        </div>

        @if(session('error'))
            <div class="mb-6 bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-xl text-sm">
                {{ session('error') }}
            </div>
        @endif

        @if(session('success'))
            <div class="mb-6 bg-emerald-50 border border-emerald-200 text-emerald-800 px-4 py-3 rounded-xl text-sm">
                {{ session('success') }}
            </div>
        @endif

        @if(session('info'))
            <div class="mb-6 bg-amber-50 border border-amber-200 text-amber-900 px-4 py-3 rounded-xl text-sm">
                {{ session('info') }}
            </div>
        @endif

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-7 items-start">
            <!-- Left Card: Pembayaran melalui Midtrans -->
            <div class="lg:col-span-8 bg-white rounded-2xl border border-[#ECE7DA] p-7">
                <div class="flex flex-wrap items-start justify-between gap-3">
                    <div>
                        <h2 class="text-lg font-bold text-[#24342B]">Pembayaran melalui Midtrans</h2>
                        <p class="text-sm text-[#6B7268] mt-1">
                            Pilih metode pembayaran apa pun yang tersedia pada jendela pembayaran resmi Midtrans.
                        </p>
                    </div>
                    <span class="px-3 py-1 rounded-full text-xs font-semibold
                        {{ $reservasi->status_reservasi === 'Pending' ? 'bg-[#F5F1E6] text-[#9A7B2C]' : 'bg-red-50 text-red-700' }}">
                        {{ strtoupper($reservasi->status_reservasi) }}
                    </span>
                </div>

                <!-- Daftar Kanal Pembayaran yang Didukung -->
                <div class="space-y-3.5 mt-6">
                    <div class="bg-[#F5F1E6] rounded-xl p-5">
                        <p class="text-[11px] font-semibold tracking-wider uppercase text-[#6B7268]">TRANSFER BANK (VIRTUAL ACCOUNT)</p>
                        <h3 class="text-base font-bold text-[#24342B] mt-0.5">BCA, BNI, BRI, Mandiri, Permata, CIMB & Bank Lainnya</h3>
                        <p class="text-sm text-[#6B7268] mt-1">Nomor Virtual Account dinamis dibuat otomatis oleh Midtrans dan terverifikasi tanpa kirim bukti manual.</p>
                    </div>

                    <div class="bg-[#F5F1E6] rounded-xl p-5">
                        <p class="text-[11px] font-semibold tracking-wider uppercase text-[#6B7268]">QRIS & E-WALLET</p>
                        <h3 class="text-base font-bold text-[#24342B] mt-0.5">QRIS, GoPay, ShopeePay & Dompet Digital</h3>
                        <p class="text-sm text-[#6B7268] mt-1">Bayar instan lewat scan QRIS resmi atau langsung dari aplikasi e-wallet pilihanmu.</p>
                    </div>

                    <div class="bg-[#F5F1E6] rounded-xl p-5">
                        <p class="text-[11px] font-semibold tracking-wider uppercase text-[#6B7268]">METODE LAINNYA</p>
                        <h3 class="text-base font-bold text-[#24342B] mt-0.5">Kartu Kredit / Debit, Gerai Retail & Lainnya</h3>
                        <p class="text-sm text-[#6B7268] mt-1">Seluruh metode tambahan yang diaktifkan di akun Midtrans Ndalem Cokro otomatis tersedia saat checkout.</p>
                    </div>
                </div>

                <!-- Tombol Aksi -->
                @if($reservasi->status_reservasi === 'Batal')
                    <div class="mt-7 p-4 rounded-xl bg-red-50 border border-red-200 text-sm text-red-700">
                        Reservasi ini telah dibatalkan atau kedaluwarsa. Silakan lakukan pemesanan ulang dari kalender ketersediaan.
                    </div>
                @elseif(!$jadwalTersedia)
                    <div class="mt-7 p-4 rounded-xl bg-red-50 border border-red-200 text-sm text-red-700">
                        Maaf, tanggal menginap yang dipilih sudah tidak tersedia. Silakan pilih tanggal lain.
                    </div>
                @else
                    <div class="mt-7 pt-6 border-t border-[#ECE7DA] space-y-3">
                        @if($pembayaran && $pembayaran->snap_token)
                            <button id="pay-button" type="button"
                                    class="w-full py-3.5 px-6 rounded-lg bg-[#26382E] hover:bg-[#1D2C24] text-white text-sm font-semibold transition">
                                Pilih Metode &amp; Bayar Sekarang via Midtrans
                            </button>
                        @endif

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                            <a href="{{ route('pembayaran.cek-status', $reservasi->kode_booking) }}"
                               class="block text-center py-3 px-5 rounded-lg border border-[#24342B] hover:bg-[#F5F1E6] text-[#24342B] text-sm font-medium transition">
                                Cek Status Pembayaran
                            </a>

                            <form action="{{ route('pembayaran.retry', $reservasi->kode_booking) }}" method="POST"
                                  onsubmit="return confirm('Sesi/nomor VA sebelumnya akan dibatalkan dan diganti sesi baru. Lanjutkan?')">
                                @csrf
                                <button type="submit"
                                        class="w-full py-3 px-5 rounded-lg border border-[#D4CEBE] hover:bg-[#F5F1E6] text-[#6B7268] hover:text-[#24342B] text-sm font-medium transition">
                                    Ganti Metode / Buat Sesi Baru
                                </button>
                            </form>
                        </div>

                        @if($pembayaran)
                            <div class="flex flex-wrap justify-between gap-2 pt-2 text-xs text-[#6B7268]">
                                <span>Order ID Midtrans: <strong class="text-[#24342B]">{{ $pembayaran->order_id_midtrans }}</strong></span>
                                <span>Batas bayar: <strong class="text-[#24342B]">{{ \Carbon\Carbon::parse($pembayaran->expired_at)->format('d M Y, H:i') }} WIB</strong></span>
                            </div>
                        @endif
                    </div>
                @endif
            </div>

            <!-- Right Card: Ringkasan Reservasi -->
            <div class="lg:col-span-4 bg-white rounded-2xl border border-[#ECE7DA] p-7">
                <h2 class="text-lg font-bold text-[#24342B]">Ringkasan reservasi</h2>
                <p class="text-sm text-[#6B7268] mt-1">{{ $reservasi->kode_booking }}</p>

                <div class="mt-6 space-y-1">
                    <p class="font-bold text-[#24342B]">{{ $reservasi->rumah->nama_rumah }}</p>
                    <p class="text-sm text-[#6B7268]">
                        {{ \Carbon\Carbon::parse($reservasi->tanggal_ci)->format('d M Y') }} – {{ \Carbon\Carbon::parse($reservasi->tanggal_co)->format('d M Y') }}
                    </p>
                    <p class="text-sm text-[#6B7268]">
                        {{ $durasiMalam }} malam × Rp {{ number_format($reservasi->harga_per_malam_snapshot, 0, ',', '.') }} &nbsp;•&nbsp; {{ $reservasi->jumlah_tamu }} tamu
                    </p>
                </div>

                @php
                    $subtotal = $reservasi->harga_per_malam_snapshot * $durasiMalam;
                @endphp

                <div class="mt-6 pt-4 border-t border-[#ECE7DA] space-y-2 text-sm">
                    <div class="flex justify-between">
                        <span class="text-[#6B7268]">Penyewa</span>
                        <span class="font-medium text-[#24342B]">{{ $reservasi->penyewa->nama }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-[#6B7268]">Subtotal</span>
                        <span class="font-semibold text-[#24342B]">Rp {{ number_format($subtotal, 0, ',', '.') }}</span>
                    </div>
                    @if($reservasi->nominal_diskon_snapshot > 0)
                        <div class="flex justify-between text-[#1E6F43]">
                            <span>Diskon promo</span>
                            <span class="font-semibold">- Rp {{ number_format($reservasi->nominal_diskon_snapshot, 0, ',', '.') }}</span>
                        </div>
                    @endif
                </div>

                <div class="mt-6 pt-4 border-t border-[#ECE7DA]">
                    <p class="text-sm font-medium text-[#24342B]">Total pembayaran</p>
                    <p class="text-3xl font-bold text-[#24342B] mt-1">
                        Rp {{ number_format($reservasi->total_bayar, 0, ',', '.') }}
                    </p>
                </div>

                <p class="text-xs text-[#6B7268] mt-5 leading-relaxed">
                    Transaksi diproses aman melalui Midtrans. Status reservasi diperbarui otomatis setelah pembayaran terverifikasi.
                </p>
            </div>
        </div>

        <p class="text-xs text-[#6B7268] mt-6">
            Pilihan metode pembayaran mengikuti kanal aktif pada akun Midtrans resmi Guest House Ndalem Cokro.
        </p>
    </main>

    @if($pembayaran && $pembayaran->snap_token && $reservasi->status_reservasi === 'Pending' && $jadwalTersedia)
    <script src="{{ $snapJsUrl }}" data-client-key="{{ $clientKey }}"></script>
    <script>
        const payButton = document.getElementById('pay-button');
        if (payButton) {
            payButton.addEventListener('click', function () {
                payButton.disabled = true;
                payButton.textContent = 'Membuka Midtrans...';

                window.snap.pay('{{ $pembayaran->snap_token }}', {
                    onSuccess: function () {
                        // Selalu verifikasi ke server terlebih dahulu (tidak pernah percaya sisi klien)
                        window.location.href = "{{ route('pembayaran.cek-status', $reservasi->kode_booking) }}";
                    },
                    onPending: function () {
                        window.location.href = "{{ route('pembayaran.cek-status', $reservasi->kode_booking) }}";
                    },
                    onError: function () {
                        payButton.disabled = false;
                        payButton.textContent = 'Pilih Metode & Bayar Sekarang via Midtrans';
                        alert('Pembayaran gagal diproses. Silakan klik "Ganti Metode / Buat Sesi Baru" untuk mencoba lagi.');
                    },
                    onClose: function () {
                        payButton.disabled = false;
                        payButton.textContent = 'Pilih Metode & Bayar Sekarang via Midtrans';
                    }
                });
            });
        }
    </script>
    @endif
</body>
</html>