<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class EventTicketType extends Model
{
    use HasFactory;

    protected $fillable = [
        'event_id',
        'name',
        'price',
        'quota',
        'sold_count',
        'perks',
        'gate_access',
        'sales_start_at',
        'sales_end_at',
        'is_active',
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'sales_start_at' => 'datetime',
        'sales_end_at' => 'datetime',
        'is_active' => 'boolean',
    ];

    public function event(): BelongsTo
    {
        return $this->belongsTo(Event::class);
    }

    public function ticketItems(): HasMany
    {
        return $this->hasMany(EventTicketItem::class, 'ticket_type_id');
    }

    // Helper: sisa kuota
    public function getRemainingQuotaAttribute()
    {
        return $this->quota - $this->sold_count;
    }
}
