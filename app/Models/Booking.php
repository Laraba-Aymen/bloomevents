<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
    protected $fillable = [
        'bookingNumber', 'customer_id', 'event_type_id', 'decoration_id', 'eventDate',
        'eventDetails', 'depositAmount', 'budget', 'totalAmount', 'status', 'notes',
        'admin_id', 'wilaya_id', 'commune_id',
    ];

    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

    public function eventType()
    {
        return $this->belongsTo(EventType::class);
    }

    public function decoration()
    {
        return $this->belongsTo(Decoration::class);
    }

    public function admin()
    {
        return $this->belongsTo(Admin::class);
    }

    public function wilaya()
    {
        return $this->belongsTo(Wilaya::class);
    }

    public function commune()
    {
        return $this->belongsTo(Commune::class);
    }

    public function payments()
    {
        return $this->hasMany(Payment::class);
    }

    public function invoices()
    {
        return $this->hasMany(Invoice::class);
    }

    public function contracts()
    {
        return $this->hasMany(Contract::class);
    }

    public function bookingModifications()
    {
        return $this->hasMany(BookingModification::class);
    }

    public function expenses()
    {
        return $this->hasMany(Expense::class);
    }

    public function waitingLists()
    {
        return $this->hasMany(WaitingList::class);
    }
}
