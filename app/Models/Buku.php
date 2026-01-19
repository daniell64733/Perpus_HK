<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Buku extends Model
{
    use HasFactory;

    protected $table = 'bukus';


    protected $fillable = [
        'kode_buku',
        'judul',
        'penulis',
        'penerbit',
        'tahun_terbit',
        'stok',
    ];

    // Buku ↔ Kategori (M:N)
    public function kategoris(): BelongsToMany
    {
        return $this->belongsToMany(KategoriBuku::class, 'buku_kategori');
    }

    // Buku → Detail Peminjaman
    public function peminjamanDetails(): HasMany
    {
        return $this->hasMany(PeminjamanDetail::class);
    }
}
