<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MitraOperationalHour extends Model
{
    protected $fillable = [
        'mitra_id',
        'day',          // contoh: monday, tuesday, dst
        'open_time',    // contoh: 08:00
        'close_time',   // contoh: 17:00
        'is_closed',    // true/false
    ];

    protected $casts = [
        'is_closed' => 'boolean',
        'open_time' => 'datetime:H:i',
        'close_time' => 'datetime:H:i',
    ];

    public function mitra(): BelongsTo
    {
        return $this->belongsTo(Mitra::class);
    }
}
