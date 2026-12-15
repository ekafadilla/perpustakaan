<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Buku extends Model
{
    protected $table = 'buku';

    protected $primaryKey = 'kd_buku';

    protected $fillable = [
        'judul_buku',
        'tahun_terbit',
        'kd_kategori'
    ];

    protected $casts = [
        'tahun_terbit' => 'integer'
    ];

    public function kategori(): BelongsTo
    {
        return $this->belongsTo(
            Kategori::class,
            'kd_kategori',
            'kd_kategori'
        );
    }
}
