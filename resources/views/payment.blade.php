<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checkout - Vehicle Parts</title>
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
                        <a href="{{ route('cart.index') }}" class="text-gray-500 hover:text-gray-700 mr-4">
                            <i class="fas fa-arrow-left text-xl"></i>
                        </a>
                        <h1 class="text-2xl font-bold text-gray-900">Checkout</h1>
                    </div>
                </div>
            </div>
        </div>

        <!-- Main Content -->
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
            @if(session('error'))
                <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-6">
                    {{ session('error') }}
                </div>
            @endif

            @if($cartItems->count() > 0)
                <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                    <!-- Order Summary -->
                    <div class="lg:col-span-2">
                        <div class="bg-white rounded-lg shadow-sm">
                            <div class="p-6 border-b">
                                <h2 class="text-lg font-semibold text-gray-900">Order Summary</h2>
                            </div>
                            <div class="divide-y divide-gray-200">
                                @foreach($cartItems as $item)
                                    <div class="p-6 flex items-center space-x-4">
                                        <!-- Product Image -->
                                        <div class="flex-shrink-0">
                                            @if($item->product && $item->product->image)
                                                <img src="{{ asset($item->product->image) }}" 
                                                     alt="{{ $item->product->name }}" 
                                                     class="w-16 h-16 object-cover rounded-lg">
                                            @else
                                                <div class="w-16 h-16 bg-gray-200 rounded-lg flex items-center justify-center">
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
                                                Quantity: {{ $item->quantity }}
                                            </p>
                                            <p class="text-lg font-semibold text-blue-600">
                                                Rs. {{ number_format($item->product ? $item->product->price * $item->quantity : 0, 2) }}
                                            </p>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>

                    <!-- Payment Form -->
                    <div class="lg:col-span-1">
                        <div class="bg-white rounded-lg shadow-sm p-6 sticky top-8">
                            <h2 class="text-lg font-semibold text-gray-900 mb-4">Payment Details</h2>
                            
                            <!-- Order Summary -->
                            <div class="space-y-3 mb-6 p-4 bg-gray-50 rounded-lg">
                                <div class="flex justify-between">
                                    <span class="text-gray-600">Subtotal:</span>
                                    <span class="font-medium">Rs. {{ number_format($subtotal, 2) }}</span>
                                </div>
                                <div class="flex justify-between">
                                    <span class="text-gray-600">Shipping:</span>
                                    <span class="font-medium">Rs. {{ number_format($shipping, 2) }}</span>
                                </div>
                                <div class="flex justify-between">
                                    <span class="text-gray-600">Tax (15%):</span>
                                    <span class="font-medium">Rs. {{ number_format($tax, 2) }}</span>
                                </div>
                                <hr class="border-gray-200">
                                <div class="flex justify-between text-lg font-semibold">
                                    <span>Total:</span>
                                    <span class="text-blue-600">Rs. {{ number_format($total, 2) }}</span>
                                </div>
                            </div>

                            <!-- Payment Form -->
                            <form action="{{ route('payment.process') }}" method="POST" class="space-y-4">
                                @csrf
                                
                                <!-- Card Number -->
                                <div>
                                    <label for="card_number" class="block text-sm font-medium text-gray-700 mb-1">
                                        Card Number <span class="text-red-500">*</span>
                                    </label>
                                    <input type="text" 
                                           id="card_number" 
                                           name="card_number" 
                                           placeholder="1234 5678 9012 3456"
                                           class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 @error('card_number') border-red-500 @enderror"
                                           required>
                                    @error('card_number')
                                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>

                                <!-- Expiry Date -->
                                <div class="grid grid-cols-2 gap-4">
                                    <div>
                                        <label for="expiry_month" class="block text-sm font-medium text-gray-700 mb-1">
                                            Month <span class="text-red-500">*</span>
                                        </label>
                                        <select id="expiry_month" 
                                                name="expiry_month" 
                                                class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 @error('expiry_month') border-red-500 @enderror"
                                                required>
                                            <option value="">MM</option>
                                            @for($i = 1; $i <= 12; $i++)
                                                <option value="{{ $i }}">{{ str_pad($i, 2, '0', STR_PAD_LEFT) }}</option>
                                            @endfor
                                        </select>
                                        @error('expiry_month')
                                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                        @enderror
                                    </div>
                                    <div>
                                        <label for="expiry_year" class="block text-sm font-medium text-gray-700 mb-1">
                                            Year <span class="text-red-500">*</span>
                                        </label>
                                        <select id="expiry_year" 
                                                name="expiry_year" 
                                                class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 @error('expiry_year') border-red-500 @enderror"
                                                required>
                                            <option value="">YYYY</option>
                                            @for($i = date('Y'); $i <= date('Y') + 10; $i++)
                                                <option value="{{ $i }}">{{ $i }}</option>
                                            @endfor
                                        </select>
                                        @error('expiry_year')
                                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                        @enderror
                                    </div>
                                </div>

                                <!-- CVV -->
                                <div>
                                    <label for="cvv" class="block text-sm font-medium text-gray-700 mb-1">
                                        CVV <span class="text-red-500">*</span>
                                    </label>
                                    <input type="text" 
                                           id="cvv" 
                                           name="cvv" 
                                           placeholder="123"
                                           class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 @error('cvv') border-red-500 @enderror"
                                           required>
                                    @error('cvv')
                                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>

                                <!-- Cardholder Name -->
                                <div>
                                    <label for="cardholder_name" class="block text-sm font-medium text-gray-700 mb-1">
                                        Cardholder Name <span class="text-red-500">*</span>
                                    </label>
                                    <input type="text" 
                                           id="cardholder_name" 
                                           name="cardholder_name" 
                                           placeholder="John Doe"
                                           class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 @error('cardholder_name') border-red-500 @enderror"
                                           required>
                                    @error('cardholder_name')
                                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>

                                <!-- Billing Address -->
                                <div>
                                    <label for="billing_address" class="block text-sm font-medium text-gray-700 mb-1">
                                        Billing Address <span class="text-red-500">*</span>
                                    </label>
                                    <textarea id="billing_address" 
                                              name="billing_address" 
                                              rows="3"
                                              placeholder="Enter your billing address"
                                              class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 @error('billing_address') border-red-500 @enderror"
                                              required></textarea>
                                    @error('billing_address')
                                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>

                                <!-- City and Postal Code -->
                                <div class="grid grid-cols-2 gap-4">
                                    <div>
                                        <label for="city" class="block text-sm font-medium text-gray-700 mb-1">
                                            City <span class="text-red-500">*</span>
                                        </label>
                                        <input type="text" 
                                               id="city" 
                                               name="city" 
                                               placeholder="Colombo"
                                               class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 @error('city') border-red-500 @enderror"
                                               required>
                                        @error('city')
                                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                        @enderror
                                    </div>
                                    <div>
                                        <label for="postal_code" class="block text-sm font-medium text-gray-700 mb-1">
                                            Postal Code <span class="text-red-500">*</span>
                                        </label>
                                        <input type="text" 
                                               id="postal_code" 
                                               name="postal_code" 
                                               placeholder="10000"
                                               class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 @error('postal_code') border-red-500 @enderror"
                                               required>
                                        @error('postal_code')
                                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                        @enderror
                                    </div>
                                </div>

                                <!-- Terms and Conditions -->
                                <div class="flex items-center">
                                    <input id="terms" type="checkbox" class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 rounded" required>
                                    <label for="terms" class="ml-2 block text-sm text-gray-700">
                                        I agree to the <a href="#" class="text-blue-600 hover:text-blue-800">terms and conditions</a>
                                    </label>
                                </div>

                                <!-- Pay Button -->
                                <button type="submit" 
                                        class="w-full bg-blue-600 hover:bg-blue-700 text-white font-medium py-3 px-4 rounded-lg transition-colors duration-200">
                                    <i class="fas fa-lock mr-2"></i> Pay Rs. {{ number_format($total, 2) }}
                                </button>
                            </form>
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
                    <p class="text-gray-600 mb-8">You need to add items to your cart before checkout.</p>
                    <a href="{{ route('item') }}" 
                       class="inline-flex items-center bg-blue-600 hover:bg-blue-700 text-white font-medium py-3 px-6 rounded-lg transition-colors duration-200">
                        <i class="fas fa-shopping-bag mr-2"></i> Continue Shopping
                    </a>
                </div>
            @endif
        </div>
    </div>
</body>
</html>
