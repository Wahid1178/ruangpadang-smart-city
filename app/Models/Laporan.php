<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Laporan extends Model
{
    protected $table = 'laporans';

    protected $fillable = [
        'ticket_code',
        'category_id',
        'district_id',
        'title',
        'description',
        'sub_district',
        'address_note',
        'latitude',
        'longitude',
        'reporter_name',
        'phone_number',
        'is_anonymous',
        'photo',
        'photos',
        'status',
    ];

    protected $casts = [
        'is_anonymous' => 'boolean',
        'latitude'     => 'float',
        'longitude'    => 'float',
        'photos'       => 'array',
    ];
}
