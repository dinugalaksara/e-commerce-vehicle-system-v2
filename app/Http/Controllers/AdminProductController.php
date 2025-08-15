<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Auth;

class AdminProductController extends Controller
{
    public function index()
    {
        // Check admin authorization
        if (!Auth::check() || Auth::user()->role !== 'admin') {
            abort(403, 'Access denied. Admin privileges required.');
        }
        
        $products = Product::latest()->paginate(10);
        return view('admin.products.index', compact('products'));
    }

    public function create()
    {
        // Check admin authorization
        if (!Auth::check() || Auth::user()->role !== 'admin') {
            abort(403, 'Access denied. Admin privileges required.');
        }
        
        $categories = [
            'Lubrication' => 'Lubrication',
            'Filtration' => 'Filtration',
            'Air Intake' => 'Air Intake',
            'Ignition' => 'Ignition',
            'Braking' => 'Braking',
            'Suspension' => 'Suspension',
            'Exterior' => 'Exterior',
            'Exhaust' => 'Exhaust',
            'Wheels' => 'Wheels',
            'Lighting' => 'Lighting',
            'Speakers' => 'Speakers',
            'Player' => 'Player'
        ];
        
        return view('admin.products.create', compact('categories'));
    }

    public function store(Request $request)
    {
        // Check admin authorization
        if (!Auth::check() || Auth::user()->role !== 'admin') {
            abort(403, 'Access denied. Admin privileges required.');
        }
        
        $request->validate([
            'name' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'category' => 'required|string|max:255',
            'description' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'is_active' => 'boolean'
        ]);

        $data = $request->all();
        
        // Handle image upload
        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $imageName = time() . '_' . Str::slug($request->name) . '.' . $image->getClientOriginalExtension();
            $image->move(public_path('images/products'), $imageName);
            $data['image'] = 'images/products/' . $imageName;
        }

        // Set default values
        $data['is_active'] = $request->has('is_active') ? true : false;
        $data['type'] = 'product'; // Default type

        try {
            $product = Product::create($data);
            return redirect()->route('admin.products.index')
                ->with('success', 'Product created successfully!');
        } catch (\Exception $e) {
            \Log::error('Product creation error: ' . $e->getMessage());
            return back()->withErrors(['error' => 'Failed to create product: ' . $e->getMessage()]);
        }
    }

    public function edit(Product $product)
    {
        // Check admin authorization
        if (!Auth::check() || Auth::user()->role !== 'admin') {
            abort(403, 'Access denied. Admin privileges required.');
        }
        
        $categories = [
            'Lubrication' => 'Lubrication',
            'Filtration' => 'Filtration',
            'Air Intake' => 'Air Intake',
            'Ignition' => 'Ignition',
            'Braking' => 'Braking',
            'Suspension' => 'Suspension',
            'Exterior' => 'Exterior',
            'Exhaust' => 'Exhaust',
            'Wheels' => 'Wheels',
            'Lighting' => 'Lighting',
            'Speakers' => 'Speakers',
            'Player' => 'Player'
        ];
        
        return view('admin.products.edit', compact('product', 'categories'));
    }

    public function update(Request $request, Product $product)
    {
        // Check admin authorization
        if (!Auth::check() || Auth::user()->role !== 'admin') {
            abort(403, 'Access denied. Admin privileges required.');
        }
        
        $request->validate([
            'name' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'category' => 'required|string|max:255',
            'description' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'is_active' => 'boolean'
        ]);

        $data = $request->all();
        
        // Handle image upload
        if ($request->hasFile('image')) {
            // Delete old image if exists
            if ($product->image && file_exists(public_path($product->image))) {
                unlink(public_path($product->image));
            }
            
            $image = $request->file('image');
            $imageName = time() . '_' . Str::slug($request->name) . '.' . $image->getClientOriginalExtension();
            $image->move(public_path('images/products'), $imageName);
            $data['image'] = 'images/products/' . $imageName;
        }

        // Set default values
        $data['is_active'] = $request->has('is_active') ? true : false;

        try {
            $product->update($data);
            return redirect()->route('admin.products.index')
                ->with('success', 'Product updated successfully!');
        } catch (\Exception $e) {
            \Log::error('Product update error: ' . $e->getMessage());
            return back()->withErrors(['error' => 'Failed to update product: ' . $e->getMessage()]);
        }
    }

    public function destroy(Product $product)
    {
        // Check admin authorization
        if (!Auth::check() || Auth::user()->role !== 'admin') {
            abort(403, 'Access denied. Admin privileges required.');
        }
        
        try {
            // Delete image if exists
            if ($product->image && file_exists(public_path($product->image))) {
                unlink(public_path($product->image));
            }
            
            $product->delete();
            return redirect()->route('admin.products.index')
                ->with('success', 'Product deleted successfully!');
        } catch (\Exception $e) {
            \Log::error('Product deletion error: ' . $e->getMessage());
            return back()->withErrors(['error' => 'Failed to delete product: ' . $e->getMessage()]);
        }
    }

    public function toggleStatus(Product $product)
    {
        // Check admin authorization
        if (!Auth::check() || Auth::user()->role !== 'admin') {
            abort(403, 'Access denied. Admin privileges required.');
        }
        
        try {
            $product->update(['is_active' => !$product->is_active]);
            $status = $product->is_active ? 'activated' : 'deactivated';
            return redirect()->route('admin.products.index')
                ->with('success', "Product {$status} successfully!");
        } catch (\Exception $e) {
            \Log::error('Product status toggle error: ' . $e->getMessage());
            return back()->withErrors(['error' => 'Failed to toggle product status: ' . $e->getMessage()]);
        }
    }
}
