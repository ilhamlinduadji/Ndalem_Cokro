<?php

namespace App\Http\Controllers;

use App\Models\BlokirJadwal;
use App\Models\LogMidtrans;
use App\Models\Pembayaran;
use App\Models\Reservasi;
use Carbon\Carbon;
use Illuminate\Http\Client\PendingRequest;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;

class PembayaranController extends Controller
{
    /**
     * Halaman Pembayaran Utama (Menampilkan semua metode aktif di Midtrans Snap)
     */
    public function show(string $kode_booking)
    {
        $reservasi = Reservasi::with(['penyewa', 'rumah', 'diskon', 'pembayaran'])
            ->where('kode_booking', $kode_booking)
            ->firstOrFail();

        $this->authorizeReservasi($reservasi);

        if ($reservasi->status_reservasi === 'Lunas') {
            return redirect()->route('pembayaran.sukses', $reservasi->kode_booking);
        }

        $pembayaranAktif = null;
        $jadwalTersedia  = true;

        if ($reservasi->status_reservasi === 'Pending') {
            $jadwalTersedia = $this->cekJadwalMasihTersedia($reservasi);

            if ($jadwalTersedia) {
                $pembayaranAktif = $reservasi->pembayaran()
                    ->where('status_bayar', 'pending')
                    ->where('expired_at', '>', now())
                    ->latest('id_pembayaran')
                    ->first();

                if (!$pembayaranAktif) {
                    $pembayaranAktif = $this->buatTransaksiMidtrans($reservasi);
                }
            }
        }

        $durasiMalam = max(1, Carbon::parse($reservasi->tanggal_ci)
            ->diffInDays(Carbon::parse($reservasi->tanggal_co)));

        return view('public.pembayaran.show', [
            'reservasi'       => $reservasi,
            'pembayaran'      => $pembayaranAktif,
            'durasiMalam'     => $durasiMalam,
            'jadwalTersedia'  => $jadwalTersedia,
            'snapJsUrl'       => config('midtrans.snap_js_url'),
            'clientKey'       => config('midtrans.client_key'),
        ]);
    }

    /**
     * Sinkronisasi status asli langsung dari server Midtrans (Server-to-Server)
     */
    public function cekStatus(string $kode_booking)
    {
        $reservasi = Reservasi::where('kode_booking', $kode_booking)->firstOrFail();
        $this->authorizeReservasi($reservasi);

        if ($reservasi->status_reservasi === 'Lunas') {
            return redirect()->route('pembayaran.sukses', $reservasi->kode_booking);
        }

        $pembayaran = $reservasi->pembayaran()->latest('id_pembayaran')->first();

        if (!$pembayaran) {
            return redirect()->route('pembayaran.show', $kode_booking)
                ->with('error', 'Belum ada sesi pembayaran aktif.');
        }

        $hasil = $this->sinkronStatusDariMidtrans($pembayaran);

        if ($hasil['status'] === 'not_found') {
            return redirect()->route('pembayaran.show', $kode_booking)
                ->with('info', 'Transaksi belum dipilih atau belum diproses di jendela Midtrans. Silakan klik tombol bayar terlebih dahulu.');
        }

        if ($hasil['status'] === 'error') {
            return redirect()->route('pembayaran.show', $kode_booking)
                ->with('error', $hasil['message']);
        }

        $reservasi->refresh();

        if ($reservasi->status_reservasi === 'Lunas') {
            return redirect()->route('pembayaran.sukses', $reservasi->kode_booking);
        }

        $statusLabel = strtoupper($hasil['transaction_status'] ?? 'PENDING');
        return redirect()->route('pembayaran.show', $kode_booking)
            ->with('info', "Status pembayaran terbaru dari Midtrans: {$statusLabel}. Selesaikan pembayaran sesuai instruksi lalu cek kembali.");
    }

