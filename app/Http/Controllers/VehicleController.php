<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Vehicle;


class VehicleController extends Controller
{
  public function index()
{
    $vehicles = Vehicle::all(); // You can pass data later if needed
   return view('vehicle-list', compact('vehicles'));
}

public function register(Request $request)
{
    $validated = $request->validate([
        'licensePlate' => 'required|string',
        'vin' => 'required|string',
        'make' => 'required|string',
        'model' => 'required|string',
        'year' => 'required|integer',
        'vehicleType' => 'required|string',
        'color' => 'required|string',
        'mileage' => 'required|integer',
        'ownerName' => 'required|string',
        'ownerEmail' => 'required|email',
        'notes' => 'nullable|string',
    ]);

    // Map to your database columns
    $vehicleData = [
        'vin' => $validated['vin'],
        'vehicle_type' => $validated['vehicleType'],
        'color' => $validated['color'],
        'current_mileage' => $validated['mileage'],
        'owner_name' => $validated['ownerName'],
        'owner_email' => $validated['ownerEmail'],
        'notes' => $validated['notes'] ?? null,
        // Add other fields you want to store
    ];

    Vehicle::create($vehicleData);

    return response()->json(['message' => 'Vehicle registered successfully']);
}
}





?>