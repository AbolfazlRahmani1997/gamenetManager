<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Reservation extends Model
{
    use SoftDeletes;


    protected $fillable = [
        'user_id', 'venue_id', 'device_id', 'timeslot_id', 'amount', 'status', 'payment_provider', 'payment_ref'
    ];


    public function user() { return $this->belongsTo(User::class); }
    public function venue() { return $this->belongsTo(Venue::class); }
    public function device() { return $this->belongsTo(Device::class); }
    public function timeslot() { return $this->belongsTo(Timeslot::class); }
    public function payment() { return $this->hasOne(Payment::class); }
}
