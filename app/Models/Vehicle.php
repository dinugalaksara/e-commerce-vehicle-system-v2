<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Vehicle extends Model
{
    // protected $fillable = [
    //     'licensePlate',
    //     'vin',
    //     'make',
    //     'model',
    //     'year',
    //     'vehicleType',
    //     'color',
    //     'mileage',
    //     'ownerName',
    //     'ownerEmail',
    //     'notes',
    // ];

    protected $fillable = [
    'licensePlate', 'vin', 'make', 'model', 'year', 'vehicleType', 
    'color', 'mileage','ownerName','ownerEmail', 'notes', 
   ];

    public function owner()
    {
        return $this->belongsTo(Owner::class);
    }
    public function statuses()
    {
        return $this->hasMany(VehicleStatus::class, 'vehicle_id');
    }

}
