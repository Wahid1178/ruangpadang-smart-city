<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Mitra extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'user_id', 'mitra_category_id', 'business_name', 'brand_name', 'owner_name',
        'business_type', 'nib', 'is_halal_certified', 'halal_cert_number', 'description',
        'kecamatan', 'address', 'latitude', 'longitude', 'phone', 'whatsapp', 'email',
        'logo_path', 'cover_path', 'verification_status', 'verification_score',
        'rejection_reason', 'verified_by', 'verified_at', 'status',
    ];

    protected $casts = [
        'is_halal_certified' => 'boolean',
        'verified_at' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function category()
    {
        return $this->belongsTo(MitraCategory::class, 'mitra_category_id');
    }

    public function verifier()
    {
        return $this->belongsTo(User::class, 'verified_by');
    }

    public function documents()
    {
        return $this->hasMany(MitraDocument::class);
    }

    public function operationalHours()
    {
        return $this->hasMany(MitraOperationalHour::class);
    }

    public function products()
{
    return $this->hasMany(\App\Models\MitraProduct::class);
}

    public function orders()
    {
        return $this->hasMany(MitraOrder::class);
    }

    // app/Models/Mitra.php
public function events()
{
    return $this->hasMany(\App\Models\MitraEvent::class);
}

    public function reviews()
{
    return $this->hasMany(\App\Models\MitraReview::class);
}

    public function transactions()
    {
        return $this->hasMany(MitraTransaction::class);
    }

    public function scopeApproved($query)
    {
        return $query->where('verification_status', 'approved');
    }

    public function getAverageRatingAttribute(): float
    {
        return round($this->reviews()->where('status', 'published')->avg('rating') ?? 0, 1);
    }

    public function getDocumentCompletenessAttribute(): string
    {
        $total = $this->documents()->count();
        $verified = $this->documents()->where('status', 'verified')->count();
        return "{$verified}/{$total}";
    }
}
