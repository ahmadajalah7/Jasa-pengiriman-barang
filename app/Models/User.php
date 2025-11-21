<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'm_role_tab_id',
        'latitude',
        'longitude',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
    ];

    public function role()
    {
        return $this->belongsTo(MRoleTab::class, 'm_role_tab_id');
    }

    public function barangs()
    {
        return $this->hasMany(TBarangTab::class, 'users_tab_id');
    }

    public function transactions()
    {
        return $this->hasMany(TTransactionTab::class, 'users_tab_id');
    }

    // Helper method untuk check role
    public function hasRole($role)
    {
        return $this->role && strtolower($this->role->title) === strtolower($role);
    }
}