    /**
     * Ganti Metode / Buat Sesi Pembayaran Baru (Retry Payment 1:N)
     * Membatalkan transaksi pending lama di Midtrans secara resmi agar anti double-charge
     */
    public function retry(string $kode_booking)
    {
        $reservasi = Reservasi::with(['penyewa', 'rumah'])
            ->where('kode_booking', $kode_booking)
            ->firstOrFail();

        $this->authorizeReservasi($reservasi);

        if ($reservasi->status_reservasi === 'Lunas') {
            return redirect()->route('pembayaran.sukses', $reservasi->kode_booking);
        }

        if ($reservasi->status_reservasi === 'Batal') {
            return redirect()->route('pembayaran.show', $kode_booking)
                ->with('error', 'Reservasi ini sudah dibatalkan. Silakan buat reservasi baru.');
        }

        if (!$this->cekJadwalMasihTersedia($reservasi)) {
            $reservasi->update(['status_reservasi' => 'Batal']);
            return redirect()->route('pembayaran.show', $kode_booking)
                ->with('error', 'Maaf, tanggal menginap ini sudah terisi oleh tamu lain atau diblokir pengelola.');
        }

        // 1. Cek semua transaksi pending sebelumnya ke Midtrans dulu sebelum di-cancel
        $pendingList = $reservasi->pembayaran()->where('status_bayar', 'pending')->get();

        foreach ($pendingList as $lama) {
            $cek = $this->sinkronStatusDariMidtrans($lama);

            // Jika ternyata barusan dibayar oleh tamu, langsung arahkan ke sukses (cegah bayar dobel!)
            if (($cek['transaction_status'] ?? null) === 'settlement') {
                return redirect()->route('pembayaran.sukses', $reservasi->kode_booking);
            }

            // Batalkan secara resmi di server Midtrans agar VA/QRIS lama hangus
            if ($cek['status'] === 'ok') {
                $this->midtransHttp()->post(config('midtrans.api_url') . "/{$lama->order_id_midtrans}/cancel");
            }

            $lama->update(['status_bayar' => 'cancel']);
        }

        // 2. Buat order_id_midtrans & snap_token baru
        $baru = $this->buatTransaksiMidtrans($reservasi);

        if (!$baru) {
            return redirect()->route('pembayaran.show', $kode_booking);
        }

        return redirect()->route('pembayaran.show', $reservasi->kode_booking)
            ->with('success', 'Sesi pembayaran baru berhasil dibuat. Silakan pilih metode pembayaran di jendela Midtrans.');
    }

    /**
     * Halaman Bukti Pembayaran Berhasil (WAJIB sudah Lunas di database)
     */
    public function sukses(string $kode_booking)
    {
        $reservasi = Reservasi::with(['penyewa', 'rumah', 'pembayaran'])
            ->where('kode_booking', $kode_booking)
            ->firstOrFail();

        $this->authorizeReservasi($reservasi);

        // Proteksi mutlak: dilarang mengakses halaman sukses jika belum Lunas
        if ($reservasi->status_reservasi !== 'Lunas') {
            return redirect()->route('pembayaran.show', $reservasi->kode_booking)
                ->with('info', 'Pembayaran Anda belum terverifikasi lunas oleh Midtrans.');
        }

        $durasiMalam = max(1, Carbon::parse($reservasi->tanggal_ci)
            ->diffInDays(Carbon::parse($reservasi->tanggal_co)));

        $pembayaranLunas = $reservasi->pembayaran()
            ->where('status_bayar', 'settlement')
            ->latest('id_pembayaran')
            ->first();

        return view('public.pembayaran.sukses', compact('reservasi', 'durasiMalam', 'pembayaranLunas'));
    }

