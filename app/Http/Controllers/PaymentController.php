<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Cart;
use Illuminate\Support\Facades\Auth;

class PaymentController extends Controller
{
    public function showPaymentForm()
    {
        try {
            // Get cart items for the current user
            $cartItems = Cart::where('user_id', Auth::id())->with('product')->get();
            
            // Calculate totals
            $subtotal = $cartItems->sum(function($item) {
                return ($item->product ? $item->product->price : 0) * $item->quantity;
            });
            $shipping = 500.00;
            $tax = $subtotal * 0.15;
            $total = $subtotal + $shipping + $tax;
            
            return view('payment', compact('cartItems', 'subtotal', 'shipping', 'tax', 'total'));
        } catch (\Exception $e) {
            // If database fails, use session-based cart
            $cartItems = $this->getSessionCart();
            
            // Calculate totals
            $subtotal = $cartItems->sum(function($item) {
                return ($item->product ? $item->product->price : 0) * $item->quantity;
            });
            $shipping = 500.00;
            $tax = $subtotal * 0.15;
            $total = $subtotal + $shipping + $tax;
            
            return view('payment', compact('cartItems', 'subtotal', 'shipping', 'tax', 'total'));
        }
    }

    public function processPayment(Request $request)
    {
        $request->validate([
            'card_number' => 'required|string|min:16|max:19',
            'expiry_month' => 'required|integer|between:1,12',
            'expiry_year' => 'required|integer|min:' . date('Y'),
            'cvv' => 'required|string|min:3|max:4',
            'cardholder_name' => 'required|string|max:255',
            'billing_address' => 'required|string|max:500',
            'city' => 'required|string|max:100',
            'postal_code' => 'required|string|max:10',
        ]);

        try {
            // Get cart items
            $cartItems = Cart::where('user_id', Auth::id())->with('product')->get();
            
            if ($cartItems->isEmpty()) {
                return redirect()->route('cart.index')->with('error', 'Your cart is empty.');
            }

            // Calculate totals
            $subtotal = $cartItems->sum(function($item) {
                return ($item->product ? $item->product->price : 0) * $item->quantity;
            });
            $shipping = 500.00;
            $tax = $subtotal * 0.15;
            $total = $subtotal + $shipping + $tax;

            // Here you would typically integrate with a payment gateway
            // For demo purposes, we'll simulate a successful payment
            
            // Clear the cart after successful payment
            Cart::where('user_id', Auth::id())->delete();
            
            // Redirect to success page or dashboard
            return redirect()->route('dashboard')->with('success', 'Payment processed successfully! Your order has been placed.');
            
        } catch (\Exception $e) {
            // Fallback to session-based cart
            $cartItems = $this->getSessionCart();
            
            if ($cartItems->isEmpty()) {
                return redirect()->route('cart.index')->with('error', 'Your cart is empty.');
            }

            // Calculate totals
            $subtotal = $cartItems->sum(function($item) {
                return ($item->product ? $item->product->price : 0) * $item->quantity;
            });
            $shipping = 500.00;
            $tax = $subtotal * 0.15;
            $total = $subtotal + $shipping + $tax;

            // Clear session cart after successful payment
            session()->forget('cart');
            
            // Redirect to success page or dashboard
            return redirect()->route('dashboard')->with('success', 'Payment processed successfully! Your order has been placed.');
        }
    }

    // Session-based cart methods (same as CartController)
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

    private function getProductById($id)
    {
        // Hardcoded product data (same as CartController)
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
