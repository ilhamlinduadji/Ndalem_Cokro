@extends('admin.pemesanan.layout')

@section('title', 'Kelola Reservasi')
@section('header_title', 'Kelola Reservasi')

@section('content')
    <!-- Judul Halaman -->
    <div>
        <h1 class="text-2xl font-bold text-[#24342B]">Kelola reservasi tamu</h1>
        <p class="text-sm text-[#6B7268] mt-1">
            Pantau pembayaran, tanggal menginap, dan status verifikasi reservasi dari satu tempat.
        </p>
    </div>

    <!-- Filter & Ekspor Card -->
    <div class="bg-white rounded-2xl border border-[#ECE7DA] p-5">
        <form method="GET" action="{{ route('admin.reservasi.index') }}" class="grid grid-cols-1 md:grid-cols-12 gap-3.5 items-center">
            <div class="md:col-span-5">
                <input type="text" name="q" value="{{ request('q') }}"
                       placeholder="Cari ID order, nama, atau WhatsApp"
                       class="w-full px-4 py-2.5 rounded-lg bg-[#F5F1E6] border border-transparent focus:border-[#B59A5B] focus:bg-white focus:outline-none text-sm text-[#24342B] placeholder-[#8C8A7E]">
            </div>

            <div class="md:col-span-2">
                <select name="status" onchange="this.form.submit()"
                        class="w-full px-3.5 py-2.5 rounded-lg bg-white border border-[#D9D2C0] text-sm text-[#24342B] focus:outline-none focus:border-[#26382E]">
                    <option value="">Semua status</option>
                    <option value="Lunas" @selected(request('status') === 'Lunas')>Lunas</option>
                    <option value="Pending" @selected(request('status') === 'Pending')>Pending</option>
                    <option value="Batal" @selected(request('status') === 'Batal')>Batal</option>
                </select>
            </div>

            <div class="md:col-span-2">
                <select name="bulan" onchange="this.form.submit()"
                        class="w-full px-3.5 py-2.5 rounded-lg bg-white border border-[#D9D2C0] text-sm text-[#24342B] focus:outline-none focus:border-[#26382E]">
                    <option value="">Semua bulan</option>
                    @foreach($daftarBulan as $ym)
                        <option value="{{ $ym }}" @selected(request('bulan') === $ym)>
                            {{ \Carbon\Carbon::createFromFormat('Y-m', $ym)->translatedFormat('F Y') }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="md:col-span-3 flex gap-2">
                <button type="submit"
                        class="px-4 py-2.5 rounded-lg bg-[#26382E] hover:bg-[#1D2C24] text-white text-sm font-medium transition">
                    Cari
                </button>
                <a href="{{ route('admin.reservasi.export', request()->only(['q', 'status', 'bulan'])) }}"
                   class="flex-1 text-center px-4 py-2.5 rounded-lg bg-white border border-[#D9D2C0] hover:bg-[#F5F1E6] text-sm font-medium text-[#24342B] transition">
                    Ekspor data
                </a>
            </div>
        </form>
    </div>

    <!-- Tabel Daftar Reservasi -->
    <div class="bg-white rounded-2xl border border-[#ECE7DA] p-6">
        <h3 class="text-base font-bold text-[#24342B] mb-5">
            {{ $reservasiList->total() }} reservasi terbaru
        </h3>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="text-xs font-semibold text-[#6B7268] border-b border-[#ECE7DA]">
                        <th class="pb-3.5 pr-4">ID Order</th>
                        <th class="pb-3.5 px-3">Nama tamu</th>
                        <th class="pb-3.5 px-3">Check-in / out</th>
                        <th class="pb-3.5 px-3">Pembayaran</th>
                        <th class="pb-3.5 px-3">Total</th>
                        <th class="pb-3.5 px-3">Unit Rumah</th>
                        <th class="pb-3.5 pl-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="text-sm divide-y divide-[#F2EFE6]">
                    @forelse($reservasiList as $item)
                        @php
                            $isSelected = $selectedReservasi && $selectedReservasi->id_reservasi === $item->id_reservasi;
                            $statusColor = match ($item->status_reservasi) {
                                'Lunas'   => 'text-[#1E6F43]',
                                'Pending' => 'text-[#9A7B2C]',
                                default   => 'text-[#B91C1C]',
                            };
                        @endphp
                        <tr class="{{ $isSelected ? 'bg-[#F5F1E6]' : 'hover:bg-[#FAF8F2]' }} transition">
                            <td class="py-3.5 pr-4 pl-2 font-medium text-[#24342B] rounded-l-lg">
                                {{ $item->kode_booking }}
                            </td>
                            <td class="py-3.5 px-3 text-[#24342B]">
                                {{ $item->penyewa->nama ?? '-' }}
                            </td>
                            <td class="py-3.5 px-3 text-[#24342B]">
                                {{ \Carbon\Carbon::parse($item->tanggal_ci)->format('d') }}–{{ \Carbon\Carbon::parse($item->tanggal_co)->format('d M Y') }}
                            </td>
                            <td class="py-3.5 px-3 font-bold uppercase text-xs {{ $statusColor }}">
                                {{ $item->status_reservasi }}
                            </td>
                            <td class="py-3.5 px-3 text-[#24342B]">
                                Rp {{ number_format($item->total_bayar, 0, ',', '.') }}
                            </td>
                            <td class="py-3.5 px-3 text-[#6B7268]">
                                {{ $item->rumah->nama_rumah ?? '-' }}
                            </td>
                            <td class="py-3.5 pl-3 pr-2 text-right rounded-r-lg">
                                <a href="{{ route('admin.reservasi.index', array_merge(request()->query(), ['detail' => $item->id_reservasi])) }}"
                                   class="inline-block px-5 py-1.5 rounded-lg bg-white border border-[#D9D2C0] hover:border-[#26382E] text-xs font-medium text-[#24342B] transition">
                                    Detail
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="py-8 text-center text-sm text-[#6B7268]">
                                Belum ada data reservasi yang sesuai dengan filter pencarian.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($reservasiList->hasPages())
            <div class="mt-5 pt-4 border-t border-[#ECE7DA]">
                {{ $reservasiList->links() }}
            </div>
        @endif
    </div>

    <!-- Panel Detail Reservasi Terpilih -->
    @if($selectedReservasi)
        @php
            $malam = max(1, \Carbon\Carbon::parse($selectedReservasi->tanggal_ci)->diffInDays(\Carbon\Carbon::parse($selectedReservasi->tanggal_co)));
            $payTerakhir = $selectedReservasi->pembayaran->sortByDesc('id_pembayaran')->first();
            $detailColor = match ($selectedReservasi->status_reservasi) {
                'Lunas'   => 'text-[#1E6F43]',
                'Pending' => 'text-[#9A7B2C]',
                default   => 'text-[#B91C1C]',
            };
        @endphp
        <div class="bg-white rounded-2xl border border-[#ECE7DA] p-7">
            <h3 class="text-base font-bold text-[#24342B] mb-6">
                Detail reservasi &nbsp;•&nbsp; {{ $selectedReservasi->kode_booking }}
            </h3>

            <form method="POST" action="{{ route('admin.reservasi.update-status', $selectedReservasi->id_reservasi) }}">
                @csrf
                @method('PATCH')

                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <!-- Kolom 1: Data Tamu & Unit -->
                    <div class="space-y-1.5">
                        <p class="text-xl font-bold text-[#24342B]">{{ $selectedReservasi->penyewa->nama ?? '-' }}</p>
                        <p class="text-sm text-[#6B7268]">{{ $selectedReservasi->penyewa->no_hp ?? '-' }}</p>
                        <p class="text-sm text-[#6B7268]">{{ $selectedReservasi->penyewa->email ?? '-' }}</p>

                        <p class="text-sm text-[#24342B] pt-3">
                            {{ \Carbon\Carbon::parse($selectedReservasi->tanggal_ci)->format('d') }}–{{ \Carbon\Carbon::parse($selectedReservasi->tanggal_co)->format('d F Y') }} &nbsp;•&nbsp; {{ $malam }} malam
                        </p>
                        <p class="text-sm font-medium text-[#24342B]">
                            {{ $selectedReservasi->rumah->nama_rumah ?? '-' }} ({{ $selectedReservasi->jumlah_tamu }} tamu)
                        </p>
                    </div>

                    <!-- Kolom 2: Status Pembayaran & Dropdown Update -->
                    <div class="space-y-4">
                        <div>
                            <p class="text-xs text-[#6B7268]">Pembayaran</p>
                            <p class="text-lg font-bold mt-0.5 {{ $detailColor }}">
                                {{ $selectedReservasi->status_reservasi }} &nbsp;•&nbsp; Rp {{ number_format($selectedReservasi->total_bayar, 0, ',', '.') }}
                            </p>
                        </div>

                        <div>
                            <label for="status_reservasi" class="block text-xs text-[#6B7268] mb-1.5">
                                Status reservasi (Verifikasi / Pembatalan)
                            </label>
                            <select id="status_reservasi" name="status_reservasi"
                                    class="w-full px-4 py-2.5 rounded-lg bg-white border border-[#D9D2C0] text-sm font-medium text-[#24342B] focus:outline-none focus:border-[#26382E]">
                                <option value="Pending" @selected($selectedReservasi->status_reservasi === 'Pending')>Pending</option>
                                <option value="Lunas" @selected($selectedReservasi->status_reservasi === 'Lunas')>Lunas (Terverifikasi)</option>
                                <option value="Batal" @selected($selectedReservasi->status_reservasi === 'Batal')>Batal</option>
                            </select>
                        </div>
                    </div>

                    <!-- Kolom 3: Info Midtrans & Audit Admin -->
                    <div class="space-y-3 text-sm">
                        <div>
                            <p class="text-xs text-[#6B7268]">Info transaksi Midtrans</p>
                            @if($payTerakhir)
                                <p class="text-[#24342B] font-medium mt-1">{{ $payTerakhir->order_id_midtrans }}</p>
                                <p class="text-xs text-[#6B7268] mt-0.5">
                                    Metode: {{ strtoupper(str_replace('_', ' ', $payTerakhir->metode_pembayaran ?? 'Belum dipilih')) }}
                                    &nbsp;•&nbsp; Status Gateway: <strong>{{ $payTerakhir->status_bayar }}</strong>
                                </p>
                            @else
                                <p class="text-[#6B7268] mt-1">Belum ada transaksi Midtrans.</p>
                            @endif
                        </div>

                        <div>
                            <p class="text-xs text-[#6B7268]">Jejak verifikasi admin</p>
                            <p class="text-xs text-[#24342B] mt-0.5">
                                {{ $selectedReservasi->admin ? 'Diperbarui oleh ' . $selectedReservasi->admin->username : 'Belum diubah manual oleh admin.' }}
                            </p>
                        </div>
                    </div>
                </div>

                <div class="mt-7 pt-5 border-t border-[#ECE7DA] flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                    <p class="text-xs text-[#6B7268]">
                        Pembatalan reservasi berbayar perlu konfirmasi tamu dan proses refund terpisah.
                    </p>

                    <div class="flex items-center gap-3">
                        <a href="{{ route('pembayaran.show', $selectedReservasi->kode_booking) }}" target="_blank"
                           class="px-4 py-2.5 rounded-lg border border-[#D9D2C0] hover:bg-[#F5F1E6] text-xs font-medium text-[#24342B] transition">
                            Lihat Halaman Bayar
                        </a>
                        <button type="submit"
                                onclick="return confirm('Simpan perubahan status reservasi ini?')"
                                class="px-8 py-2.5 rounded-lg bg-[#26382E] hover:bg-[#1D2C24] text-white text-sm font-medium transition">
                            Simpan perubahan
                        </button>
                    </div>
                </div>
            </form>
        </div>
    @endif
@endsection