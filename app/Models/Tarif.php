<?php


namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Tarif extends Model
{
    use HasFactory;

    protected $fillable = [
        'asal', 'tujuan', 'harga_per_kg', 'harga_per_item'
    ];

    protected $table = 'tarifs';
}
