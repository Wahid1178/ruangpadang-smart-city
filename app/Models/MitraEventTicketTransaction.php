<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MitraEventTicketTransaction extends Model
{
    protected $fillable = [
        'ticket_code', 'mitra_event_id', 'mitra_event_ticket_id', 'buyer_name',
        'buyer_phone', 'buyer_email', 'quantity', 'total_price', 'payment_status', 'checked_in_at',
    ];

    protected $casts = ['checked_in_at' => 'datetime'];

    protected static function booted()
    {
        static::creating(function ($trx) {
            $trx->ticket_code = $trx->ticket_code ?: 'TIX-' . strtoupper(uniqid());
        });
    }

    public function event()
    {
        return $this->belongsTo(MitraEvent::class, 'mitra_event_id');
    }

    public function ticket()
    {
        return $this->belongsTo(MitraEventTicket::class, 'mitra_event_ticket_id');
    }
}
