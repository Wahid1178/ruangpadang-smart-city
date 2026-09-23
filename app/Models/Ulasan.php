<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphTo;

class Ulasan extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id', 'ulasanable_id', 'ulasanable_type',
        'rating', 'judul', 'isi',
        'waktu_kunjungan', 'pengeluaran', 'rombongan', 'status',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function ulasanable(): MorphTo
    {
        return $this->morphTo();
    }
}
