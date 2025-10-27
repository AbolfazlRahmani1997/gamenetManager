<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Timeslot extends Model
{
    use SoftDeletes;


    protected $fillable = [
        'device_id', 'start_at', 'end_at', 'status'
    ];


    protected $casts = [
        'start_at' => 'datetime',
        'end_at' => 'datetime'
    ];


    public function device() { return $this->belongsTo(Device::class); }
    public function reservation() { return $this->hasOne(Reservation::class); }
}
