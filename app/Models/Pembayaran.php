<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * @property int $id_pembayaran
 * @property int $id_reservasi
 * @property string $order_id_midtrans
 * @property string $jumlah_bayar
 * @property string|null $metode_pembayaran
 * @property string $status_bayar
 * @property string|null $waktu_transaksi
 * @property string $expired_at
 * @property string|null $snap_token
 */
class Pembayaran extends Model
{
    protected $table = 'pembayaran';

    protected $primaryKey = 'id_pembayaran';

    public $timestamps = false;

    protected $fillable = [
        'id_reservasi', 'order_id_midtrans', 'jumlah_bayar',
        'metode_pembayaran', 'status_bayar', 'waktu_transaksi',
        'expired_at', 'snap_token',
    ];

    public function reservasi()
    {
        return $this->belongsTo(Reservasi::class, 'id_reservasi', 'id_reservasi');
    }

    public function logMidtrans()
    {
        return $this->hasMany(LogMidtrans::class, 'id_pembayaran', 'id_pembayaran');
    }
}
