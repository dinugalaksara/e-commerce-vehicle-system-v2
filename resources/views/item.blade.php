<!DOCTYPE html>
<html>
<head>
    <title>Vehicle Parts - Items</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        .card-image {
            object-fit: cover;
            height: 200px;
            width: 100%;
        }
        .part-card {
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }
        .part-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1);
        }
        .category-header {
            background: linear-gradient(90deg, #3b82f6 0%, #6366f1 100%);
        }
        .performance-header {
            background: linear-gradient(90deg, #ef4444 0%, #f97316 100%);
        }
        .modification-header {
            background: linear-gradient(90deg, #8b5cf6 0%, #d946ef 100%);
        }
        .sticky-dashboard-btn {
            position: fixed;
            top: 20px;
            right: 20px;
            z-index: 50;
            transition: all 0.3s ease;
        }
        body {
            padding-top: 60px; /* Add padding to prevent content from being hidden behind the sticky button */
        }
    </style>
</head>
<body class="bg-gray-50">
<!-- Sticky Dashboard Button (Top Right) -->
<a href="{{ route('dashboard') }}" class="sticky-dashboard-btn inline-flex items-center bg-gray-600 hover:bg-gray-700 text-white font-medium py-2 px-4 rounded-md transition-colors duration-200 shadow-lg">
    <i class="fas fa-arrow-left mr-2"></i> Back to Dashboard
</a>

<div class="container mx-auto px-4 py-8">
    <div class="flex justify-between items-center mb-8">
        <h1 class="text-3xl font-bold text-gray-800">Available Vehicle Parts</h1>
        <div class="flex items-center space-x-4">
            <!-- Cart Icon -->
            <a href="{{ route('cart.index') }}" class="relative text-gray-600 hover:text-blue-600 transition-colors duration-200">
                <i class="fas fa-shopping-cart text-2xl"></i>
                <span class="absolute -top-2 -right-2 bg-red-500 text-white text-xs rounded-full h-5 w-5 flex items-center justify-center">
                    {{ count(session('cart', [])) }}
                </span>
            </a>
            
            <!-- Admin Add New Item Button -->
            @auth
                @if(Auth::user()->role === 'admin')
                    <a href="{{ route('admin.products.create') }}" 
                       class="inline-flex items-center bg-green-600 hover:bg-green-700 text-white font-medium py-2 px-4 rounded-lg transition-colors duration-200 shadow-lg">
                        <i class="fas fa-plus mr-2"></i> Add New Item
                    </a>
                @endif
            @endauth
            
            <!-- Search Bar -->
            <div class="relative">
                <input type="text" placeholder="Search parts..." class="pl-10 pr-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                <i class="fas fa-search absolute left-3 top-3 text-gray-400"></i>
            </div>
        </div>
    </div>

    <!-- Engine Parts Section -->
    <div class="mb-12">
        <h2 class="category-header text-2xl font-bold text-white mb-6 py-3 px-4 rounded-lg">
            <i class="fas fa-oil-can mr-2"></i> Engine Parts / Performance Parts
        </h2>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
            @foreach ($engineParts as $part)
                <div class="part-card flex flex-col rounded-lg shadow-md overflow-hidden bg-white hover:shadow-lg">
                    <div class="relative">
                        <img src="{{ asset(is_object($part) ? $part->image : $part['image']) }}" class="card-image" alt="{{ is_object($part) ? $part->name : $part['name'] }}">
                        <span class="absolute top-2 right-2 bg-blue-100 text-blue-800 text-xs font-semibold px-2 py-1 rounded">
                            {{ is_object($part) ? $part->category : $part['category'] }}
                        </span>
                    </div>
                    <div class="p-4 flex flex-col flex-grow">
                        <h5 class="text-lg font-semibold text-gray-800 mb-2">{{ is_object($part) ? $part->name : $part['name'] }}</h5>
                        <p class="text-gray-600 mb-3 font-bold text-lg">Rs. {{ number_format(is_object($part) ? $part->price : $part['price'], 2) }}</p>
                        <div class="flex items-center mt-auto">
                            <form action="{{ route('cart.add', is_object($part) ? $part->id : $part['id']) }}" method="POST" class="flex-1">
                                @csrf
                                <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-medium py-2 px-4 rounded-md text-center transition-colors duration-200">
                                    <i class="fas fa-cart-plus mr-2"></i> Add to cart
                                </button>
                            </form>
                            <button class="ml-2 p-2 text-gray-500 hover:text-blue-600 rounded-full hover:bg-gray-100">
                                <i class="far fa-heart"></i>
                            </button>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>

    <!-- tyre -->
    <div class="mb-12">
        <div id="wheels-tires">
            <h2 class="text-2xl font-bold mb-4">Wheels & Tires</h2>
        <h2 class="performance-header text-2xl font-bold text-white mb-6 py-3 px-4 rounded-lg">
            <i class="fas fa-tachometer-alt mr-2"></i> Wheels & tyres
        </h2>
          </div>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
            @foreach ($performanceParts as $part)
                <div class="part-card flex flex-col rounded-lg shadow-md overflow-hidden bg-white hover:shadow-lg">
                    <div class="relative">
                        <img src="{{ asset(is_object($part) ? $part->image : $part['image']) }}" class="card-image" alt="{{ is_object($part) ? $part->name : $part['name'] }}">
                        <span class="absolute top-2 right-2 bg-red-100 text-red-800 text-xs font-semibold px-2 py-1 rounded">
                            {{ is_object($part) ? $part->category : $part['category'] }}
                        </span>
                    </div>
                    <div class="p-4 flex flex-col flex-grow">
                        <h5 class="text-lg font-semibold text-gray-800 mb-2">{{ is_object($part) ? $part->name : $part['name'] }}</h5>
                        <p class="text-gray-600 mb-3 font-bold text-lg">Rs. {{ number_format(is_object($part) ? $part->price : $part['price'], 2) }}</p>
                        <div class="flex items-center mt-auto">
                            <form action="{{ route('cart.add', is_object($part) ? $part->id : $part['id']) }}" method="POST" class="flex-1">
                                @csrf
                                <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-medium py-2 px-4 rounded-md text-center transition-colors duration-200">
                                    <i class="fas fa-cart-plus mr-2"></i> Add to cart
                                </button>
                            </form>
                            <button class="ml-2 p-2 text-gray-500 hover:text-red-600 rounded-full hover:bg-gray-100">
                                <i class="far fa-heart"></i>
                            </button>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>

    <!-- Modification Parts Section -->
    <div class="mb-12">
<div id="modification-parts">
        <h2 class="modification-header text-2xl font-bold text-white mb-6 py-3 px-4 rounded-lg">
            <i class="fas fa-magic mr-2"></i> Modification Parts
        </h2>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
            @foreach ($modParts as $part)
                <div class="part-card flex flex-col rounded-lg shadow-md overflow-hidden bg-white hover:shadow-lg">
                    <div class="relative">
                        <img src="{{ asset(is_object($part) ? $part->image : $part['image']) }}" class="card-image" alt="{{ is_object($part) ? $part->name : $part['name'] }}">
                        <span class="absolute top-2 right-2 bg-purple-100 text-purple-800 text-xs font-semibold px-2 py-1 rounded">
                            {{ is_object($part) ? $part->category : $part['category'] }}
                        </span>
                    </div>
                    <div class="p-4 flex flex-col flex-grow">
                        <h5 class="text-lg font-semibold text-gray-800 mb-2">{{ is_object($part) ? $part->name : $part['name'] }}</h5>
                        <p class="text-gray-600 mb-3 font-bold text-lg">Rs. {{ number_format(is_object($part) ? $part->price : $part['price'], 2) }}</p>
                        <div class="flex items-center mt-auto">
                            <form action="{{ route('cart.add', is_object($part) ? $part->id : $part['id']) }}" method="POST" class="flex-1">
                                @csrf
                                <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-medium py-2 px-4 rounded-md text-center transition-colors duration-200">
                                    <i class="fas fa-cart-plus mr-2"></i> Add to cart
                                </button>
                            </form>
                            <button class="ml-2 p-2 text-gray-500 hover:text-purple-600 rounded-full hover:bg-gray-100">
                                <i class="far fa-heart"></i>
                            </button>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>

    <div class="mt-8 flex justify-between items-center">
        <div class="invisible">
            <!-- This invisible div maintains layout balance -->
            <a href="{{ route('dashboard') }}" class="inline-flex items-center bg-gray-600 hover:bg-gray-700 text-white font-medium py-2 px-4 rounded-md transition-colors duration-200">
                <i class="fas fa-arrow-left mr-2"></i> Back to Dashboard
            </a>
        </div>
        <div class="flex space-x-2">
            <button class="bg-gray-200 hover:bg-gray-300 text-gray-800 font-medium py-2 px-4 rounded-md">
                <i class="fas fa-chevron-left"></i>
            </button>
            <button class="bg-blue-600 text-white font-medium py-2 px-4 rounded-md">1</button>
            <button class="bg-gray-200 hover:bg-gray-300 text-gray-800 font-medium py-2 px-4 rounded-md">2</button>
            <button class="bg-gray-200 hover:bg-gray-300 text-gray-800 font-medium py-2 px-4 rounded-md">3</button>
            <button class="bg-gray-200 hover:bg-gray-300 text-gray-800 font-medium py-2 px-4 rounded-md">
                <i class="fas fa-chevron-right"></i>
            </button>
        </div>
    </div>
</div>

<script>
    // Optional: Add a slight fade effect when scrolling
    document.addEventListener('DOMContentLoaded', function() {
        const dashboardBtn = document.querySelector('.sticky-dashboard-btn');
        
        window.addEventListener('scroll', function() {
            if (window.scrollY > 100) {
                dashboardBtn.classList.add('opacity-90');
                dashboardBtn.classList.remove('opacity-100');
            } else {
                dashboardBtn.classList.add('opacity-100');
                dashboardBtn.classList.remove('opacity-90');
            }
        });
    });
</script>
</body>
</html>