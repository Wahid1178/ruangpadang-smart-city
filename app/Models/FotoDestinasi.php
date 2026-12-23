<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FotoDestinasi extends Model
{
    protected $table = 'foto_destinasi';
    protected $fillable = ['destinasi_id', 'path', 'is_sampul'];
    protected $casts = ['is_sampul' => 'boolean'];

    public function destinasi() { return $this->belongsTo(Destinasi::class); }
    public function getUrlAttribute(): string { return media_url($this->path); }
}
