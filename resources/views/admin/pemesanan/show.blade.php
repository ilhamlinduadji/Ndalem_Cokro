@extends('layouts.admin')

@section('title', 'Detail Reservasi ' . $reservasi->kode_booking . ' — Ndalem Cokro')
@section('header_title', 'Detail Reservasi')

@section('content')
<div class="space-y-6">
    <!-- Header & Tombol Kembali -->
    <div class="flex flex-wrap items-center justify-between gap-4">
        <div>
            <a href="{{ route('admin.reservasi.index') }}"
               class="inline-flex items-center text-xs font-medium text-[#6B7268] hover:text-[#24342B] mb-2">
                ← Kembali ke daftar reservasi
            </a>
            <h2 class="text-2xl font-bold text-[#24342B]">{{ $reservasi->kode_booking }}</h2>
            <p class="text-sm text-[#6B7268] mt-0.5">
                Dibuat pada {{ \Carbon\Carbon::parse($reservasi->created_at)->format('d M Y, H:i') }} WIB
            </p>
        </div>

        @php
            $badgeClass = match ($reservasi->status_reservasi) {
                'Lunas'   => 'bg-[#E8F4EB] text-[#1E6F43]',
                'Pending' => 'bg-[#FBF0D7] text-[#8A611D]',
                default   => 'bg-[#FEE2E2] text-[#B91C1C]',
            };
        @endphp
        <span class="px-4 py-1.5 rounded-full text-xs font-bold uppercase tracking-wide {{ $badgeClass }}">
            {{ $reservasi->status_reservasi }}
        </span>
    </div>

    <!-- Grid 2 Kolom: Informasi Tamu & Aksi Ubah Status -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
        <!-- Info Reservasi & Tamu -->
        <div class="lg:col-span-7 bg-white rounded-2xl border border-[#ECE7DA] p-6 space-y-5">
            <h3 class="text-base font-bold text-[#24342B] border-b border-[#ECE7DA] pb-3">Informasi Tamu &amp; Menginap</h3>

            <dl class="divide-y divide-[#F0EDE4] text-sm">
                <div class="py-2.5 flex justify-between gap-4">
                    <dt class="text-[#6B7268]">Nama Tamu</dt>
                    <dd class="font-semibold text-[#24342B] text-right">{{ $reservasi->penyewa->nama ?? '-' }}</dd>
                </div>
                <div class="py-2.5 flex justify-between gap-4">
                    <dt class="text-[#6B7268]">WhatsApp / No HP</dt>
                    <dd class="font-semibold text-[#24342B] text-right">{{ $reservasi->penyewa->no_hp ?? '-' }}</dd>
                </div>
                <div class="py-2.5 flex justify-between gap-4">
                    <dt class="text-[#6B7268]">Email</dt>
                    <dd class="font-semibold text-[#24342B] text-right break-all">{{ $reservasi->penyewa->email ?? '-' }}</dd>
                </div>
                <div class="py-2.5 flex justify-between gap-4">
                    <dt class="text-[#6B7268]">Unit Rumah</dt>
                    <dd class="font-semibold text-[#24342B] text-right">{{ $reservasi->rumah->nama_rumah ?? '-' }}</dd>
                </div>
                <div class="py-2.5 flex justify-between gap-4">
                    <dt class="text-[#6B7268]">Check-in / Check-out</dt>
                    <dd class="font-semibold text-[#24342B] text-right">
                        {{ \Carbon\Carbon::parse($reservasi->tanggal_ci)->format('d M Y') }} –
                        {{ \Carbon\Carbon::parse($reservasi->tanggal_co)->format('d M Y') }}
                        ({{ $durasiMalam }} malam)
                    </dd>
                </div>
                <div class="py-2.5 flex justify-between gap-4">
                    <dt class="text-[#6B7268]">Jumlah Tamu</dt>
                    <dd class="font-semibold text-[#24342B] text-right">{{ $reservasi->jumlah_tamu }} orang</dd>
                </div>
                <div class="py-2.5 flex justify-between gap-4">
                    <dt class="text-[#6B7268]">Diverifikasi Oleh</dt>
                    <dd class="font-semibold text-[#24342B] text-right">{{ $reservasi->admin->username ?? 'Otomatis (Midtrans)' }}</dd>
                </div>
            </dl>
        </div>

        <!-- Ringkasan Biaya & Form Ubah Status -->
        <div class="lg:col-span-5 space-y-6">
            <div class="bg-white rounded-2xl border border-[#ECE7DA] p-6 space-y-4">
                <h3 class="text-base font-bold text-[#24342B] border-b border-[#ECE7DA] pb-3">Ringkasan Tagihan</h3>

                <div class="space-y-2 text-sm">
                    <div class="flex justify-between">
                        <span class="text-[#6B7268]">{{ $durasiMalam }} malam × Rp {{ number_format($reservasi->harga_per_malam_snapshot, 0, ',', '.') }}</span>
                        <span class="font-semibold">Rp {{ number_format($reservasi->harga_per_malam_snapshot * $durasiMalam, 0, ',', '.') }}</span>
                    </div>
                    @if($reservasi->nominal_diskon_snapshot > 0)
                        <div class="flex justify-between text-[#1E6F43]">
                            <span>Diskon {{ $reservasi->diskon->kode_diskon ?? '' }}</span>
                            <span class="font-semibold">- Rp {{ number_format($reservasi->nominal_diskon_snapshot, 0, ',', '.') }}</span>
                        </div>
                    @endif
                </div>

                <div class="pt-3 border-t border-[#ECE7DA]">
                    <p class="text-xs text-[#6B7268]">Total Pembayaran</p>
                    <p class="text-2xl font-extrabold text-[#1E6F43] mt-0.5">
                        Rp {{ number_format($reservasi->total_bayar, 0, ',', '.') }}
                    </p>
                </div>
            </div>

            <div class="bg-white rounded-2xl border border-[#ECE7DA] p-6 space-y-4">
                <h3 class="text-base font-bold text-[#24342B]">Ubah Status Reservasi</h3>
                <p class="text-xs text-[#6B7268] leading-relaxed">
                    Mengubah status ke <strong>Batal</strong> akan otomatis membuka kembali tanggal di kalender publik dan membatalkan tagihan pending di Midtrans.
                </p>

                <form action="{{ route('admin.reservasi.update-status', $reservasi->id_reservasi) }}" method="POST" class="space-y-3"
                      onsubmit="return confirm('Yakin ingin memperbarui status reservasi ini?')">
                    @csrf
                    @method('PATCH')

                    <select name="status_reservasi"
                            class="w-full rounded-lg border border-[#D9D2C0] bg-[#F7F6F0] px-3.5 py-2.5 text-sm text-[#24342B] focus:outline-none focus:border-[#B59A5B]">
                        <option value="Pending" @selected($reservasi->status_reservasi === 'Pending')>Pending</option>
                        <option value="Lunas" @selected($reservasi->status_reservasi === 'Lunas')>Lunas (Terverifikasi)</option>
                        <option value="Batal" @selected($reservasi->status_reservasi === 'Batal')>Batal</option>
                    </select>

                    <button type="submit"
                            class="w-full py-2.5 px-5 rounded-lg bg-[#26382E] hover:bg-[#1D2C24] text-white text-sm font-semibold transition">
                        Simpan Perubahan Status
                    </button>
                </form>
            </div>
        </div>
    </div>

    <!-- Riwayat Percobaan Pembayaran (1:N) -->
    <div class="bg-white rounded-2xl border border-[#ECE7DA] p-6">
        <h3 class="text-base font-bold text-[#24342B] mb-4">Riwayat Transaksi Midtrans ({{ $reservasi->pembayaran->count() }})</h3>

        @if($reservasi->pembayaran->isEmpty())
            <p class="text-sm text-[#6B7268]">Belum ada sesi pembayaran Midtrans yang dibuat untuk reservasi ini.</p>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="text-xs uppercase text-[#6B7268] border-b border-[#ECE7DA]">
                        <tr>
                            <th class="py-2.5 pr-4">Order ID Midtrans</th>
                            <th class="py-2.5 pr-4">Metode</th>
                            <th class="py-2.5 pr-4">Nominal</th>
                            <th class="py-2.5 pr-4">Status</th>
                            <th class="py-2.5">Waktu Transaksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#F0EDE4]">
                        @foreach($reservasi->pembayaran as $pay)
                            <tr>
                                <td class="py-3 pr-4 font-semibold text-[#24342B]">{{ $pay->order_id_midtrans }}</td>
                                <td class="py-3 pr-4 uppercase text-xs">{{ str_replace('_', ' ', $pay->metode_pembayaran ?? '-') }}</td>
                                <td class="py-3 pr-4">Rp {{ number_format($pay->jumlah_bayar, 0, ',', '.') }}</td>
                                <td class="py-3 pr-4">
                                    <span class="px-2.5 py-1 rounded-full text-xs font-semibold uppercase
                                        {{ $pay->status_bayar === 'settlement' ? 'bg-[#E8F4EB] text-[#1E6F43]' : ($pay->status_bayar === 'pending' ? 'bg-[#FBF0D7] text-[#8A611D]' : 'bg-gray-100 text-gray-600') }}">
                                        {{ $pay->status_bayar }}
                                    </span>
                                </td>
                                <td class="py-3 text-xs text-[#6B7268]">
                                    {{ $pay->waktu_transaksi ? \Carbon\Carbon::parse($pay->waktu_transaksi)->format('d M Y, H:i') : 'Belum diproses' }}
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
</div>
@endsection