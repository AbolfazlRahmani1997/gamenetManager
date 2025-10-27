<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Venue extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'owner_id',
        'name',
        'address',
        'city',
        'lat',
        'lng',
        'phone',
        'verified',
    ];

    /*
    |--------------------------------------------------------------------------
    | روابط (Relationships)
    |--------------------------------------------------------------------------
    */

    // صاحب مجموعه
    public function owner()
    {
        return $this->belongsTo(User::class, 'owner_id');
    }

    // دستگاه‌های این مجموعه
    public function devices()
    {
        return $this->hasMany(Device::class);
    }

    // رزروهایی که برای دستگاه‌های این مجموعه انجام شدن
    public function reservations()
    {
        return $this->hasMany(Reservation::class);
    }

    /*
    |--------------------------------------------------------------------------
    | Accessors / Helpers
    |--------------------------------------------------------------------------
    */

    // آدرس کامل
    public function getFullAddressAttribute(): string
    {
        return "{$this->address}, {$this->city}";
    }
}
