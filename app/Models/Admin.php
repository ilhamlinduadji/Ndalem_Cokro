<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;

/**
 * @property int $id_admin
 * @property string $username
 * @property string $password
 * @property string $email
 * @property string $role
 */
class Admin extends Authenticatable
{
    protected $table = 'admin';

    protected $primaryKey = 'id_admin';

    public $timestamps = false;

    protected $fillable = ['username', 'password', 'email', 'role'];

    protected $hidden = ['password'];

    public function rumah()
    {
        return $this->hasMany(Rumah::class, 'id_admin', 'id_admin');
    }

    public function fasilitas()
    {
        return $this->hasMany(Fasilitas::class, 'id_admin', 'id_admin');
    }

    public function diskon()
    {
        return $this->hasMany(Diskon::class, 'id_admin', 'id_admin');
    }

    public function informasiWeb()
    {
        return $this->hasMany(InformasiWeb::class, 'id_admin', 'id_admin');
    }

    public function blokirJadwal()
    {
        return $this->hasMany(BlokirJadwal::class, 'id_admin', 'id_admin');
    }

    public function reservasi()
    {
        return $this->hasMany(Reservasi::class, 'id_admin', 'id_admin');
    }
}
