<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class MitraProduct extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'mitra_id', 'name', 'category', 'description', 'price', 'unit',
        'stock', 'sku', 'image_path', 'is_available', 'is_featured',
    ];

    protected $casts = [
        'is_available' => 'boolean',
        'is_featured' => 'boolean',
        'price' => 'decimal:2',
    ];

    public function mitra()
    {
        return $this->belongsTo(Mitra::class);
    }

    public function orderItems()
    {
        return $this->hasMany(MitraOrderItem::class);
    }

    public function scopeAvailable($query)
    {
        return $query->where('is_available', true);
    }
}
