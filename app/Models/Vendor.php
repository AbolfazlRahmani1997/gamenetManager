<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Vendor extends Model
{
    use SoftDeletes;


    protected $fillable = [
        'owner_id', 'name', 'address', 'city', 'lat', 'lng', 'phone', 'verified'
    ];


    public function owner() { return $this->belongsTo(User::class, 'owner_id'); }
    public function devices() { return $this->hasMany(Device::class); }
    public function reservations() { return $this->hasMany(Reservation::class); }
}
