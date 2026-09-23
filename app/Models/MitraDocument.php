<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MitraDocument extends Model
{
    protected $fillable = [
        'mitra_id', 'document_type', 'file_name', 'file_path',
        'status', 'notes', 'verified_by', 'verified_at',
    ];

    protected $casts = ['verified_at' => 'datetime'];

    public function mitra()
    {
        return $this->belongsTo(Mitra::class);
    }

    public function verifier()
    {
        return $this->belongsTo(User::class, 'verified_by');
    }
}
