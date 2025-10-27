<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;


class FreeSlice extends Model
{
    protected $fillable = [
        'device_id','date','start_at','end_at','status','timeslot_id'
    ];

    protected $casts = [
        'start_at' => 'datetime',
        'end_at' => 'datetime',
        'date' => 'date',
    ];

    public function device() { return $this->belongsTo(Device::class); }
    public function timeslot() { return $this->belongsTo(Timeslot::class); }
}
