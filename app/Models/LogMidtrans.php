<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LogMidtrans extends Model
{
    protected $table = 'log_midtrans';
    protected $primaryKey = 'id_log';
    public $timestamps = false;

    protected $fillable = [
        'id_pembayaran', 'transaction_id_midtrans',
        'status_notifikasi', 'payload_response', 'waktu_diterima',
    ];

    protected $casts = [
        'payload_response' => 'array',
    ];

    public function pembayaran()
    {
        return $this->belongsTo(Pembayaran::class, 'id_pembayaran', 'id_pembayaran');
    }
}