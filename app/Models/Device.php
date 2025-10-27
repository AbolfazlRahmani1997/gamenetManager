<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Device extends Model
{
    use SoftDeletes;


    protected $fillable = [
        'venue_id', 'name', 'type', 'specs', 'hourly_rate', 'images'
    ];


    protected $casts = [
        'specs' => 'array',
        'images' => 'array'
    ];


    public function venue()
    {
        return $this->belongsTo(Venue::class);
    }

    public function timeslots()
    {
        return $this->hasMany(Timeslot::class);
    }

    public function reservations()
    {
        return $this->hasMany(Reservation::class);
    }

    public function setting()
    {
        return $this->hasOne(DeviceSetting::class);
    }

    public function closures()
    {
        return $this->hasMany(DeviceClosure::class);
    }

    public function gameDevices()
    {
        return $this->hasMany(GameDevice::class);
    }

    public function games()
    {
        return $this->belongsToMany(Game::class, 'game_devices');
    }
}
