<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MitraEventTicket extends Model
{
    protected $fillable = [
        'mitra_event_id', 'name', 'price', 'quota', 'sold',
        'sales_start', 'sales_end', 'status',
    ];

    protected $casts = [
        'sales_start' => 'datetime',
        'sales_end' => 'datetime',
        'price' => 'decimal:2',
    ];

    public function event()
    {
        return $this->belongsTo(MitraEvent::class, 'mitra_event_id');
    }

    public function transactions()
    {
        return $this->hasMany(MitraEventTicketTransaction::class);
    }

    public function getRemainingAttribute(): int
    {
        return max(0, $this->quota - $this->sold);
    }
}
