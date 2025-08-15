<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Shopping Cart - Vehicle Parts</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-gray-50">
    <div class="min-h-screen">
        <!-- Header -->
        <div class="bg-white shadow-sm border-b">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex justify-between items-center py-6">
                    <div class="flex items-center">
                        <a href="{{ route('item') }}" class="text-gray-500 hover:text-gray-700 mr-4">
                            <i class="fas fa-arrow-left text-xl"></i>
                        </a>
                        <h1 class="text-2xl font-bold text-gray-900">Shopping Cart</h1>
                    </div>
                    <div class="flex items-center space-x-4">
                        <a href="{{ route('dashboard') }}" class="text-gray-500 hover:text-gray-700">
                            <i class="fas fa-home text-xl"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Main Content -->
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
            @if(session('success'))
                <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-6">
                    {{ session('success') }}
                </div>
            @endif

            @if($cartItems->count() > 0)
                <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                    <!-- Cart Items -->
                    <div class="lg:col-span-2">
                        <div class="bg-white rounded-lg shadow-sm">
                            <div class="p-6 border-b">
                                <h2 class="text-lg font-semibold text-gray-900">Cart Items ({{ $cartItems->count() }})</h2>
                            </div>
                            <div class="divide-y divide-gray-200">
                                @foreach($cartItems as $item)
                                    <div class="p-6 flex items-center space-x-4">
                                        <!-- Product Image -->
                                        <div class="flex-shrink-0">
                                            @if($item->product && $item->product->image)
                                                <img src="{{ asset($item->product->image) }}" 
                                                     alt="{{ $item->product->name }}" 
                                                     class="w-20 h-20 object-cover rounded-lg">
                                            @else
                                                <div class="w-20 h-20 bg-gray-200 rounded-lg flex items-center justify-center">
                                                    <i class="fas fa-image text-gray-400"></i>
                                                </div>
                                            @endif
                                        </div>

                                        <!-- Product Details -->
                                        <div class="flex-1">
                                            <h3 class="text-lg font-medium text-gray-900">
                                                {{ $item->product ? $item->product->name : 'Product Not Found' }}
                                            </h3>
                                            <p class="text-sm text-gray-500">
                                                Category: {{ $item->product ? $item->product->category : 'N/A' }}
                                            </p>
                                            <p class="text-lg font-semibold text-blue-600">
                                                Rs. {{ number_format($item->product ? $item->product->price : 0, 2) }}
                                            </p>
                                        </div>

                                        <!-- Quantity Controls -->
                                        <div class="flex items-center space-x-2">
                                            <form action="{{ route('cart.update', $item->id) }}" method="POST" class="flex items-center space-x-2">
                                                @csrf
                                                @method('POST')
                                                <button type="button" onclick="updateQuantity({{ $item->id }}, -1)" 
                                                        class="w-8 h-8 bg-gray-200 rounded-full flex items-center justify-center hover:bg-gray-300">
                                                    <i class="fas fa-minus text-xs"></i>
                                                </button>
                                                <input type="number" name="quantity" value="{{ $item->quantity }}" min="1" 
                                                       class="w-16 text-center border border-gray-300 rounded px-2 py-1"
                                                       onchange="this.form.submit()">
                                                <button type="button" onclick="updateQuantity({{ $item->id }}, 1)" 
                                                        class="w-8 h-8 bg-gray-200 rounded-full flex items-center justify-center hover:bg-gray-300">
                                                    <i class="fas fa-plus text-xs"></i>
                                                </button>
                                            </form>
                                        </div>

                                        <!-- Remove Button -->
                                        <div class="flex-shrink-0">
                                            <form action="{{ route('cart.remove', $item->id) }}" method="POST">
                                                @csrf
                                                @method('POST')
                                                <button type="submit" class="text-red-500 hover:text-red-700">
                                                    <i class="fas fa-trash text-lg"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>

                    <!-- Order Summary -->
                    <div class="lg:col-span-1">
                        <div class="bg-white rounded-lg shadow-sm p-8 sticky top-8">
                            <!-- Header -->
                            <div class="border-b border-gray-200 pb-4 mb-6">
                                <h2 class="text-xl font-bold text-gray-900 flex items-center">
                                    <i class="fas fa-receipt mr-3 text-blue-600"></i>
                                    Order Summary
                                </h2>
                                <p class="text-sm text-gray-500 mt-1">Review your order details</p>
                            </div>
                            
                            <!-- Price Breakdown -->
                            <div class="space-y-4 mb-8">
                                <!-- Subtotal -->
                                <div class="flex justify-between items-center py-2">
                                    <div class="flex items-center">
                                        <i class="fas fa-shopping-bag text-gray-400 mr-2"></i>
                                        <span class="text-gray-700 font-medium">Subtotal</span>
                                    </div>
                                    <span class="text-gray-900 font-semibold text-lg">
                                        Rs. {{ number_format($cartItems->sum(function($item) { return ($item->product ? $item->product->price : 0) * $item->quantity; }), 2) }}
                                    </span>
                                </div>
                                
                                <!-- Shipping -->
                                <div class="flex justify-between items-center py-2">
                                    <div class="flex items-center">
                                        <i class="fas fa-shipping-fast text-gray-400 mr-2"></i>
                                        <span class="text-gray-700 font-medium">Shipping</span>
                                    </div>
                                    <span class="text-gray-900 font-semibold">Rs. 500.00</span>
                                </div>
                                
                                <!-- Tax -->
                                <div class="flex justify-between items-center py-2">
                                    <div class="flex items-center">
                                        <i class="fas fa-percentage text-gray-400 mr-2"></i>
                                        <span class="text-gray-700 font-medium">Tax (15%)</span>
                                    </div>
                                    <span class="text-gray-900 font-semibold">
                                        Rs. {{ number_format($cartItems->sum(function($item) { return ($item->product ? $item->product->price : 0) * $item->quantity; }) * 0.15, 2) }}
                                    </span>
                                </div>
                                
                                <!-- Divider -->
                                <div class="border-t-2 border-gray-200 my-4"></div>
                                
                                <!-- Total -->
                                <div class="flex justify-between items-center py-3 bg-gray-50 rounded-lg px-4">
                                    <div class="flex items-center">
                                        <i class="fas fa-calculator text-blue-600 mr-2"></i>
                                        <span class="text-gray-900 font-bold text-lg">Total Amount</span>
                                    </div>
                                    <span class="text-blue-600 font-bold text-xl">
                                        Rs. {{ number_format($cartItems->sum(function($item) { return ($item->product ? $item->product->price : 0) * $item->quantity; }) + 500 + ($cartItems->sum(function($item) { return ($item->product ? $item->product->price : 0) * $item->quantity; }) * 0.15), 2) }}
                                    </span>
                                </div>
                            </div>

                            <!-- Action Buttons -->
                            <div class="space-y-6">
                                <!-- Primary Action -->
                                <div class="border-t border-gray-200 pt-6">
                                    <h3 class="text-sm font-semibold text-gray-700 mb-4 flex items-center">
                                        <i class="fas fa-lock mr-2 text-green-600"></i>
                                        Secure Payment
                                    </h3>
                                    
                                    <!-- Checkout Button -->
                                    <a href="{{ route('payment') }}" 
                                       class="w-full bg-gradient-to-r from-green-600 to-green-700 hover:from-green-700 hover:to-green-800 text-white font-bold py-4 px-6 rounded-xl text-center transition-all duration-300 shadow-lg hover:shadow-xl transform hover:-translate-y-1 flex items-center justify-center group">
                                        <i class="fas fa-credit-card mr-3 text-lg group-hover:scale-110 transition-transform"></i> 
                                        <span class="text-lg">Proceed to Checkout</span>
                                        <i class="fas fa-arrow-right ml-3 text-lg group-hover:translate-x-1 transition-transform"></i>
                                    </a>
                                    
                                    <p class="text-xs text-gray-500 text-center mt-2">
                                        <i class="fas fa-shield-alt mr-1"></i>
                                        SSL Encrypted • Secure Payment
                                    </p>
                                </div>

                                <!-- Secondary Actions -->
                                <div class="space-y-3">
                                    <!-- Continue Shopping -->
                                    <a href="{{ route('item') }}" 
                                       class="w-full bg-white hover:bg-gray-50 text-gray-700 font-medium py-3 px-6 rounded-lg text-center transition-all duration-200 border-2 border-gray-300 hover:border-gray-400 flex items-center justify-center group">
                                        <i class="fas fa-arrow-left mr-2 group-hover:-translate-x-1 transition-transform"></i> 
                                        Continue Shopping
                                    </a>
                                    
                                    <!-- Clear Cart -->
                                    <button onclick="clearCart()" 
                                            class="w-full bg-red-50 hover:bg-red-100 text-red-600 font-medium py-2 px-6 rounded-lg text-center transition-all duration-200 border border-red-200 hover:border-red-300 flex items-center justify-center group">
                                        <i class="fas fa-trash mr-2 group-hover:scale-110 transition-transform"></i> 
                                        Clear Cart
                                    </button>
                                </div>
                            </div>
                            
                            <!-- Additional Info -->
                            <div class="mt-6 p-4 bg-gradient-to-r from-green-50 to-blue-50 rounded-lg border border-green-200">
                                <div class="flex items-start">
                                    <div class="flex-shrink-0">
                                        <i class="fas fa-shield-check text-green-600 text-lg mt-1 mr-3"></i>
                                    </div>
                                    <div class="text-sm">
                                        <p class="font-semibold text-green-800 mb-1">100% Secure Checkout</p>
                                        <p class="text-green-700 mb-2">Your payment information is protected with bank-level SSL encryption.</p>
                                        <div class="flex items-center space-x-4 text-xs text-green-600">
                                            <span class="flex items-center">
                                                <i class="fas fa-lock mr-1"></i> SSL Encrypted
                                            </span>
                                            <span class="flex items-center">
                                                <i class="fas fa-credit-card mr-1"></i> Secure Payment
                                            </span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @else
                <!-- Empty Cart -->
                <div class="text-center py-12">
                    <div class="mx-auto w-24 h-24 bg-gray-200 rounded-full flex items-center justify-center mb-6">
                        <i class="fas fa-shopping-cart text-gray-400 text-3xl"></i>
                    </div>
                    <h2 class="text-2xl font-semibold text-gray-900 mb-4">Your cart is empty</h2>
                    <p class="text-gray-600 mb-8">Looks like you haven't added any items to your cart yet.</p>
                    <a href="{{ route('item') }}" 
                       class="inline-flex items-center bg-blue-600 hover:bg-blue-700 text-white font-medium py-3 px-6 rounded-lg transition-colors duration-200">
                        <i class="fas fa-shopping-bag mr-2"></i> Start Shopping
                    </a>
                </div>
            @endif
        </div>
    </div>

    <script>
        function updateQuantity(itemId, change) {
            const quantityInput = document.querySelector(`input[name="quantity"][onchange*="${itemId}"]`);
            const newQuantity = parseInt(quantityInput.value) + change;
            if (newQuantity >= 1) {
                quantityInput.value = newQuantity;
                quantityInput.form.submit();
            }
        }
        
        function clearCart() {
            if (confirm('Are you sure you want to clear your cart? This action cannot be undone.')) {
                // Create a form to submit the clear cart action
                const form = document.createElement('form');
                form.method = 'POST';
                form.action = '{{ route("cart.clear") }}';
                
                const csrfToken = document.createElement('input');
                csrfToken.type = 'hidden';
                csrfToken.name = '_token';
                csrfToken.value = '{{ csrf_token() }}';
                
                form.appendChild(csrfToken);
                document.body.appendChild(form);
                form.submit();
            }
        }
    </script>
</body>
</html>
