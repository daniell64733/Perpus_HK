<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Peminjaman extends Model
{
    use HasFactory;
    protected $table = 'peminjamans';

    protected $fillable = [
        'anggota_id',
        'tanggal_pinjam',
        'tanggal_kembali',
        'denda',
        'status',
    ];

    // Peminjaman → Anggota
    public function anggota(): BelongsTo
    {
        return $this->belongsTo(Anggota::class);
    }

    // Peminjaman → Detail
    public function details(): HasMany
    {
        return $this->hasMany(PeminjamanDetail::class);
    }

    // Peminjaman → Pengembalian
    public function pengembalian(): HasOne
    {
        return $this->hasOne(Pengembalian::class);
    }
}
