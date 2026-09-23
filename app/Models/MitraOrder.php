<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MitraOrder extends Model
{
    protected $fillable = [
        'order_code', 'mitra_id', 'customer_name', 'customer_phone', 'order_type',
        'unit_reference', 'reservation_date', 'reservation_time', 'guest_count',
        'status', 'payment_status', 'payment_method', 'total_amount', 'notes',
    ];

    protected $casts = [
        'reservation_date' => 'date',
        'total_amount' => 'decimal:2',
    ];

    protected static function booted()
    {
        static::creating(function ($order) {
            $order->order_code = $order->order_code ?: 'ORD-' . strtoupper(uniqid());
        });
    }

    public function mitra()
    {
        return $this->belongsTo(Mitra::class);
    }

    public function items()
    {
        return $this->hasMany(MitraOrderItem::class);
    }

    public function transaction()
    {
        return $this->hasOne(MitraTransaction::class);
    }
}
