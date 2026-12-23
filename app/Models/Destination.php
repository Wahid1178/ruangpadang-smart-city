<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Destination extends Model
{
    protected $fillable = [
    'name',
    'category',
    'kecamatan',
    'description',
    'address',
    'latitude',
    'longitude',
    'cover_image',
    'gallery',
    'status',
    'curated_by',
    'curated_at',
];

    protected $casts = [
    'gallery' => 'array',
    'latitude' => 'float',
    'longitude' => 'float',
    ];

    public function curator()
    {
        return $this->belongsTo(User::class, 'curated_by');
    }
}
