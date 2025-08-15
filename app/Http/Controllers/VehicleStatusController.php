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

    public function search(Request $request)
    {
        $request->validate([
            'plate_number' => 'required|string|max:20',
        ]);

        $plate = $request->input('plate_number');

        $vehicle = Vehicle::where('licensePlate', $plate)->first();

        $status = null;
        if ($vehicle) {
            $status = $vehicle->statuses()->latest()->first(); // get latest status
        }

        return view('auth.vehiclestatusform', [
            'vehicle' => $vehicle,
            'status' => $status,
            'searched' => true
        ]);
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|string|max:255',
            'remarks' => 'nullable|string|max:500',
        ]);

        $vehicleStatus = VehicleStatus::findOrFail($id);
        $vehicleStatus->update([
            'status' => $request->status,
            'remarks' => $request->remarks,
        ]);

        return redirect()->back()->with('success', 'Vehicle status updated successfully!');
    }



}
