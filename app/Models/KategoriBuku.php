<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class KategoriBuku extends Model
{
    use HasFactory;

    protected $table = 'kategori_bukus';


    protected $fillable = [
        'nama_kategori',
    ];

    // Kategori ↔ Buku
    public function bukus(): BelongsToMany
    {
        return $this->belongsToMany(Buku::class, 'buku_kategori');
    }
}
