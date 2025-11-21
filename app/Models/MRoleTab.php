<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MRoleTab extends Model
{
    use HasFactory;

    protected $table = 'm_role_tab';

    protected $primaryKey = 'id';
    public $incrementing = true;
    protected $keyType = 'int';
    public $timestamps = false;

    protected $fillable = [
        'title'
    ];

    public function users()
    {
        return $this->hasMany(User::class, 'm_role_tab_id');
    }
}