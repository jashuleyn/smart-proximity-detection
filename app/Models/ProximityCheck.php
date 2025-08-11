<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProximityCheck extends Model
{
    protected $fillable = [
        'lat',
        'lng', 
        'radius',
        'distance',
        'status'
    ];
}