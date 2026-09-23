<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MitraTransaction extends Model
{
    protected $fillable = [
        'mitra_id', 'mitra_order_id', 'reference_no', 'transaction_type',
        'gross_amount', 'admin_fee', 'net_amount', 'status', 'settled_at',
    ];

    protected $casts = ['settled_at' => 'datetime'];

    protected static function booted()
    {
        static::creating(function ($trx) {
            $trx->reference_no = $trx->reference_no ?: 'TRX-' . strtoupper(uniqid());
            $trx->net_amount = $trx->net_amount ?: ($trx->gross_amount - $trx->admin_fee);
        });
    }

    public function mitra()
    {
        return $this->belongsTo(Mitra::class);
    }

    public function order()
    {
        return $this->belongsTo(MitraOrder::class, 'mitra_order_id');
    }
}
