<?php
// File: app/Models/TBarang.php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TBarang extends Model
{
    use HasFactory;

    protected $table = 't_barang_tab';

    protected $fillable = [
    'code_barang',
    'title',
    'users_tab_id',
    'm_category_tab_id',
    'notes',
    'jumlah',
    'berat',
    'asal',
    'tujuan',
    'asal_latitude',
    'asal_longitude',
    'tujuan_latitude',
    'tujuan_longitude',
    'estimasi_tarif',
    'file_barang'
];


    // Relasi ke user (pemilik barang)
    public function user()
    {
        return $this->belongsTo(User::class, 'users_tab_id');
    }
    // Tambahan: relasi ke pelanggan (pemilik barang)
    public function pelanggan()
    {
        return $this->belongsTo(User::class, 'users_tab_id');
    }

    // Relasi ke kategori barang
    public function category()
    {
        return $this->belongsTo(MCategoryTab::class, 'm_category_tab_id');
    }

    // Relasi ke transaksi pengiriman barang ini
    public function transactions()
    {
        return $this->hasMany(TTransactionTab::class, 't_barang_tab_id');
    }
}
