<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

/**
 * @property int $id_reservasi
 * @property int $id_penyewa
 * @property int $id_rumah
 * @property int|null $id_diskon
 * @property int|null $id_admin
 * @property string $kode_booking
 * @property string $tanggal_ci
 * @property string $tanggal_co
 * @property int $jumlah_tamu
 * @property string $total_bayar
 * @property string $harga_per_malam_snapshot
 * @property string $nominal_diskon_snapshot
 * @property string $status_reservasi
 * @property string $created_at
 */
class Reservasi extends Model
{
    protected $table = 'reservasi';

    protected $primaryKey = 'id_reservasi';

    public const UPDATED_AT = null; // Hanya pakai created_at sesuai TPDB

    protected $fillable = [
        'id_penyewa', 'id_rumah', 'id_diskon', 'id_admin', 'kode_booking',
        'tanggal_ci', 'tanggal_co', 'jumlah_tamu', 'total_bayar',
        'harga_per_malam_snapshot', 'nominal_diskon_snapshot', 'status_reservasi',
    ];

    public function penyewa()
    {
        return $this->belongsTo(Penyewa::class, 'id_penyewa', 'id_penyewa');
    }

    public function rumah()
    {
        return $this->belongsTo(Rumah::class, 'id_rumah', 'id_rumah');
    }

    public function diskon()
    {
        return $this->belongsTo(Diskon::class, 'id_diskon', 'id_diskon');
    }

    public function admin()
    {
        return $this->belongsTo(Admin::class, 'id_admin', 'id_admin');
    }

    public function pembayaran()
    {
        return $this->hasMany(Pembayaran::class, 'id_reservasi', 'id_reservasi');
    }

    public function scopeHoldingAvailability(Builder $query): Builder
    {
        return $query->where(function (Builder $query): void {
            $query->where('status_reservasi', 'Lunas')
                ->orWhere(function (Builder $query): void {
                    $query->where('status_reservasi', 'Pending')
                        ->where(function (Builder $query): void {
                            $query->whereDoesntHave('pembayaran')
                                ->orWhereHas('pembayaran', function (Builder $query): void {
                                    $query->where('status_bayar', 'settlement')
                                        ->orWhere(function (Builder $query): void {
                                            $query->where('status_bayar', 'pending')
                                                ->where('expired_at', '>', now());
                                        });
                                });
                        });
                });
        });
    }
}
