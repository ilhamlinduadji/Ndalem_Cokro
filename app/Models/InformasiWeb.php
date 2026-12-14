<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * @property int $id_informasi
 * @property int $id_admin
 * @property string $kode_halaman
 * @property string $judul_halaman
 * @property string $konten_halaman
 * @property string|null $gambar
 * @property string|null $waktu_perubahan
 */
class InformasiWeb extends Model
{
    protected $table = 'informasi_web';

    protected $primaryKey = 'id_informasi';

    public $timestamps = false;

    protected $fillable = [
        'id_admin', 'kode_halaman', 'judul_halaman',
        'konten_halaman', 'gambar', 'waktu_perubahan',
    ];

    public function admin()
    {
        return $this->belongsTo(Admin::class, 'id_admin', 'id_admin');
    }
}
