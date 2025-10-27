<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    protected $fillable = [
        'reservation_id', 'amount', 'status', 'provider', 'provider_ref', 'payload'
    ];


    protected $casts = [ 'payload' => 'array' ];


    public function reservation() { return $this->belongsTo(Reservation::class); }
}
