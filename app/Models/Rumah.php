<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * @property int $id_rumah
 * @property int $id_admin
 * @property string $nama_rumah
 * @property string $harga_per_malam
 * @property int $kapasitas_tamu
 * @property bool $status_aktif
 * @property string $foto_utama
 * @property string|null $deskripsi
 */
class Rumah extends Model
{
    protected $table = 'rumah';

    protected $primaryKey = 'id_rumah';

    public $timestamps = false;

    protected $fillable = [
        'id_admin', 'nama_rumah', 'harga_per_malam',
        'kapasitas_tamu', 'status_aktif', 'foto_utama', 'deskripsi',
    ];

    public function admin()
    {
        return $this->belongsTo(Admin::class, 'id_admin', 'id_admin');
    }

    public function fotoRumah()
    {
        return $this->hasMany(FotoRumah::class, 'id_rumah', 'id_rumah');
    }

    public function blokirJadwal()
    {
        return $this->hasMany(BlokirJadwal::class, 'id_rumah', 'id_rumah');
    }

    public function reservasi()
    {
        return $this->hasMany(Reservasi::class, 'id_rumah', 'id_rumah');
    }

    public function fasilitas()
    {
        return $this->belongsToMany(Fasilitas::class, 'detail_fasilitas', 'id_rumah', 'id_fasilitas');
    }
}
