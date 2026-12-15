<?php

namespace App\Http\Controllers;

use App\Models\BlokirJadwal;
use App\Models\LogMidtrans;
use App\Models\Pembayaran;
use App\Models\Reservasi;
use Carbon\Carbon;
use Illuminate\Http\Client\PendingRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;

class PemesananController extends Controller
{
    /**
     * Halaman Admin: Kelola Reservasi Tamu
     */
    public function index(Request $request)
    {
        $request->validate([
            'q'        => ['nullable', 'string', 'max:100'],
            'status'   => ['nullable', 'in:Pending,Lunas,Batal'],
            'bulan'    => ['nullable', 'regex:/^\d{4}-\d{2}$/'],
            'per_page' => ['nullable', 'in:10,25,50,100,all'],
        ]);

        $perPage = $request->input('per_page', '10');
        $query   = $this->buildReservasiQuery($request);

        $limit = $perPage === 'all'
            ? max(1, (clone $query)->count())
            : (int) $perPage;

        $reservasiList = $query->paginate($limit)->withQueryString();

        $daftarBulan = Reservasi::selectRaw("DATE_FORMAT(tanggal_ci, '%Y-%m') as ym")
            ->distinct()
            ->orderByDesc('ym')
            ->pluck('ym')
            ->prepend(now()->format('Y-m'))
            ->unique()
            ->values();

        return view('admin.pemesanan.index', compact(
            'reservasiList',
            'daftarBulan',
            'perPage'
        ));
    }

    /**
     * Ubah / Verifikasi Status Reservasi oleh Admin (Mencatat id_admin sebagai Audit Trail)
     */
    public function updateStatus(Request $request, int $id_reservasi)
    {
        $validated = $request->validate([
            'status_reservasi' => ['required', 'in:Pending,Lunas,Batal'],
        ]);

        $statusBaru = $validated['status_reservasi'];
        $idAdmin    = auth('admin')->id();

        try {
            DB::transaction(function () use ($id_reservasi, $statusBaru, $idAdmin) {
                $reservasi = Reservasi::with('pembayaran')
                    ->where('id_reservasi', $id_reservasi)
                    ->lockForUpdate()
                    ->firstOrFail();

                // Jika Admin ingin mengesahkan ke Lunas, pastikan tidak bentrok jadwal
                if ($statusBaru === 'Lunas' && $reservasi->status_reservasi !== 'Lunas') {
                    if ($this->adaBentrokJadwal($reservasi)) {
                        throw new \RuntimeException('Gagal verifikasi: tanggal menginap sudah terisi reservasi Lunas lain atau diblokir.');
                    }
                }

                // Jika Admin membatalkan pesanan, batalkan juga transaksi pending di Midtrans agar VA hangus
                if ($statusBaru === 'Batal') {
                    $pendingPayments = $reservasi->pembayaran()->where('status_bayar', 'pending')->get();
                    foreach ($pendingPayments as $pay) {
                        $this->midtransHttp()->post(config('midtrans.api_url') . "/{$pay->order_id_midtrans}/cancel");
                        $pay->update(['status_bayar' => 'cancel']);
                    }
                }

                $reservasi->update([
                    'status_reservasi' => $statusBaru,
                    'id_admin'         => $idAdmin,
                ]);
            });
        } catch (\RuntimeException $e) {
            return back()->with('error', $e->getMessage());
        }

        return back()->with('success', "Status reservasi berhasil diperbarui menjadi {$statusBaru}.");
    }

