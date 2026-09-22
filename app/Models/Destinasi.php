<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Destinasi extends Model
{
    use HasFactory;

    protected $table = 'destinasis'; // atau 'destinasi' kalau kamu mau singular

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
        'fasilitas' => 'array',      // kalau disimpan sebagai JSON
        'is_gratis' => 'boolean',
        'rating' => 'float',
        'harga_tiket' => 'integer',
    ];

    // Optional: biar slug otomatis dari nama
    public function getRouteKeyName()
    {
        return 'slug';
    }
}
