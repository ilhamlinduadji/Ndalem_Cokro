<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Diskon extends Model
{
    protected $table = 'diskon';
    protected $primaryKey = 'id_diskon';
    public $timestamps = false;

    protected $fillable = [
        'id_admin', 'kode_diskon', 'nama_diskon', 'tipe_diskon',
        'nilai_potongan', 'status_aktif', 'tanggal_mulai', 'tanggal_selesai',
    ];

    public function admin()     { return $this->belongsTo(Admin::class, 'id_admin', 'id_admin'); }
    public function reservasi() { return $this->hasMany(Reservasi::class, 'id_diskon', 'id_diskon'); }
}