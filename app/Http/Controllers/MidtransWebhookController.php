<?php

namespace App\Http\Controllers;

use App\Models\LogMidtrans;
use App\Models\Pembayaran;
use App\Models\Reservasi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class MidtransWebhookController extends Controller
{
    public function handle(Request $request)
    {
        $payload = $request->all();

        $orderId           = (string) ($payload['order_id'] ?? '');
        $statusCode        = (string) ($payload['status_code'] ?? '');
        $grossAmountRaw    = (string) ($payload['gross_amount'] ?? '');
        $signatureKey      = (string) ($payload['signature_key'] ?? '');
        $transactionStatus = (string) ($payload['transaction_status'] ?? '');
        $fraudStatus       = $payload['fraud_status'] ?? null;

        if ($orderId === '' || $statusCode === '' || $grossAmountRaw === '' || $signatureKey === '' || $transactionStatus === '') {
            return response()->json(['message' => 'Payload tidak lengkap'], 400);
        }

        // 1. Verifikasi Signature Key SHA-512 (timing-attack safe)
        $serverKey = (string) config('midtrans.server_key');
        if ($serverKey === '') {
            return response()->json(['message' => 'Server key belum dikonfigurasi'], 500);
        }

        $expectedSignature = hash('sha512', $orderId . $statusCode . $grossAmountRaw . $serverKey);

        if (!hash_equals($expectedSignature, $signatureKey)) {
            return response()->json(['message' => 'Invalid signature key'], 403);
        }

        // 2. Validasi mata uang
        if (isset($payload['currency']) && strtoupper((string) $payload['currency']) !== 'IDR') {
            return response()->json(['message' => 'Mata uang tidak didukung'], 422);
        }

        // 3. Cari pembayaran
        $pembayaran = Pembayaran::where('order_id_midtrans', $orderId)->first();
        if (!$pembayaran) {
            return response()->json(['message' => 'Pembayaran tidak ditemukan'], 404);
        }

        // 4. Validasi nominal persis (toleransi floating point 0.01)
        if (abs((float) $grossAmountRaw - (float) $pembayaran->jumlah_bayar) > 0.01) {
            return response()->json(['message' => 'Nominal tidak sesuai'], 422);
        }

        // 5. Samarkan signature_key sebelum disimpan ke log_midtrans
        $sanitizedPayload = $payload;
        $sanitizedPayload['signature_key'] = '***REDACTED***';

        DB::transaction(function () use ($pembayaran, $sanitizedPayload, $transactionStatus, $fraudStatus) {
            $lockedPembayaran = Pembayaran::where('id_pembayaran', $pembayaran->id_pembayaran)
                ->lockForUpdate()
                ->firstOrFail();

            $lockedReservasi = Reservasi::where('id_reservasi', $lockedPembayaran->id_reservasi)
                ->lockForUpdate()
                ->firstOrFail();

            // Idempotensi: hindari duplikasi log dari retry webhook Midtrans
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

            // Format nama metode pembayaran (misal: va_bca, qris, gopay, credit_card)
            $metode = $sanitizedPayload['payment_type'] ?? $lockedPembayaran->metode_pembayaran;
            if ($metode === 'bank_transfer' && !empty($sanitizedPayload['va_numbers'][0]['bank'])) {
                $metode = 'va_' . strtolower($sanitizedPayload['va_numbers'][0]['bank']);
            } elseif ($metode === 'bank_transfer' && !empty($sanitizedPayload['permata_va_number'])) {
                $metode = 'va_permata';
            } elseif ($metode === 'echannel') {
                $metode = 'mandiri_bill';
            }

            // Anti-downgrade: status settlement tidak boleh turun kembali ke pending/cancel
            if ($lockedPembayaran->status_bayar !== 'settlement') {
                $lockedPembayaran->update([
                    'status_bayar'      => $statusBayarBaru,
                    'metode_pembayaran' => $metode ? Str::limit($metode, 50, '') : null,
                    'waktu_transaksi'   => $sanitizedPayload['transaction_time'] ?? now(),
                ]);
            }

            // Sinkronkan status reservasi (anti-downgrade dari Lunas)
            if ($statusBayarBaru === 'settlement') {
                $lockedReservasi->update(['status_reservasi' => 'Lunas']);
            } elseif (in_array($statusBayarBaru, ['expire', 'cancel']) && $lockedReservasi->status_reservasi !== 'Lunas') {
                $masihAdaAktif = $lockedReservasi->pembayaran()
                    ->whereIn('status_bayar', ['pending', 'settlement'])
                    ->exists();

                if (!$masihAdaAktif) {
                    $lockedReservasi->update(['status_reservasi' => 'Batal']);
                }
            }
        });

        return response()->json(['message' => 'Webhook berhasil diproses'], 200);
    }
}