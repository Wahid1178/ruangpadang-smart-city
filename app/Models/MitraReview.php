<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MitraReview extends Model
{
    protected $fillable = [
        'mitra_id', 'reviewer_name', 'reviewer_avatar', 'rating',
        'comment', 'reply', 'replied_at', 'status',
    ];

    protected $casts = ['replied_at' => 'datetime'];

    public function mitra()
    {
        return $this->belongsTo(Mitra::class);
    }
}
