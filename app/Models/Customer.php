<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Laravel\Sanctum\HasApiTokens;

class Customer extends Model
{
    use HasApiTokens;
    protected $fillable = [
        'phone', 'fullName', 'email', 'password', 'username', 'avatar', 'loyaltyPoints',
    ];

    protected $hidden = [
        'password',
    ];

    public function bookings()
    {
        return $this->hasMany(Booking::class);
    }

    public function bookingModifications()
    {
        return $this->hasMany(BookingModification::class);
    }

    public function notifications()
    {
        return $this->hasMany(Notification::class);
    }

    public function reviews()
    {
        return $this->hasMany(Review::class);
    }

    public function waitingLists()
    {
        return $this->hasMany(WaitingList::class);
    }
}
