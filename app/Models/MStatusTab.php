<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MStatusTab extends Model
{
    use HasFactory;

    protected $table = 'm_status_tab';

    protected $primaryKey = 'id';
    public $incrementing = true;
    protected $keyType = 'int';
    public $timestamps = false;

    protected $fillable = [
        'title',
        'color'
    ];

    public function transactions()
    {
        return $this->hasMany(TTransactionTab::class, 'm_status_tab_id');
    }
}
