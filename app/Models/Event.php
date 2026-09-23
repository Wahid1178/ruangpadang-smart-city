<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Event extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'slug',
        'organizer_name',
        'tagline',
        'description',
        'venue_name',
        'address',
        'latitude',
        'longitude',
        'banner_url',
        'start_date',
        'end_date',
        'daily_start_time',
        'daily_end_time',
        'is_national_calendar',
        'status',
    ];

    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
        'is_national_calendar' => 'boolean',
    ];

    public function getRouteKeyName()
    {
        return 'slug';
    }

    public function ticketTypes()
    {
        return $this->hasMany(EventTicketType::class);
    }

    public function bookings()
    {
        return $this->hasMany(EventBooking::class);
    }
}
