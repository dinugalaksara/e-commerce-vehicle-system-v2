<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Cart;
use App\Models\Product;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class CartController extends Controller
{
    public function index()
    {
        try {
            // Try to get cart from database first
            $cartItems = Cart::where('user_id', Auth::id())->with('product')->get();
            return view('cart.index', compact('cartItems'));
        } catch (\Exception $e) {
            // If database fails, use session-based cart
            $cartItems = $this->getSessionCart();
            return view('cart.index', compact('cartItems'));
        }
    }

    public function add($id)
    {
        try {
            // Try database first
            $product = Product::findOrFail($id);
            
            $cartItem = Cart::where('user_id', Auth::id())
                            ->where('product_id', $id)
                            ->first();

            if ($cartItem) {
                $cartItem->quantity += 1;
                $cartItem->save();
            } else {
                Cart::create([
                    'user_id' => Auth::id(),
                    'product_id' => $id,
                    'quantity' => 1,
                ]);
            }

            return redirect()->back()->with('success', 'Item added to cart!');
        } catch (\Exception $e) {
            // Fallback to session-based cart
            $this->addToSessionCart($id);
            return redirect()->back()->with('success', 'Item added to cart!');
        }
    }

    public function remove($id)
    {
        try {
            $cartItem = Cart::where('user_id', Auth::id())->where('id', $id)->first();
            if ($cartItem) {
                $cartItem->delete();
            }
            return redirect()->back()->with('success', 'Item removed!');
        } catch (\Exception $e) {
            // Fallback to session-based cart
            $this->removeFromSessionCart($id);
            return redirect()->back()->with('success', 'Item removed!');
        }
    }

    public function update(Request $request, $id)
    {
        try {
            $cartItem = Cart::where('user_id', Auth::id())->where('id', $id)->first();
            if ($cartItem) {
                $cartItem->quantity = $request->quantity;
                $cartItem->save();
            }
            return redirect()->back()->with('success', 'Cart updated!');
        } catch (\Exception $e) {
            // Fallback to session-based cart
            $this->updateSessionCart($id, $request->quantity);
            return redirect()->back()->with('success', 'Cart updated!');
        }
    }

    public function clear()
    {
        try {
            Cart::where('user_id', Auth::id())->delete();
            return redirect()->back()->with('success', 'Cart cleared successfully!');
        } catch (\Exception $e) {
            // Fallback to session-based cart
            session()->forget('cart');
            return redirect()->back()->with('success', 'Cart cleared successfully!');
        }
    }

    // Session-based cart methods
    private function getSessionCart()
    {
        $cartData = session('cart', []);
        $cartItems = collect();
        
        foreach ($cartData as $productId => $quantity) {
            $product = $this->getProductById($productId);
            if ($product) {
                $cartItems->push((object)[
                    'id' => $productId,
                    'quantity' => $quantity,
                    'product' => (object)$product
                ]);
            }
        }
        
        return $cartItems;
    }

    private function addToSessionCart($productId)
    {
        $cart = session('cart', []);
        
        if (isset($cart[$productId])) {
            $cart[$productId]++;
        } else {
            $cart[$productId] = 1;
        }
        
        session(['cart' => $cart]);
    }

    private function removeFromSessionCart($productId)
    {
        $cart = session('cart', []);
        unset($cart[$productId]);
        session(['cart' => $cart]);
    }

    private function updateSessionCart($productId, $quantity)
    {
        $cart = session('cart', []);
        $cart[$productId] = $quantity;
        session(['cart' => $cart]);
    }

    private function getProductById($id)
    {
        // Hardcoded product data
        $products = [
            '1' => ['name' => 'Engine Oil (5W-30)', 'price' => 3500, 'image' => 'images/image13.jpg', 'category' => 'Lubrication'],
            '2' => ['name' => 'Oil Filters', 'price' => 2200, 'image' => 'images/image16.jpg', 'category' => 'Filtration'],
            '3' => ['name' => 'Performance Air Filter', 'price' => 4500, 'image' => 'images/image18.jpg', 'category' => 'Air Intake'],
            '4' => ['name' => 'Iridium Spark Plugs', 'price' => 3500, 'image' => 'images/images19.jpg', 'category' => 'Ignition'],
            '5' => ['name' => 'Performance Brakepads', 'price' => 8800, 'image' => 'images/image22.jpg', 'category' => 'Braking'],
            '6' => ['name' => 'Adjustable Shock Absorbers', 'price' => 19500, 'image' => 'images/image23.jpg', 'category' => 'Suspension'],
            '7' => ['name' => 'Stater motor', 'price' => 26200, 'image' => 'images/image33.jpg', 'category' => 'Exterior'],
            '8' => ['name' => 'Sport Exhaust System', 'price' => 32000, 'image' => 'images/image28.jpg', 'category' => 'Exhaust'],
            '9' => ['name' => 'Tyres', 'price' => 12500, 'image' => 'images/image32.jpg', 'category' => 'Wheels'],
            '10' => ['name' => 'Sport Alloy Wheels', 'price' => 24500, 'image' => 'images/image24.jpg', 'category' => 'Wheels'],
            '11' => ['name' => 'LED Headlight Assembly', 'price' => 8500, 'image' => 'images/image20.jpg', 'category' => 'Lighting'],
            '12' => ['name' => 'Carbon Fiber Wiper Blades', 'price' => 3200, 'image' => 'images/image21.jpg', 'category' => 'Exterior'],
            '13' => ['name' => 'Carbon Fiber Front Grill', 'price' => 26200, 'image' => 'images/image26.jpg', 'category' => 'Exterior'],
            '14' => ['name' => 'LED Tail Lights', 'price' => 20000, 'image' => 'images/image27.jpg', 'category' => 'Lighting'],
            '15' => ['name' => 'Android-player', 'price' => 20000, 'image' => 'images/image35.jpg', 'category' => 'Player'],
            '16' => ['name' => 'Speakers', 'price' => 10000, 'image' => 'images/image36.jpg', 'category' => 'Speakers'],
            '17' => ['name' => 'VIP-lightbar', 'price' => 6000, 'image' => 'images/image37.png', 'category' => 'Lighting'],
            '18' => ['name' => 'RGB headlights', 'price' => 20000, 'image' => 'images/image38.png', 'category' => 'Lighting']
        ];
        
        return $products[$id] ?? null;
    }
}
