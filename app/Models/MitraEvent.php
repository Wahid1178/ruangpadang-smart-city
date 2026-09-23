<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class MitraEvent extends Model
{
    protected $fillable = [
        'mitra_id', 'title', 'slug', 'description', 'category', 'location',
        'start_date', 'end_date', 'cover_image', 'capacity', 'status',
    ];

    protected $casts = [
        'start_date' => 'datetime',
        'end_date' => 'datetime',
    ];

    protected static function booted()
    {
        static::creating(function ($event) {
            $event->slug = $event->slug ?: Str::slug($event->title) . '-' . Str::random(5);
        });
    }

    public function mitra()
    {
        return $this->belongsTo(Mitra::class);
    }

    public function tickets()
    {
        return $this->hasMany(MitraEventTicket::class);
    }

    public function getTotalSoldAttribute(): int
    {
        return $this->tickets()->sum('sold');
    }
}