    /**
     * Ekspor Laporan Reservasi ke CSV (Dilengkapi proteksi CSV Formula Injection)
     */
    public function export(Request $request)
    {
        $request->validate([
            'q'      => ['nullable', 'string', 'max:100'],
            'status' => ['nullable', 'in:Pending,Lunas,Batal'],
            'bulan'  => ['nullable', 'regex:/^\d{4}-\d{2}$/'],
        ]);

        $data = $this->buildReservasiQuery($request)->get();
        $filename = 'laporan-reservasi-ndalem-cokro-' . now()->format('Ymd-His') . '.csv';

        return response()->streamDownload(function () use ($data) {
            $handle = fopen('php://output', 'w');
            // UTF-8 BOM agar karakter dan kolom rapi saat dibuka di Microsoft Excel
            fprintf($handle, chr(0xEF) . chr(0xBB) . chr(0xBF));

            fputcsv($handle, [
                'Kode Booking',
                'Nama Tamu',
                'No HP / WhatsApp',
                'Email',
                'Unit Rumah',
                'Check-in',
                'Check-out',
                'Jumlah Tamu',
                'Harga/Malam (Snapshot)',
                'Diskon (Snapshot)',
                'Total Bayar',
                'Status Reservasi',
                'Metode Pembayaran Terakhir',
                'Diverifikasi Oleh Admin',
                'Waktu Pemesanan',
            ]);

            foreach ($data as $row) {
                $payTerakhir = $row->pembayaran->sortByDesc('id_pembayaran')->first();

                fputcsv($handle, array_map([$this, 'sanitizeCsvCell'], [
                    $row->kode_booking,
                    $row->penyewa->nama ?? '-',
                    $row->penyewa->no_hp ?? '-',
                    $row->penyewa->email ?? '-',
                    $row->rumah->nama_rumah ?? '-',
                    $row->tanggal_ci,
                    $row->tanggal_co,
                    $row->jumlah_tamu,
                    $row->harga_per_malam_snapshot,
                    $row->nominal_diskon_snapshot,
                    $row->total_bayar,
                    $row->status_reservasi,
                    $payTerakhir?->metode_pembayaran ?? '-',
                    $row->admin?->username ?? 'Otomatis (Midtrans)',
                    $row->created_at,
                ]));
            }

            fclose($handle);
        }, $filename, ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    /**
     * Halaman Admin: Log Transaksi & Notifikasi Midtrans
     */
    public function logMidtrans(Request $request)
    {
        $request->validate([
            'q'        => ['nullable', 'string', 'max:100'],
            'status'   => ['nullable', 'in:pending,settlement,capture,expire,cancel,deny'],
            'tanggal'  => ['nullable', 'date'],
            'per_page' => ['nullable', 'in:10,25,50,100,all'],
        ]);

        $perPage = $request->input('per_page', '10');

        $query = LogMidtrans::with(['pembayaran.reservasi.penyewa', 'pembayaran.reservasi.rumah'])
            ->orderByDesc('waktu_diterima')
            ->orderByDesc('id_log');

        if ($request->filled('q')) {
            $keyword = $request->string('q')->trim()->toString();
            $query->where(function ($sub) use ($keyword) {
                $sub->where('transaction_id_midtrans', 'like', "%{$keyword}%")
                    ->orWhereHas('pembayaran', function ($p) use ($keyword) {
                        $p->where('order_id_midtrans', 'like', "%{$keyword}%")
                          ->orWhereHas('reservasi', fn ($r) => $r->where('kode_booking', 'like', "%{$keyword}%"));
                    });
            });
        }

        if ($request->filled('status')) {
            $query->where('status_notifikasi', $request->string('status')->toString());
        }

        if ($request->filled('tanggal')) {
            $query->whereDate('waktu_diterima', $request->string('tanggal')->toString());
        }

        $limit = $perPage === 'all'
            ? max(1, (clone $query)->count())
            : (int) $perPage;

        $logs = $query->paginate($limit)->withQueryString();

        return view('admin.pemesanan.log-midtrans', compact('logs', 'perPage'));
    }

    /**
     * Halaman Detail Payload & Jejak Notifikasi Midtrans (Terpisah)
     */
    public function showLogMidtrans(int $id_log)
    {
        $log = LogMidtrans::with(['pembayaran.reservasi.penyewa', 'pembayaran.reservasi.rumah'])
            ->findOrFail($id_log);

        $jejakNotifikasi = LogMidtrans::where('id_pembayaran', $log->id_pembayaran)
            ->orderBy('waktu_diterima')
            ->orderBy('id_log')
            ->get();

        return view('admin.pemesanan.log-midtrans-show', compact('log', 'jejakNotifikasi'));
    }

    /**
     * Sinkronisasi Massal Status Transaksi Pending langsung ke API Midtrans
     */
    public function sinkronMidtrans()
    {
        $pendingList = Pembayaran::with('reservasi')
            ->where('status_bayar', 'pending')
            ->latest('id_pembayaran')
            ->limit(25)
            ->get();

        $diperiksa  = 0;
        $diperbarui = 0;

        foreach ($pendingList as $pembayaran) {
            $diperiksa++;
            $response = $this->midtransHttp()
                ->get(config('midtrans.api_url') . "/{$pembayaran->order_id_midtrans}/status");

            $data = $response->json();

            if (!$response->successful() || ($data['status_code'] ?? '') === '404') {
                // Jika sudah lewat expired_at di database namun belum pernah checkout di Midtrans
                if (Carbon::parse($pembayaran->expired_at)->isPast()) {
                    $pembayaran->update(['status_bayar' => 'expire']);
                    $diperbarui++;
                }
                continue;
            }

            // Validasi integritas order_id, mata uang, dan nominal
            if (($data['order_id'] ?? null) !== $pembayaran->order_id_midtrans) {
                continue;
            }
            if (isset($data['currency']) && strtoupper((string) $data['currency']) !== 'IDR') {
                continue;
            }
            if (abs((float) ($data['gross_amount'] ?? 0) - (float) $pembayaran->jumlah_bayar) > 0.01) {
                continue;
            }

            $transactionStatus = (string) ($data['transaction_status'] ?? 'pending');
            $fraudStatus       = $data['fraud_status'] ?? null;

            $sanitizedPayload = $data;
            if (isset($sanitizedPayload['signature_key'])) {
                $sanitizedPayload['signature_key'] = '***REDACTED***';
            }

            DB::transaction(function () use ($pembayaran, $sanitizedPayload, $transactionStatus, $fraudStatus, &$diperbarui) {
                $lockedPay = Pembayaran::where('id_pembayaran', $pembayaran->id_pembayaran)
                    ->lockForUpdate()
                    ->firstOrFail();

                $lockedRes = Reservasi::where('id_reservasi', $lockedPay->id_reservasi)
                    ->lockForUpdate()
                    ->firstOrFail();

                $sudahAda = LogMidtrans::where('id_pembayaran', $lockedPay->id_pembayaran)
                    ->where('transaction_id_midtrans', $sanitizedPayload['transaction_id'] ?? null)
                    ->where('status_notifikasi', $transactionStatus)
                    ->exists();

                if (!$sudahAda) {
                    LogMidtrans::create([
                        'id_pembayaran'           => $lockedPay->id_pembayaran,
                        'transaction_id_midtrans' => $sanitizedPayload['transaction_id'] ?? null,
                        'status_notifikasi'       => $transactionStatus,
                        'payload_response'        => $sanitizedPayload,
                        'waktu_diterima'          => now(),
                    ]);
                    $diperbarui++;
                }

                $statusBayarBaru = match ($transactionStatus) {
                    'capture'                   => ($fraudStatus === 'challenge') ? 'pending' : 'settlement',
                    'settlement'                => 'settlement',
                    'pending'                   => 'pending',
                    'expire'                    => 'expire',
                    'cancel', 'deny', 'failure' => 'cancel',
                    default                     => 'pending',
                };

                $metode = $sanitizedPayload['payment_type'] ?? $lockedPay->metode_pembayaran;
                if ($metode === 'bank_transfer' && !empty($sanitizedPayload['va_numbers'][0]['bank'])) {
                    $metode = 'va_' . strtolower($sanitizedPayload['va_numbers'][0]['bank']);
                } elseif ($metode === 'bank_transfer' && !empty($sanitizedPayload['permata_va_number'])) {
                    $metode = 'va_permata';
                } elseif ($metode === 'echannel') {
                    $metode = 'mandiri_bill';
                }

                if ($lockedPay->status_bayar !== 'settlement') {
                    $lockedPay->update([
                        'status_bayar'      => $statusBayarBaru,
                        'metode_pembayaran' => $metode ? Str::limit($metode, 50, '') : null,
                        'waktu_transaksi'   => $sanitizedPayload['transaction_time'] ?? now(),
                    ]);
                }

                if ($statusBayarBaru === 'settlement') {
                    $lockedRes->update(['status_reservasi' => 'Lunas']);
                } elseif (in_array($statusBayarBaru, ['expire', 'cancel']) && $lockedRes->status_reservasi !== 'Lunas') {
                    $masihAktif = $lockedRes->pembayaran()
                        ->whereIn('status_bayar', ['pending', 'settlement'])
                        ->exists();

                    if (!$masihAktif) {
                        $lockedRes->update(['status_reservasi' => 'Batal']);
                    }
                }
            });
        }

        return back()->with('success', "Sinkronisasi selesai: {$diperiksa} transaksi pending diperiksa, {$diperbarui} pembaruan tercatat.");
    }

    /**
     * Halaman Detail & Ubah Status Reservasi (Terpisah)
     */
    public function show(int $id_reservasi)
    {
        $reservasi = Reservasi::with([
            'penyewa',
            'rumah',
            'diskon',
            'admin',
            'pembayaran' => fn ($q) => $q->orderByDesc('id_pembayaran'),
        ])->findOrFail($id_reservasi);

        $durasiMalam = max(1, Carbon::parse($reservasi->tanggal_ci)
            ->diffInDays(Carbon::parse($reservasi->tanggal_co)));

        return view('admin.pemesanan.show', compact('reservasi', 'durasiMalam'));
    }

    /**
     * Helper Query Filter Reservasi (dipakai bersama oleh index & export)
     */
    private function buildReservasiQuery(Request $request)
    {
        $query = Reservasi::with(['penyewa', 'rumah', 'diskon', 'admin', 'pembayaran'])
            ->orderByDesc('created_at')
            ->orderByDesc('id_reservasi');

        if ($request->filled('q')) {
            $keyword = $request->string('q')->trim()->toString();
            $query->where(function ($sub) use ($keyword) {
                $sub->where('kode_booking', 'like', "%{$keyword}%")
                    ->orWhereHas('penyewa', function ($p) use ($keyword) {
                        $p->where('nama', 'like', "%{$keyword}%")
                          ->orWhere('no_hp', 'like', "%{$keyword}%")
                          ->orWhere('email', 'like', "%{$keyword}%");
                    })
                    ->orWhereHas('pembayaran', fn ($pay) => $pay->where('order_id_midtrans', 'like', "%{$keyword}%"));
            });
        }

        if ($request->filled('status')) {
            $query->where('status_reservasi', $request->string('status')->toString());
        }

        if ($request->filled('bulan')) {
            [$tahun, $bulan] = explode('-', $request->string('bulan')->toString());
            $query->whereYear('tanggal_ci', (int) $tahun)
                  ->whereMonth('tanggal_ci', (int) $bulan);
        }

        return $query;
    }

    private function adaBentrokJadwal(Reservasi $reservasi): bool
    {
        $bentrokRes = Reservasi::where('id_rumah', $reservasi->id_rumah)
            ->where('id_reservasi', '!=', $reservasi->id_reservasi)
            ->where('status_reservasi', 'Lunas')
            ->where('tanggal_ci', '<', $reservasi->tanggal_co)
            ->where('tanggal_co', '>', $reservasi->tanggal_ci)
            ->exists();

        if ($bentrokRes) {
            return true;
        }

        return BlokirJadwal::where('id_rumah', $reservasi->id_rumah)
            ->where('tanggal_mulai', '<', $reservasi->tanggal_co)
            ->where('tanggal_selesai', '>=', $reservasi->tanggal_ci)
            ->exists();
    }

    private function sanitizeCsvCell(mixed $value): string
    {
        $str = (string) ($value ?? '');
        if ($str !== '' && in_array($str[0], ['=', '+', '-', '@', "\t", "\r"], true)) {
            return "'" . $str;
        }
        return $str;
    }

    private function midtransHttp(): PendingRequest
    {
        return Http::withBasicAuth((string) config('midtrans.server_key'), '')
            ->acceptJson()
            ->timeout(15)
            ->when(!config('midtrans.is_production'), fn ($http) => $http->withoutVerifying());
    }
}