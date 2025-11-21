<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\User;

class TTransactionTab extends Model
{
    use HasFactory;

    protected $table = 't_transaction_tab';

protected $fillable = [
    't_barang_tab_id',
    'users_tab_id',
    'driver_id',
    'no_polisi',
    'status_ref',
    'status_active',
    'm_status_tab_id',
    'notes',
    'metode_pembayaran',
    'status_pembayaran',
    'status_verifikasi',
    'bukti_pengiriman',
    'bukti_pembayaran',
    'status_pelanggan',
    'tarif_id',
    'latitude',
    'longitude',
    // tambahkan ini
    'asal_latitude',
    'asal_longitude',
    'tujuan_latitude',
    'tujuan_longitude',
];



    public function barang()
    {
        return $this->belongsTo(TBarang::class, 't_barang_tab_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'users_tab_id');
    }

    public function status()
    {
        return $this->belongsTo(MStatusTab::class, 'm_status_tab_id');
    }

    public function tarif()
    {
        return $this->belongsTo(Tarif::class, 'tarif_id');
    }

    public function driver()
    {
        return $this->belongsTo(User::class, 'driver_id');
    }


}
