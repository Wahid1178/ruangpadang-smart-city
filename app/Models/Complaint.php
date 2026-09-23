<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Complaint extends Model
{
    protected $fillable = [
        'ticket_no', 'reporter_name', 'category', 'description', 'location',
        'opd_directory_id', 'priority', 'status', 'sla_due_at', 'resolved_at',
    ];

    protected $casts = ['sla_due_at' => 'datetime', 'resolved_at' => 'datetime'];

    protected static function booted()
    {
        static::creating(function ($c) {
            $c->ticket_no = $c->ticket_no ?: 'ADU-' . strtoupper(uniqid());
        });
    }

    public function opd()
    {
        return $this->belongsTo(OpdDirectory::class, 'opd_directory_id');
    }

    public function getIsOverdueAttribute(): bool
    {
        return $this->sla_due_at && now()->greaterThan($this->sla_due_at) && !$this->resolved_at;
    }
}
