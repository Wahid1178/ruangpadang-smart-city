<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MitraOrderItem extends Model
{
    protected $fillable = [
        'mitra_order_id', 'mitra_product_id', 'product_name', 'qty', 'price', 'subtotal', 'notes',
    ];

    public function order()
    {
        return $this->belongsTo(MitraOrder::class, 'mitra_order_id');
    }

    public function product()
    {
        return $this->belongsTo(MitraProduct::class, 'mitra_product_id');
    }
}
