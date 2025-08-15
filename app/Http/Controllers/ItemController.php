<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;

class ItemController extends Controller
{
    public function index()
    {
        // Get products from database grouped by category
        $engineParts = Product::where('is_active', true)
            ->whereIn('category', ['Lubrication', 'Filtration', 'Air Intake', 'Ignition', 'Braking', 'Suspension', 'Exterior', 'Exhaust'])
            ->get();

        $performanceParts = Product::where('is_active', true)
            ->whereIn('category', ['Wheels'])
            ->get();

        $modParts = Product::where('is_active', true)
            ->whereIn('category', ['Lighting', 'Speakers', 'Player'])
            ->get();

        // If no products in database, fall back to hardcoded data with IDs
        if ($engineParts->isEmpty() && $performanceParts->isEmpty() && $modParts->isEmpty()) {
            // Engine Parts with IDs
            $engineParts = collect([
                ['id' => 1, 'name' => 'Engine Oil (5W-30)', 'price' => 3500, 'image' => 'images/image13.jpg', 'category' => 'Lubrication'],
                ['id' => 2, 'name' => 'Oil Filters', 'price' => 2200, 'image' => 'images/image16.jpg', 'category' => 'Filtration'],
                ['id' => 3, 'name' => 'Performance Air Filter', 'price' => 4500, 'image' => 'images/image18.jpg', 'category' => 'Air Intake'],
                ['id' => 4, 'name' => 'Iridium Spark Plugs', 'price' => 3500, 'image' => 'images/images19.jpg', 'category' => 'Ignition'],
                ['id' => 5, 'name' => 'Performance Brakepads', 'price' => 8800, 'image' => 'images/image22.jpg', 'category' => 'Braking'],
                ['id' => 6, 'name' => 'Adjustable Shock Absorbers', 'price' => 19500, 'image' => 'images/image23.jpg', 'category' => 'Suspension'],
                ['id' => 7, 'name' => 'Stater motor', 'price' => 26200, 'image' => 'images/image33.jpg', 'category' => 'Exterior'],
                ['id' => 8, 'name' => 'Sport Exhaust System', 'price' => 32000, 'image' => 'images/image28.jpg', 'category' => 'Exhaust']
            ]);

            // Performance Parts with IDs
            $performanceParts = collect([
                ['id' => 9, 'name' => 'Tyres', 'price' => 12500, 'image' => 'images/image32.jpg', 'category' => 'Wheels'],
                ['id' => 10, 'name' => 'Sport Alloy Wheels', 'price' => 24500, 'image' => 'images/image24.jpg', 'category' => 'Wheels']
            ]);

            // Modification Parts with IDs
            $modParts = collect([
                ['id' => 11, 'name' => 'LED Headlight Assembly', 'price' => 8500, 'image' => 'images/image20.jpg', 'category' => 'Lighting'],
                ['id' => 12, 'name' => 'Carbon Fiber Wiper Blades', 'price' => 3200, 'image' => 'images/image21.jpg', 'category' => 'Exterior'],
                ['id' => 13, 'name' => 'Carbon Fiber Front Grill', 'price' => 26200, 'image' => 'images/image26.jpg', 'category' => 'Exterior'],
                ['id' => 14, 'name' => 'LED Tail Lights', 'price' => 20000, 'image' => 'images/image27.jpg', 'category' => 'Lighting'],
                ['id' => 15, 'name' => 'Android-player', 'price' => 20000, 'image' => 'images/image35.jpg', 'category' => 'Player'],
                ['id' => 16, 'name' => 'Speakers', 'price' => 10000, 'image' => 'images/image36.jpg', 'category' => 'Speakers'],
                ['id' => 17, 'name' => 'VIP-lightbar', 'price' => 6000, 'image' => 'images/image37.png', 'category' => 'Lighting'],
                ['id' => 18, 'name' => 'RGB headlights', 'price' => 20000, 'image' => 'images/image38.png', 'category' => 'Lighting']
            ]);
        }

        // Pass all arrays to the Blade view
        return view('item', compact('engineParts', 'performanceParts', 'modParts'));
    }
}
