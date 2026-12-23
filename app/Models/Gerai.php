<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Gerai extends Model
{
    protected $fillable = [
        'user_id',
        'nama_gerai',
        'tagline',
        'tahun_berdiri',
        'alamat',
        'latitude',
        'longitude',
        'wa',
        'telepon',
        'status_buka',
        'jadwal',
        'layanan',
        'fasilitas',
        'foto_utama',
        'galeri',
        'rekening_bank',
        'nama_rekening',
    ];

    protected $casts = [
        'status_buka' => 'boolean',
        'jadwal'      => 'array',
        'layanan'     => 'array',
        'fasilitas'   => 'array',
        'galeri'      => 'array',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
