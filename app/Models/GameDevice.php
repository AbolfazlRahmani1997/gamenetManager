<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;


class GameDevice extends Model
{
    protected $fillable = [
        'game_id', 'device_id', 'price_per_hour',
        'installed_version', 'status', 'last_updated_at', 'config'
    ];

    protected $casts = [
        'config' => 'array',
        'last_updated_at' => 'datetime'
    ];

    public function device() { return $this->belongsTo(Device::class); }
    public function game() { return $this->belongsTo(Game::class); }
}
