<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Owner;
use App\Models\Vehicle;
use Illuminate\Support\Facades\Auth;



class VehicleController extends Controller
{
    public function store(Request $request)
    {
        // Validate input
        $validated = $request->validate([
            'licensePlate' => 'required|unique:vehicles,licensePlate',
            'make' => 'required',
            'model' => 'required',
            'year' => 'required|integer|min:1900|max:2099',
            'vehicleType' => 'required',
            'ownerName' => 'required',
            'ownerEmail' => 'nullable|email',
            'ownerPhone' => 'required',
            'ownerAddress' => 'required',
        ]);

        // 1. Save owner info
        $owner = Owner::create([
            'name' => $request->ownerName,
            'email' => $request->ownerEmail,
            'phone' => $request->ownerPhone,
            'address' => $request->ownerAddress,
        ]);

        // 2. Save vehicle info linked to owner
        $vehicle = Vehicle::create([
            'licensePlate' => $request->licensePlate,
            'vin' => $request->vin,
            'make' => $request->make,
            'model' => $request->model,
            'year' => $request->year,
            'vehicleType' => $request->vehicleType,
            'color' => $request->color,
            'mileage' => $request->mileage,
            'notes' => $request->notes,
            'owner_id' => $owner->id,
        ]);

        return redirect()->route('vehicles.index')
                         ->with('success', 'Vehicle registered successfully!');
    }
    public function destroy(Vehicle $vehicle)
    {
        $vehicle->delete();
        return redirect()->back()->with('success', 'Vehicle deleted successfully!');
    }

    public function index()
    {
        // Check if the user is admin
        if (Auth::user()->role !== 'admin') {
            abort(403, 'Unauthorized access');
        }

        $vehicles = Vehicle::all(); // Fetch all vehicles
        return view('vehicle-list', compact('vehicles'));
    }


    public function show(Vehicle $vehicle)
    {
        // Only admin can access
        if (auth()->user()->role !== 'admin') {
            abort(403, 'Unauthorized access');
        }
        $vehicles = Vehicle::all();
        return view('vehicle-show', compact('vehicles'));
    }
    


}










?>