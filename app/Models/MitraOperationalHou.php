<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MitraOperationalHour extends Model
{
    protected $fillable = ['mitra_id', 'day_of_week', 'open_time', 'close_time', 'is_closed'];

    protected $casts = ['is_closed' => 'boolean'];

    public function mitra()
    {
        return $this->belongsTo(Mitra::class);
    }
}
