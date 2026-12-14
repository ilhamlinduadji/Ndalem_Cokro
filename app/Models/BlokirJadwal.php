<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * @property int $id_blokir
 * @property int $id_rumah
 * @property int $id_admin
 * @property string $tanggal_mulai
 * @property string $tanggal_selesai
 * @property string $alasan_blokir
 */
class BlokirJadwal extends Model
{
    protected $table = 'blokir_jadwal';

    protected $primaryKey = 'id_blokir';

    public $timestamps = false;

    protected $fillable = [
        'id_rumah', 'id_admin', 'tanggal_mulai', 'tanggal_selesai', 'alasan_blokir',
    ];

    public function rumah()
    {
        return $this->belongsTo(Rumah::class, 'id_rumah', 'id_rumah');
    }

    public function admin()
    {
        return $this->belongsTo(Admin::class, 'id_admin', 'id_admin');
    }
}
