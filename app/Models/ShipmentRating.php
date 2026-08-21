<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ShipmentRating extends Model
{
    protected $fillable = ['tracking_code', 'rating'];

    protected $casts = [
        'rating' => 'integer',
    ];
}
