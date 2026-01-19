<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class PeminjamanDetail extends Model
{
    use HasFactory;

    protected $table = 'peminjaman_details';

    public $timestamps = false;

    protected $fillable = [
        'peminjaman_id',
        'buku_id',
        'jumlah',
    ];

    // Detail → Peminjaman
    public function peminjaman(): BelongsTo
    {
        return $this->belongsTo(Peminjaman::class);
    }

    // Detail → Buku
    public function buku(): BelongsTo
    {
        return $this->belongsTo(Buku::class);
    }
}
