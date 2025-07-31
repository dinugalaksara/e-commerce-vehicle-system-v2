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
    </style>
</head>
<body class="bg-gray-50">
<div class="container mx-auto px-4 py-8">
    <div class="flex justify-between items-center mb-8">
        <h1 class="text-3xl font-bold text-gray-800">Available Vehicle Parts</h1>
        <div class="relative">
            <input type="text" placeholder="Search parts..." class="pl-10 pr-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
            <i class="fas fa-search absolute left-3 top-3 text-gray-400"></i>
        </div>
    </div>

    <!-- Engine Parts Section -->
    <div class="mb-12">
        <h2 class="category-header text-2xl font-bold text-white mb-6 py-3 px-4 rounded-lg">
            <i class="fas fa-oil-can mr-2"></i> Engine Parts / Performance Parts
        </h2>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
            @php
                $engineParts = [
                    [
                        'name' => 'Engine Oil (5W-30)',
                        'price' => 3500,
                        'image' => 'images/image13.jpg',
                        'category' => 'Lubrication'
                    ],
                    [
                        'name' => 'Oil Filters',
                        'price' => 2200,
                        'image' => 'images/image16.jpg',
                        'category' => 'Filtration'
                    ],

                     [
                        'name' => 'Performance Air Filter',
                        'price' => 4500,
                        'image' => 'images/image18.jpg',
                        'category' => 'Air Intake'
                    ],
                    [
                        'name' => 'Iridium Spark Plugs',
                        'price' => 3500,
                        'image' => 'images/images19.jpg',
                        'category' => 'Ignition'
                    ],
                   
                     [
                        'name' => 'Performance Brakepads',
                        'price' => 8800,
                        'image' => 'images/image22.jpg',
                        'category' => 'Braking'
                    ],
                    [
                        'name' => 'Adjustable Shock Absorbers',
                        'price' => 19500,
                        'image' => 'images/image23.jpg',
                        'category' => 'Suspension'
                    ],

                         [
                        'name' => 'Stater motor',
                        'price' => 26200,
                        'image' => 'images/image33.jpg',
                        'category' => 'Exterior'
                    ],
                   [
                        'name' => 'Sport Exhaust System',
                        'price' => 32000,
                        'image' => 'images/image28.jpg',
                        'category' => 'Exhaust'
                    ]
                ];
            @endphp

            @foreach ($engineParts as $part)
                <div class="part-card flex flex-col rounded-lg shadow-md overflow-hidden bg-white hover:shadow-lg">
                    <div class="relative">
                        <img src="{{ asset($part['image']) }}" class="card-image" alt="{{ $part['name'] }}">
                        <span class="absolute top-2 right-2 bg-blue-100 text-blue-800 text-xs font-semibold px-2 py-1 rounded">
                            {{ $part['category'] }}
                        </span>
                    </div>
                    <div class="p-4 flex flex-col flex-grow">
                        <h5 class="text-lg font-semibold text-gray-800 mb-2">{{ $part['name'] }}</h5>
                        <p class="text-gray-600 mb-3 font-bold text-lg">Rs. {{ number_format($part['price'], 2) }}</p>
                        <div class="flex items-center mt-auto">
                            <button class="flex-1 bg-blue-600 hover:bg-blue-700 text-white font-medium py-2 px-4 rounded-md text-center transition-colors duration-200">
                                <i class="fas fa-cart-plus mr-2"></i> Add to Cart
                            </button>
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
          
            @php
                $performanceParts = [
                   
                    [
                        'name' => 'Tyres',
                        'price' => 12500,
                        'image' => 'images/image32.jpg',
                        'category' => 'Wheels'
                    ],
                     [
                        'name' => 'Sport Alloy Wheels',
                        'price' => 24500,
                        'image' => 'images/image24.jpg',
                        'category' => 'Wheels'
                    ],



                    
                ];
            @endphp

            @foreach ($performanceParts as $part)
                <div class="part-card flex flex-col rounded-lg shadow-md overflow-hidden bg-white hover:shadow-lg">
                    <div class="relative">
                        <img src="{{ asset($part['image']) }}" class="card-image" alt="{{ $part['name'] }}">
                        <span class="absolute top-2 right-2 bg-red-100 text-red-800 text-xs font-semibold px-2 py-1 rounded">
                            {{ $part['category'] }}
                        </span>
                    </div>
                    <div class="p-4 flex flex-col flex-grow">
                        <h5 class="text-lg font-semibold text-gray-800 mb-2">{{ $part['name'] }}</h5>
                        <p class="text-gray-600 mb-3 font-bold text-lg">Rs. {{ number_format($part['price'], 2) }}</p>
                        <div class="flex items-center mt-auto">
                            <button class="flex-1 bg-red-600 hover:bg-red-700 text-white font-medium py-2 px-4 rounded-md text-center transition-colors duration-200">
                                <i class="fas fa-bolt mr-2"></i> Boost Performance
                            </button>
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
            @php
                $modParts = [
                    [
                        'name' => 'LED Headlight Assembly',
                        'price' => 8500,
                        'image' => 'images/image20.jpg',
                        'category' => 'Lighting'
                    ],
                    [
                        'name' => 'Carbon Fiber Wiper Blades',
                        'price' => 3200,
                        'image' => 'images/image21.jpg',
                        'category' => 'Exterior'
                    ],
                 
                    [
                        'name' => 'Carbon Fiber Front Grill',
                        'price' => 26200,
                        'image' => 'images/image26.jpg',
                        'category' => 'Exterior'
                    ],
                    [
                        'name' => 'LED Tail Lights',
                        'price' => 20000,
                        'image' => 'images/image27.jpg',
                        'category' => 'Lighting'
                    ],
                    [
                        'name' => 'Android-player',
                        'price' => 20000,
                        'image' => 'images/image35.jpg',
                        'category' => 'player'
                    ],
                      [
                        'name' => 'Speakers',
                        'price' => 10000,
                        'image' => 'images/image36.jpg',
                        'category' => 'Speakers'
                    ],
                      [
                        'name' => 'VIP-lightbar',
                        'price' => 6000,
                        'image' => 'images/image37.png',
                        'category' => 'Lighting'
                    ],
                      [
                        'name' => 'RGB headlights',
                        'price' => 20000,
                        'image' => 'images/image38.png',
                        'category' => 'Lighting'
                    ],
                ];
            @endphp

            @foreach ($modParts as $part)
                <div class="part-card flex flex-col rounded-lg shadow-md overflow-hidden bg-white hover:shadow-lg">
                    <div class="relative">
                        <img src="{{ asset($part['image']) }}" class="card-image" alt="{{ $part['name'] }}">
                        <span class="absolute top-2 right-2 bg-purple-100 text-purple-800 text-xs font-semibold px-2 py-1 rounded">
                            {{ $part['category'] }}
                        </span>
                    </div>
                    <div class="p-4 flex flex-col flex-grow">
                        <h5 class="text-lg font-semibold text-gray-800 mb-2">{{ $part['name'] }}</h5>
                        <p class="text-gray-600 mb-3 font-bold text-lg">Rs. {{ number_format($part['price'], 2) }}</p>
                        <div class="flex items-center mt-auto">
                            <button class="flex-1 bg-purple-600 hover:bg-purple-700 text-white font-medium py-2 px-4 rounded-md text-center transition-colors duration-200">
                                <i class="fas fa-star mr-2"></i> Customize
                            </button>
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
        <a href="{{ route('dashboard') }}" class="inline-flex items-center bg-gray-600 hover:bg-gray-700 text-white font-medium py-2 px-4 rounded-md transition-colors duration-200">
            <i class="fas fa-arrow-left mr-2"></i> Back to Dashboard
        </a>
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
</body>
</html>