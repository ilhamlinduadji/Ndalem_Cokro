<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;

class Penyewa extends Authenticatable
{
    protected $table = 'penyewa';
    protected $primaryKey = 'id_penyewa';
    public $timestamps = false;

    protected $fillable = ['nama', 'email', 'no_hp', 'alamat', 'google_id'];

    public function reservasi()
    {
        return $this->hasMany(Reservasi::class, 'id_penyewa', 'id_penyewa');
    }
}