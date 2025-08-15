<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Vehicle;

class VehicleRegisterFormController extends Controller
{
    public function create()
    {
        return view('auth.vehicleregisterform'); // your Blade view name here
    }

    // public function store(Request $request)
    // {
    //     // your validation and storing logic
    // }

    public function store(Request $request)
{
    $validated = $request->validate([
        'licensePlate' => 'required|string|max:20|unique:vehicles,licensePlate',
        'vin' => 'nullable|string|max:50|unique:vehicles,vin',
        'make' => 'required|string|max:50',
        'model' => 'required|string|max:50',
        'year' => 'required|integer|between:1900,2099',
        'vehicleType' => 'required|string|max:20',
        'color' => 'nullable|string|max:30',
        'mileage' => 'nullable|integer|min:0',

        'ownerName' => 'required|string|max:100',
        'ownerEmail' => 'nullable|email|max:100',

        'notes' => 'nullable|string|max:500',
    ]);

    // You’ll need an Owner model too if you want to save owner info
    $owner = \App\Models\Owner::firstOrCreate(
        ['email' => $validated['ownerName']],
        ['name' => $validated['ownerEmail']]
    );


    Vehicle::create([
    'licensePlate' => $validated['licensePlate'],
    'vin' => $validated['vin'],
    'make' => $validated['make'],
    'model' => $validated['model'],
    'year' => $validated['year'],
    'vehicleType' => $validated['vehicleType'],
    'color' => $validated['color'],
    'mileage' => $validated['mileage'] ?? 0,
    'ownerName' => $validated['ownerName'],
    'ownerEmail' => $validated['ownerEmail'] ?? null,
    'ownerPhone' => $validated['ownerPhone'] ?? null,
    'ownerAddress' => $validated['ownerAddress'] ?? null,
]);


    return redirect()->back()->with('success', 'Vehicle registered successfully!');
}

}
