<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Fasilitas extends Model
{
    protected $table = 'fasilitas';
    protected $primaryKey = 'id_fasilitas';
    public $timestamps = false;

    protected $fillable = ['id_admin', 'nama_fasilitas'];

    public function admin()
    {
        return $this->belongsTo(Admin::class, 'id_admin', 'id_admin');
    }

    public function rumah()
    {
        return $this->belongsToMany(Rumah::class, 'detail_fasilitas', 'id_fasilitas', 'id_rumah');
    }
}