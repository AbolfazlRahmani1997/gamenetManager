<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Game extends Model
{

    public function gameDevices()
    {
        return $this->hasMany(GameDevice::class);
    }

    public function devices()
    {
        return $this->belongsToMany(Device::class, 'game_devices')
            ->using(GameDevice::class)
            ->withPivot('price_per_hour', 'installed_version', 'status');
    }
}
