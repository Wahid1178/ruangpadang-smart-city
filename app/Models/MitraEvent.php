<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MitraEvent extends Model
{
    protected $fillable = [
        'mitra_id',
        'destinasi_id',
        'title',
        'slug',
        'category',
        'description',
        'location',
        'start_date',
        'end_date',
        'quota',
        'price',
        'ticket_types',
        'cover_path',
        'photos',
        'verification_status',
        'rejection_reason',
        'latitude',
        'longitude',
    ];

    protected $casts = [
        'start_date'   => 'date',
        'end_date'     => 'date',
        'price'        => 'decimal:2',
        'quota'        => 'integer',
        'latitude'     => 'float',
        'longitude'    => 'float',
        'ticket_types' => 'array',
        'photos'       => 'array',
    ];

    public function mitra()
    {
        return $this->belongsTo(Mitra::class);
    }
}
