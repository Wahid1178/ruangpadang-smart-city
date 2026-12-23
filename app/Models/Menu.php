<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/** Menu usaha kuliner (laporan Bulan Derby, Tabel 3.26). */
class Menu extends Model
{
    protected $table = 'menus';

    protected $fillable = [
        'usaha_id',
        'makanan_khas_id',
        'nama',
        'deskripsi',
        'harga',
        'foto',
        'tersedia',
        'status',
        'catatan_admin',
    ];

    protected $casts = [
        'harga' => 'integer',
        'tersedia' => 'boolean',
    ];

    public function usaha(): BelongsTo
    {
        return $this->belongsTo(Usaha::class);
    }

    public function makananKhas(): BelongsTo
    {
        return $this->belongsTo(MakananKhas::class, 'makanan_khas_id');
    }

    public function getFotoUrlAttribute(): ?string
    {
        if ($this->foto) {
            return media_url($this->foto);
        }

        return $this->makananKhas?->gambar_url;
    }

    public function getHargaLabelAttribute(): string
    {
        return 'Rp' . number_format((int) $this->harga, 0, ',', '.');
    }
}
