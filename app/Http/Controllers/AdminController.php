<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Vehicle;
use App\Models\Product;

class AdminController extends Controller
{
    public function index()
    {
        // Get admin dashboard statistics
        $totalVehicles = Vehicle::count();
        $totalProducts = Product::count();
        $activeProducts = Product::where('is_active', true)->count();
        $lowStockProducts = Product::where('stock', '<', 10)->count();
        
        // Get recent products
        $recentProducts = Product::latest()->take(5)->get();
        
        // Get recent vehicles
        $recentVehicles = Vehicle::latest()->take(5)->get();
        
        return view('admin.dashboard', compact(
            'totalVehicles', 
            'totalProducts', 
            'activeProducts', 
            'lowStockProducts',
            'recentProducts',
            'recentVehicles'
        ));
    }
}
