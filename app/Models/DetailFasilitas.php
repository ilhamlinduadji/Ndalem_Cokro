<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DetailFasilitas extends Model
{
    protected $table = 'detail_fasilitas';
    protected $primaryKey = 'id_detail_fasilitas';
    public $timestamps = false;

    protected $fillable = ['id_rumah', 'id_fasilitas'];

    public function rumah()     { return $this->belongsTo(Rumah::class, 'id_rumah', 'id_rumah'); }
    public function fasilitas() { return $this->belongsTo(Fasilitas::class, 'id_fasilitas', 'id_fasilitas'); }
}