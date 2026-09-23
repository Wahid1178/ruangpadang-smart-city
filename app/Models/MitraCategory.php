<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MitraCategory extends Model
{
    protected $fillable = ['name', 'slug', 'icon', 'description'];

    public function mitras()
    {
        return $this->hasMany(Mitra::class);
    }
}
