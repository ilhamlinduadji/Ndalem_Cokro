<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FotoRumah extends Model
{
    protected $table = 'foto_rumah';
    protected $primaryKey = 'id_foto';
    public $timestamps = false;

    protected $fillable = ['id_rumah', 'url_foto', 'keterangan'];

    public function rumah()
    {
        return $this->belongsTo(Rumah::class, 'id_rumah', 'id_rumah');
    }
}