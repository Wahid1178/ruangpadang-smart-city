<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Destinasi extends Model
{
    use HasFactory;

    protected $table = 'destinasis';

    protected $fillable = [
        'nama',
        'slug',
        'kategori',
        'lokasi',
        'kecamatan',
        'deskripsi',
        'deskripsi_singkat',
        'gambar',
        'rating',
        'jumlah_ulasan',
        'jam_buka',
        'jam_tutup',
        'harga_tiket',
        'is_gratis',
        'fasilitas',
        'status',
    ];

    protected $casts = [
        'fasilitas' => 'array',
        'is_gratis' => 'boolean',
        'rating' => 'float',
        'harga_tiket' => 'integer',
    ];

    public function getRouteKeyName()
    {
        return 'slug';
    }
}
