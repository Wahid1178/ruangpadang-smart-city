<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Wisata extends Model
{
    use HasFactory;

    protected $fillable = [
        'nama', 'slug', 'deskripsi', 'sejarah', 'kategori', 'alamat',
        'latitude', 'longitude',
        'retribusi_domestik', 'retribusi_anak', 'retribusi_mancanegara',
        'parkir_motor', 'parkir_mobil',
        'jam_buka', 'foto_url', 'status',
    ];

    public function ulasans()
    {
        return $this->morphMany(\App\Models\Ulasan::class, 'ulasanable')
            ->where('status', 'terbit')
            ->latest();
    }
}
