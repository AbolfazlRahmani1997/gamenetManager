<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DeviceSetting extends Model
{
    protected $fillable = [ 'device_id', 'open_time', 'close_time', 'duration_minutes', 'auto_generate' ];


    public function device() { return $this->belongsTo(Device::class); }
}
