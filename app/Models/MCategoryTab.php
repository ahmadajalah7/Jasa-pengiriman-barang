<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MCategoryTab extends Model
{
    use HasFactory;

    protected $table = 'm_category_tab';

    protected $fillable = [
        'title',
        'isActive',
        'created_at',
        'updated_at'
    ];

    protected $casts = [
        'isActive' => 'boolean',
    ];

    public function barangs()
    {
        return $this->hasMany(TBarang::class, 't_barang_tab_id');
    }
};
