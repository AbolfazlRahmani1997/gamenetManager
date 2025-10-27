<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DeviceClosure extends Model
{
    protected $fillable = [ 'device_id', 'date', 'reason' ];


    public function device() { return $this->belongsTo(Device::class); }
}
