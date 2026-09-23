<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Kuliner extends Model
{
    public function ulasans()
{
    return $this->morphMany(\App\Models\Ulasan::class, 'ulasanable')->latest();
}
}
