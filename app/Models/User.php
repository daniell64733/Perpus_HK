<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    // User → Anggota (1 : 1)
    public function anggota(): HasOne
    {
        return $this->hasOne(Anggota::class);
    }

    // Helper role
    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }
}
