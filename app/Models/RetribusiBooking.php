<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RetribusiBooking extends Model
{
    use HasFactory;

    protected $fillable = [
        'destinasi_id',
        'booking_code',
        'nama_pemesan',
        'nik',
        'email',
        'phone',
        'quantity',
        'harga_satuan',
        'total_amount',
        'payment_method',
        'payment_status',
        'paid_at',
        'status',
    ];

    protected $casts = [
        'paid_at' => 'datetime',
    ];

    public function destinasi()
    {
        return $this->belongsTo(
            Destinasi::class,
            'destinasi_id'
        );
    }
}
