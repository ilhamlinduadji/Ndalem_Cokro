<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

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

    public function reservasi()   { return $this->belongsTo(Reservasi::class, 'id_reservasi', 'id_reservasi'); }
    public function logMidtrans() { return $this->hasMany(LogMidtrans::class, 'id_pembayaran', 'id_pembayaran'); }
}