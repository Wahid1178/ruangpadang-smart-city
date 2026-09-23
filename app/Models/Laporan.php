<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Laporan extends Model
{
    use HasFactory;

    protected $fillable = [
        'category_id',
        'district_id',
        'title',
        'description',
        'location',
        'latitude',
        'longitude',
        'photo',
        'status',
    ];
}