    /**
     * Request Snap Token baru ke Midtrans TANPA membatasi enabled_payments
     * (Semua metode aktif di Dashboard Midtrans pemilik otomatis tersedia)
     */
    private function buatTransaksiMidtrans(Reservasi $reservasi): ?Pembayaran
    {
        if (empty(config('midtrans.server_key'))) {
            session()->flash('error', 'Konfigurasi Midtrans Server Key belum diisi.');
            return null;
        }

        $orderId     = $reservasi->kode_booking . '-' . strtoupper(Str::random(6));
        $grossAmount = (int) round((float) $reservasi->total_bayar);
        $expiredAt   = now()->addHours(2);

        if ($grossAmount <= 0) {
            session()->flash('error', 'Nominal pembayaran tidak valid.');
            return null;
        }

        $payload = [
            'transaction_details' => [
                'order_id'     => $orderId,
                'gross_amount' => $grossAmount,
            ],
            'customer_details' => [
                'first_name' => $reservasi->penyewa->nama,
                'email'      => $reservasi->penyewa->email,
                'phone'      => $reservasi->penyewa->no_hp ?? '-',
            ],
            'item_details' => [
                [
                    'id'       => 'RUMAH-' . $reservasi->id_rumah,
                    'price'    => $grossAmount,
                    'quantity' => 1,
                    'name'     => Str::limit('Sewa ' . $reservasi->rumah->nama_rumah, 50),
                ],
            ],
            'expiry' => [
                'unit'     => 'minutes',
                'duration' => 120,
            ],
            // Sengaja TIDAK mengisi 'enabled_payments' agar seluruh kanal pembayaran
            // yang diaktifkan pemilik di Dashboard Midtrans otomatis muncul.
        ];

        $response = $this->midtransHttp()->post(config('midtrans.snap_url'), $payload);

        if (!$response->successful() || empty($response->json('token'))) {
            report(new \Exception('Midtrans Snap Error: ' . $response->body()));
            session()->flash('error', 'Gagal membuat sesi pembayaran Midtrans. Silakan coba beberapa saat lagi.');
            return null;
        }

        return Pembayaran::create([
            'id_reservasi'      => $reservasi->id_reservasi,
            'order_id_midtrans' => $orderId,
            'jumlah_bayar'      => $reservasi->total_bayar,
            'metode_pembayaran' => null,
            'status_bayar'      => 'pending',
            'waktu_transaksi'   => null,
            'expired_at'        => $expiredAt,
            'snap_token'        => $response->json('token'),
        ]);
    }

    /**
     * Query status resmi ke API Midtrans + update atomik + catat log_midtrans
     */
    private function sinkronStatusDariMidtrans(Pembayaran $pembayaran): array
    {
        $response = $this->midtransHttp()
            ->get(config('midtrans.api_url') . "/{$pembayaran->order_id_midtrans}/status");

        $data = $response->json();

        if (!$response->successful() || ($data['status_code'] ?? '') === '404') {
            return ['status' => 'not_found'];
        }

        // Validasi integritas order_id, mata uang, dan nominal
        if (($data['order_id'] ?? null) !== $pembayaran->order_id_midtrans) {
            return ['status' => 'error', 'message' => 'Order ID tidak cocok dengan respons Midtrans.'];
        }

        if (isset($data['currency']) && strtoupper($data['currency']) !== 'IDR') {
            return ['status' => 'error', 'message' => 'Mata uang transaksi tidak valid.'];
        }

        $grossAmount = (float) ($data['gross_amount'] ?? 0);
        if (abs($grossAmount - (float) $pembayaran->jumlah_bayar) > 0.01) {
            return ['status' => 'error', 'message' => 'Nominal transaksi Midtrans tidak sesuai dengan tagihan.'];
        }

        $transactionStatus = $data['transaction_status'] ?? 'pending';
        $fraudStatus       = $data['fraud_status'] ?? null;

        // Bersihkan field sensitif sebelum dicatat ke log_midtrans
        $sanitizedPayload = $data;
        if (isset($sanitizedPayload['signature_key'])) {
            $sanitizedPayload['signature_key'] = '***REDACTED***';
        }

        DB::transaction(function () use ($pembayaran, $sanitizedPayload, $transactionStatus, $fraudStatus) {
            $lockedPembayaran = Pembayaran::where('id_pembayaran', $pembayaran->id_pembayaran)
                ->lockForUpdate()
                ->firstOrFail();

            $lockedReservasi = Reservasi::where('id_reservasi', $lockedPembayaran->id_reservasi)
                ->lockForUpdate()
                ->firstOrFail();

            // Idempotensi log: tidak menggandakan catatan jika transaction_id & status sama
            $sudahAda = LogMidtrans::where('id_pembayaran', $lockedPembayaran->id_pembayaran)
                ->where('transaction_id_midtrans', $sanitizedPayload['transaction_id'] ?? null)
                ->where('status_notifikasi', $transactionStatus)
                ->exists();

            if (!$sudahAda) {
                LogMidtrans::create([
                    'id_pembayaran'           => $lockedPembayaran->id_pembayaran,
                    'transaction_id_midtrans' => $sanitizedPayload['transaction_id'] ?? null,
                    'status_notifikasi'       => $transactionStatus,
                    'payload_response'        => $sanitizedPayload,
                    'waktu_diterima'          => now(),
                ]);
            }

            $statusBayarBaru = match ($transactionStatus) {
                'capture'                   => ($fraudStatus === 'challenge') ? 'pending' : 'settlement',
                'settlement'                => 'settlement',
                'pending'                   => 'pending',
                'expire'                    => 'expire',
                'cancel', 'deny', 'failure' => 'cancel',
                default                     => 'pending',
            };

            // Jangan downgrade pembayaran yang sudah settlement
            if ($lockedPembayaran->status_bayar !== 'settlement') {
                $lockedPembayaran->update([
                    'status_bayar'      => $statusBayarBaru,
                    'metode_pembayaran' => $this->formatMetodePembayaran($sanitizedPayload),
                    'waktu_transaksi'   => $sanitizedPayload['transaction_time'] ?? now(),
                ]);
            }

            // Sinkronisasi status reservasi (anti-downgrade dari Lunas)
            if ($statusBayarBaru === 'settlement') {
                $lockedReservasi->update(['status_reservasi' => 'Lunas']);
            } elseif (in_array($statusBayarBaru, ['expire', 'cancel']) && $lockedReservasi->status_reservasi !== 'Lunas') {
                $masihAktif = $lockedReservasi->pembayaran()
                    ->whereIn('status_bayar', ['pending', 'settlement'])
                    ->exists();

                if (!$masihAktif) {
                    $lockedReservasi->update(['status_reservasi' => 'Batal']);
                }
            }
        });

        return [
            'status'             => 'ok',
            'transaction_status' => $transactionStatus,
        ];
    }

