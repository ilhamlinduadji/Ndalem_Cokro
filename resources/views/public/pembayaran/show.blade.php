@extends('layouts.public')

@section('title', 'Pembayaran Reservasi ' . $reservasi->kode_booking . ' — Ndalem Cokro')
@section('minimal_navbar', true)
@section('hide_footer', true)

@section('navbar_right')
    <a href="{{ \Illuminate\Support\Facades\Route::has('reservasi.index') ? route('reservasi.index') : url('/') }}"
       class="px-5 py-2 rounded-lg border border-[#24342B] text-xs font-medium text-[#24342B] hover:bg-[#F5F1E6] transition">
        Kembali ke reservasi
    </a>
@endsection

@section('content')
<div class="max-w-6xl w-full mx-auto px-6 py-10 flex-1">
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-[#24342B]">Pilih metode pembayaran</h1>
        <p class="text-sm text-[#6B7268] mt-1.5">
            Reservasi &nbsp;/&nbsp; <span class="text-[#24342B] font-medium">Metode pembayaran</span> &nbsp;/&nbsp; Selesaikan pembayaran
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

    @php
        $bisaBayar = $pembayaran && $pembayaran->snap_token && $reservasi->status_reservasi === 'Pending' && $jadwalTersedia;
    @endphp

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-7 items-start">
        <!-- Kartu Kiri: Pembayaran melalui Midtrans -->
        <div class="lg:col-span-8 bg-white rounded-2xl border border-[#ECE7DA] p-7">
            <div class="flex flex-wrap items-start justify-between gap-3">
                <div>
                    <h2 class="text-lg font-bold text-[#24342B]">Pembayaran melalui Midtrans</h2>
                    <p class="text-sm text-[#6B7268] mt-1">
                        Pilih bank atau e-wallet yang ingin kamu gunakan.
                    </p>
                </div>
                <span class="px-3 py-1 rounded-full text-xs font-semibold
                    {{ $reservasi->status_reservasi === 'Pending' ? 'bg-[#F5F1E6] text-[#9A7B2C]' : 'bg-red-50 text-red-700' }}">
                    {{ strtoupper($reservasi->status_reservasi) }}
                </span>
            </div>

            @if($reservasi->status_reservasi === 'Batal')
                <div class="mt-6 p-4 rounded-xl bg-red-50 border border-red-200 text-sm text-red-700">
                    Reservasi ini telah dibatalkan atau kedaluwarsa. Silakan lakukan pemesanan ulang dari kalender ketersediaan.
                </div>
            @elseif(!$jadwalTersedia)
                <div class="mt-6 p-4 rounded-xl bg-red-50 border border-red-200 text-sm text-red-700">
                    Maaf, tanggal menginap yang dipilih sudah tidak tersedia. Silakan pilih tanggal lain.
                </div>
            @else
                <!-- 3 Kartu Metode Pembayaran Sesuai Figma -->
                <div class="space-y-4 mt-6">
                    <div class="bg-[#F5F1E6] rounded-xl p-5 flex flex-col sm:flex-row sm:items-end justify-between gap-4">
                        <div>
                            <p class="text-[11px] font-semibold tracking-wider uppercase text-[#6B7268]">TRANSFER BANK</p>
                            <h3 class="text-base font-bold text-[#24342B] mt-0.5">BCA Virtual Account</h3>
                            <p class="text-sm text-[#6B7268] mt-1">Bayar dari ATM, mobile banking, atau internet banking (termasuk BNI, BRI, Mandiri &amp; lainnya).</p>
                        </div>
                        @if($bisaBayar)
                            <button type="button" data-default-label="Lanjut dengan BCA"
                                    class="snap-pay-btn shrink-0 px-6 py-2.5 rounded-lg bg-[#26382E] hover:bg-[#1D2C24] text-white text-sm font-medium transition">
                                Lanjut dengan BCA
                            </button>
                        @endif
                    </div>

                    <div class="bg-[#F5F1E6] rounded-xl p-5 flex flex-col sm:flex-row sm:items-end justify-between gap-4">
                        <div>
                            <p class="text-[11px] font-semibold tracking-wider uppercase text-[#6B7268]">E-WALLET</p>
                            <h3 class="text-base font-bold text-[#24342B] mt-0.5">GoPay</h3>
                            <p class="text-sm text-[#6B7268] mt-1">Lanjutkan pembayaran melalui aplikasi GoPay atau dompet digital aktif lainnya.</p>
                        </div>
                        @if($bisaBayar)
                            <button type="button" data-default-label="Lanjut dengan GoPay"
                                    class="snap-pay-btn shrink-0 px-6 py-2.5 rounded-lg bg-[#26382E] hover:bg-[#1D2C24] text-white text-sm font-medium transition">
                                Lanjut dengan GoPay
                            </button>
                        @endif
                    </div>

                    <div class="bg-[#F5F1E6] rounded-xl p-5 flex flex-col sm:flex-row sm:items-end justify-between gap-4">
                        <div>
                            <p class="text-[11px] font-semibold tracking-wider uppercase text-[#6B7268]">QRIS</p>
                            <h3 class="text-base font-bold text-[#24342B] mt-0.5">Scan QRIS</h3>
                            <p class="text-sm text-[#6B7268] mt-1">Scan dengan aplikasi bank atau e-wallet yang mendukung QRIS.</p>
                        </div>
                        @if($bisaBayar)
                            <button type="button" data-default-label="Lanjut dengan QRIS"
                                    class="snap-pay-btn shrink-0 px-6 py-2.5 rounded-lg bg-[#26382E] hover:bg-[#1D2C24] text-white text-sm font-medium transition">
                                Lanjut dengan QRIS
                            </button>
                        @endif
                    </div>
                </div>

                <!-- Aksi Sinkronisasi & Retry -->
                <div class="mt-6 pt-5 border-t border-[#ECE7DA] space-y-3">
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <a href="{{ route('pembayaran.cek-status', $reservasi->kode_booking) }}"
                           class="block text-center py-2.5 px-5 rounded-lg border border-[#24342B] hover:bg-[#F5F1E6] text-[#24342B] text-sm font-medium transition">
                            Cek Status Pembayaran
                        </a>

                        <form action="{{ route('pembayaran.retry', $reservasi->kode_booking) }}" method="POST"
                              onsubmit="return confirm('Sesi/nomor VA sebelumnya akan dibatalkan dan diganti sesi baru. Lanjutkan?')">
                            @csrf
                            <button type="submit"
                                    class="w-full py-2.5 px-5 rounded-lg border border-[#D4CEBE] hover:bg-[#F5F1E6] text-[#6B7268] hover:text-[#24342B] text-sm font-medium transition">
                                Ganti Metode / Buat Sesi Baru
                            </button>
                        </form>
                    </div>

                    @if($pembayaran)
                        <div class="flex flex-wrap justify-between gap-2 pt-1 text-xs text-[#6B7268]">
                            <span>Order ID Midtrans: <strong class="text-[#24342B]">{{ $pembayaran->order_id_midtrans }}</strong></span>
                            <span>Batas bayar: <strong class="text-[#24342B]">{{ \Carbon\Carbon::parse($pembayaran->expired_at)->format('d M Y, H:i') }} WIB</strong></span>
                        </div>
                    @endif
                </div>
            @endif
        </div>

        <!-- Kartu Kanan: Ringkasan Reservasi -->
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
                Nominal akhir dan biaya tambahan ditampilkan sebelum transaksi dikonfirmasi melalui Midtrans.
            </p>
        </div>
    </div>

    <p class="text-xs text-[#6B7268] mt-6">
        Pilihan metode mengikuti aktivasi akun merchant Midtrans Guest House Ndalem Cokro.
    </p>
</div>
@endsection

@push('scripts')
    @if($bisaBayar)
        <script src="{{ $snapJsUrl }}" data-client-key="{{ $clientKey }}"></script>
        <script>
            const snapButtons = document.querySelectorAll('.snap-pay-btn');

            function setButtonsLoading(isLoading) {
                snapButtons.forEach((btn) => {
                    btn.disabled = isLoading;
                    btn.textContent = isLoading ? 'Membuka Midtrans...' : btn.dataset.defaultLabel;
                });
            }

            snapButtons.forEach((btn) => {
                btn.addEventListener('click', function () {
                    if (typeof window.snap === 'undefined') {
                        alert('Skrip Midtrans belum termuat. Periksa koneksi internet lalu muat ulang halaman.');
                        return;
                    }

                    setButtonsLoading(true);

                    window.snap.pay('{{ $pembayaran->snap_token }}', {
                        onSuccess: function () {
                            window.location.href = "{{ route('pembayaran.cek-status', $reservasi->kode_booking) }}";
                        },
                        onPending: function () {
                            window.location.href = "{{ route('pembayaran.cek-status', $reservasi->kode_booking) }}";
                        },
                        onError: function () {
                            setButtonsLoading(false);
                            alert('Pembayaran gagal diproses. Silakan klik "Ganti Metode / Buat Sesi Baru" untuk mencoba lagi.');
                        },
                        onClose: function () {
                            setButtonsLoading(false);
                        }
                    });
                });
            });
        </script>
    @endif
@endpush