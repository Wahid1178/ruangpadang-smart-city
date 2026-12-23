<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

/** Katalog makanan khas Minang (laporan Bulan Derby, Tabel 3.25 / UC-10). */
class MakananKhas extends Model
{
    protected $table = 'makanan_khas';

    protected $fillable = ['nama', 'slug', 'asal_daerah', 'deskripsi', 'gambar'];

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function menus(): HasMany
    {
        return $this->hasMany(Menu::class, 'makanan_khas_id');
    }

    public function getGambarUrlAttribute(): string
    {
        return $this->gambar ? media_url($this->gambar) : asset('images/seed/site-kuliner.jpg');
    }
}
