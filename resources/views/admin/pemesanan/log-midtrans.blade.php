@extends('admin.pemesanan.layout')

@section('title', 'Log Midtrans')
@section('header_title', 'Log Midtrans')

@section('content')
    <!-- Judul Halaman -->
    <div>
        <h1 class="text-2xl font-bold text-[#24342B]">Log transaksi &amp; notifikasi Midtrans</h1>
        <p class="text-sm text-[#6B7268] mt-1">
            Mode {{ config('midtrans.is_production') ? 'Production' : 'Sandbox' }} &nbsp;•&nbsp; kunci server dan signature key disamarkan demi keamanan.
        </p>
    </div>

    <!-- Filter & Tombol Sinkronkan Status -->
    <div class="bg-white rounded-2xl border border-[#ECE7DA] p-5">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-3.5 items-center">
            <form method="GET" action="{{ route('admin.log-midtrans.index') }}" class="lg:col-span-9 grid grid-cols-1 sm:grid-cols-12 gap-3.5">
                <div class="sm:col-span-6">
                    <input type="text" name="q" value="{{ request('q') }}"
                           placeholder="Cari order ID atau transaction ID"
                           class="w-full px-4 py-2.5 rounded-lg bg-[#F5F1E6] border border-transparent focus:border-[#B59A5B] focus:bg-white focus:outline-none text-sm text-[#24342B] placeholder-[#8C8A7E]">
                </div>

                <div class="sm:col-span-3">
                    <select name="status" onchange="this.form.submit()"
                            class="w-full px-3.5 py-2.5 rounded-lg bg-white border border-[#D9D2C0] text-sm text-[#24342B] focus:outline-none focus:border-[#26382E]">
                        <option value="">Semua status</option>
                        <option value="settlement" @selected(request('status') === 'settlement')>settlement</option>
                        <option value="pending" @selected(request('status') === 'pending')>pending</option>
                        <option value="expire" @selected(request('status') === 'expire')>expire</option>
                        <option value="cancel" @selected(request('status') === 'cancel')>cancel</option>
                    </select>
                </div>

                <div class="sm:col-span-3 flex gap-2">
                    <input type="date" name="tanggal" value="{{ request('tanggal') }}" onchange="this.form.submit()"
                           class="w-full px-3 py-2.5 rounded-lg bg-white border border-[#D9D2C0] text-sm text-[#24342B] focus:outline-none focus:border-[#26382E]">
                </div>
            </form>

            <form method="POST" action="{{ route('admin.log-midtrans.sinkron') }}" class="lg:col-span-3">
                @csrf
                <button type="submit"
                        class="w-full px-5 py-2.5 rounded-lg bg-[#26382E] hover:bg-[#1D2C24] text-white text-sm font-medium transition">
                    Sinkronkan status
                </button>
            </form>
        </div>
    </div>

    <!-- Tabel Notifikasi Terbaru -->
    <div class="bg-white rounded-2xl border border-[#ECE7DA] p-6">
        <h3 class="text-base font-bold text-[#24342B] mb-5">Notifikasi pembayaran terbaru</h3>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="text-xs font-semibold text-[#6B7268] border-b border-[#ECE7DA]">
                        <th class="pb-3.5 pr-4">Waktu</th>
                        <th class="pb-3.5 px-3">Order ID</th>
                        <th class="pb-3.5 px-3">Metode</th>
                        <th class="pb-3.5 px-3">Status</th>
                        <th class="pb-3.5 px-3">Nominal</th>
                        <th class="pb-3.5 px-3">Respons</th>
                        <th class="pb-3.5 pl-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="text-sm divide-y divide-[#F2EFE6]">
                    @forelse($logs as $log)
                        @php
                            $isSelected = $selectedLog && $selectedLog->id_log === $log->id_log;
                            $payload    = is_array($log->payload_response) ? $log->payload_response : [];
                            $statusCode = $payload['status_code'] ?? '200';
                            $metode     = $log->pembayaran?->metode_pembayaran ?? ($payload['payment_type'] ?? '-');
                            $statusCls  = match ($log->status_notifikasi) {
                                'settlement', 'capture' => 'text-[#1E6F43]',
                                'pending'               => 'text-[#9A7B2C]',
                                default                 => 'text-[#B91C1C]',
                            };
                        @endphp
                        <tr class="{{ $isSelected ? 'bg-[#F5F1E6]' : 'hover:bg-[#FAF8F2]' }} transition">
                            <td class="py-3.5 pr-4 pl-2 text-[#24342B] rounded-l-lg whitespace-nowrap">
                                {{ \Carbon\Carbon::parse($log->waktu_diterima)->format('d M H:i') }}
                            </td>
                            <td class="py-3.5 px-3 font-medium text-[#24342B]">
                                {{ $log->pembayaran?->order_id_midtrans ?? '-' }}
                            </td>
                            <td class="py-3.5 px-3 text-[#24342B]">
                                {{ strtoupper(str_replace('_', ' ', $metode)) }}
                            </td>
                            <td class="py-3.5 px-3 font-bold text-xs {{ $statusCls }}">
                                {{ $log->status_notifikasi }}
                            </td>
                            <td class="py-3.5 px-3 text-[#24342B] whitespace-nowrap">
                                Rp {{ number_format($log->pembayaran?->jumlah_bayar ?? 0, 0, ',', '.') }}
                            </td>
                            <td class="py-3.5 px-3 text-[#6B7268]">
                                {{ $statusCode }} OK
                            </td>
                            <td class="py-3.5 pl-3 pr-2 text-right rounded-r-lg">
                                <a href="{{ route('admin.log-midtrans.index', array_merge(request()->query(), ['detail' => $log->id_log])) }}"
                                   class="inline-block px-5 py-1.5 rounded-lg bg-white border border-[#D9D2C0] hover:border-[#26382E] text-xs font-medium text-[#24342B] transition">
                                    Detail
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="py-8 text-center text-sm text-[#6B7268]">
                                Belum ada log notifikasi Midtrans yang tercatat. Klik <strong>Sinkronkan status</strong> setelah ada transaksi di Midtrans.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($logs->hasPages())
            <div class="mt-5 pt-4 border-t border-[#ECE7DA]">
                {{ $logs->links() }}
            </div>
        @endif
    </div>

    <!-- Panel Detail Notifikasi Terpilih -->
    @if($selectedLog)
        @php
            $selPayload = is_array($selectedLog->payload_response) ? $selectedLog->payload_response : [];
            $selPay     = $selectedLog->pembayaran;
            $selRes     = $selPay?->reservasi;
            $selColor   = match ($selectedLog->status_notifikasi) {
                'settlement', 'capture' => 'text-[#1E6F43]',
                'pending'               => 'text-[#9A7B2C]',
                default                 => 'text-[#B91C1C]',
            };
        @endphp
        <div class="bg-white rounded-2xl border border-[#ECE7DA] p-7">
            <h3 class="text-base font-bold text-[#24342B] mb-6">
                Detail notifikasi &nbsp;•&nbsp; {{ $selPay?->order_id_midtrans ?? '-' }}
            </h3>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                <!-- Kiri: Info Transaksi -->
                <div class="space-y-4">
                    <div>
                        <p class="text-xs text-[#6B7268]">Transaction ID</p>
                        <p class="text-sm font-semibold text-[#24342B] mt-0.5 break-all">
                            {{ $selectedLog->transaction_id_midtrans ?? '-' }}
                        </p>
                    </div>

                    <div>
                        <p class="text-xs text-[#6B7268]">Metode / kanal</p>
                        <p class="text-sm text-[#24342B] mt-0.5">
                            {{ $selPayload['payment_type'] ?? '-' }}
                            @if(!empty($selPayload['va_numbers'][0]['bank']))
                                / {{ strtoupper($selPayload['va_numbers'][0]['bank']) }} Virtual Account
                            @endif
                        </p>
                    </div>

                    <div>
                        <p class="text-xs text-[#6B7268]">Status pembayaran</p>
                        <p class="text-lg font-bold mt-0.5 {{ $selColor }}">
                            {{ $selectedLog->status_notifikasi }} &nbsp;•&nbsp; Rp {{ number_format($selPay?->jumlah_bayar ?? 0, 0, ',', '.') }}
                        </p>
                    </div>
                </div>

                <!-- Kanan: Jejak Notifikasi Server -->
                <div>
                    <p class="text-sm font-bold text-[#24342B] mb-3.5">Jejak notifikasi server</p>
                    <div class="space-y-2.5 text-sm text-[#24342B]">
                        @if($selRes)
                            <div class="flex gap-4">
                                <span class="text-[#6B7268] font-mono text-xs pt-0.5">
                                    {{ \Carbon\Carbon::parse($selRes->created_at)->format('H:i:s') }}
                                </span>
                                <span>Reservasi dibuat ({{ $selRes->kode_booking }}) → Pending</span>
                            </div>
                        @endif

                        @foreach($jejakNotifikasi as $step)
                            <div class="flex gap-4">
                                <span class="text-[#6B7268] font-mono text-xs pt-0.5">
                                    {{ \Carbon\Carbon::parse($step->waktu_diterima)->format('H:i:s') }}
                                </span>
                                <span>Notifikasi diterima → <strong>{{ $step->status_notifikasi }}</strong></span>
                            </div>
                        @endforeach

                        @if($selRes)
                            <div class="flex gap-4">
                                <span class="text-[#6B7268] font-mono text-xs pt-0.5">
                                    {{ \Carbon\Carbon::parse($selectedLog->waktu_diterima)->format('H:i:s') }}
                                </span>
                                <span>Status reservasi saat ini → <strong>{{ $selRes->status_reservasi }}</strong></span>
                            </div>
                        @endif
                    </div>

                    <p class="text-xs text-[#6B7268] mt-5">
                        Pemrosesan idempoten: notifikasi ganda tidak menggandakan pembayaran maupun log.
                    </p>
                </div>
            </div>
        </div>
    @endif
@endsection