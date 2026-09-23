<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class EventBooking extends Model
{
    use HasFactory;

    protected $fillable = [
    'event_id', 'booking_code', 'nama_pemesan', 'nik', 'email', 'phone',
    'total_amount', 'payment_method', 'payment_status', 'paid_at', 'status'
];

    protected $casts = [
        'total_amount' => 'decimal:2',
        'platform_fee' => 'decimal:2',
        'tax_amount' => 'decimal:2',
        'paid_at' => 'datetime',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function event()
{
    return $this->belongsTo(Event::class);
}

public function ticketItems()
{
    return $this->hasMany(EventTicketItem::class, 'booking_id');
}

    // Helper status
    public function isPaid(): bool
    {
        return $this->payment_status === 'paid';
    }
}
