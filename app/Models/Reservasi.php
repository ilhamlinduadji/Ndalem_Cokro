<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Reservasi extends Model
{
    protected $table = 'reservasi';
    protected $primaryKey = 'id_reservasi';
    const UPDATED_AT = null; // Hanya pakai created_at sesuai TPDB

    protected $fillable = [
        'id_penyewa', 'id_rumah', 'id_diskon', 'id_admin', 'kode_booking',
        'tanggal_ci', 'tanggal_co', 'jumlah_tamu', 'total_bayar',
        'harga_per_malam_snapshot', 'nominal_diskon_snapshot', 'status_reservasi',
    ];

    public function penyewa()    { return $this->belongsTo(Penyewa::class, 'id_penyewa', 'id_penyewa'); }
    public function rumah()      { return $this->belongsTo(Rumah::class, 'id_rumah', 'id_rumah'); }
    public function diskon()     { return $this->belongsTo(Diskon::class, 'id_diskon', 'id_diskon'); }
    public function admin()      { return $this->belongsTo(Admin::class, 'id_admin', 'id_admin'); }
    public function pembayaran() { return $this->hasMany(Pembayaran::class, 'id_reservasi', 'id_reservasi'); }
}