    /**
     * Format metode bayar agar informatif di database & Admin Panel (misal: bank_transfer / bca)
     */
    private function formatMetodePembayaran(array $data): ?string
    {
        $type = $data['payment_type'] ?? null;
        if (!$type) {
            return null;
        }

        if ($type === 'bank_transfer' && !empty($data['va_numbers'][0]['bank'])) {
            return Str::limit('va_' . strtolower($data['va_numbers'][0]['bank']), 50, '');
        }

        if ($type === 'bank_transfer' && !empty($data['permata_va_number'])) {
            return 'va_permata';
        }

        if ($type === 'echannel') {
            return 'mandiri_bill';
        }

        return Str::limit($type, 50, '');
    }

    /**
     * Anti Double-Booking: Pastikan tanggal tidak bentrok dengan reservasi Lunas lain atau blokir_jadwal
     */
    private function cekJadwalMasihTersedia(Reservasi $reservasi): bool
    {
        $bentrokReservasi = Reservasi::where('id_rumah', $reservasi->id_rumah)
            ->where('id_reservasi', '!=', $reservasi->id_reservasi)
            ->where('status_reservasi', 'Lunas')
            ->where('tanggal_ci', '<', $reservasi->tanggal_co)
            ->where('tanggal_co', '>', $reservasi->tanggal_ci)
            ->exists();

        if ($bentrokReservasi) {
            return false;
        }

        $bentrokBlokir = BlokirJadwal::where('id_rumah', $reservasi->id_rumah)
            ->where('tanggal_mulai', '<', $reservasi->tanggal_co)
            ->where('tanggal_selesai', '>=', $reservasi->tanggal_ci)
            ->exists();

        return !$bentrokBlokir;
    }

    /**
     * Proteksi Anti-IDOR: Jika penyewa sedang login, pastikan hanya bisa akses booking miliknya sendiri
     */
    private function authorizeReservasi(Reservasi $reservasi): void
    {
        if (auth('penyewa')->check() && (int) $reservasi->id_penyewa !== (int) auth('penyewa')->id()) {
            abort(403, 'Anda tidak memiliki izin untuk mengakses data reservasi ini.');
        }
    }

    /**
     * HTTP Client standar ke Midtrans dengan timeout & verifikasi SSL ketat di production
     */
    private function midtransHttp(): PendingRequest
    {
        return Http::withBasicAuth((string) config('midtrans.server_key'), '')
            ->acceptJson()
            ->timeout(15)
            ->when(!config('midtrans.is_production'), fn ($http) => $http->withoutVerifying());
    }
}