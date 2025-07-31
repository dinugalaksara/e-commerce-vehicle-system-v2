<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Vehicle extends Model
{
    protected $fillable = [
        'licensePlate',
        'vin',
        'make',
        'model',
        'year',
        'vehicleType',
        'color',
        'mileage',
        'ownerName',
        'ownerEmail',
        'notes',
    ];
}
