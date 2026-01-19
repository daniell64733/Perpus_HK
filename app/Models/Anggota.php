<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Anggota extends Model
{
    use HasFactory;
    protected $table = 'anggotas';

    protected $fillable = [
        'user_id',
        'nama',
        'nis',
        'kelas',
        'alamat',
        'no_hp',
        'status_aktif',
    ];

    // Anggota → User
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    // Anggota → Peminjaman
    public function peminjamans(): HasMany
    {
        return $this->hasMany(Peminjaman::class);
    }
}
