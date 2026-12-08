<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Rumah extends Model
{
    protected $table = 'rumah';
    protected $primaryKey = 'id_rumah';
    public $timestamps = false;

    protected $fillable = [
        'id_admin', 'nama_rumah', 'harga_per_malam',
        'kapasitas_tamu', 'status_aktif', 'foto_utama', 'deskripsi',
    ];

    public function admin()        { return $this->belongsTo(Admin::class, 'id_admin', 'id_admin'); }
    public function fotoRumah()    { return $this->hasMany(FotoRumah::class, 'id_rumah', 'id_rumah'); }
    public function blokirJadwal() { return $this->hasMany(BlokirJadwal::class, 'id_rumah', 'id_rumah'); }
    public function reservasi()    { return $this->hasMany(Reservasi::class, 'id_rumah', 'id_rumah'); }

    public function fasilitas()
    {
        return $this->belongsToMany(Fasilitas::class, 'detail_fasilitas', 'id_rumah', 'id_fasilitas');
    }
}