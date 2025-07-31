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

    public function store(Request $request)
    {
        // your validation and storing logic
    }
}
