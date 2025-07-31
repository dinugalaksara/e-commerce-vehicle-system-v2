<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Vehicle;
use App\Models\VehicleStatus;

class VehicleStatusController extends Controller
{
    public function create()
    {
        $vehicles = Vehicle::all();
        return view('auth.vehiclestatusform', compact('vehicles'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'vehicle_id' => 'required|exists:vehicles,id',
            'status' => 'required|string|max:255',
            'remarks' => 'nullable|string',
        ]);

        VehicleStatus::create($request->all());

        return redirect()->back()->with('success', 'Vehicle status updated successfully!');
    }
}
