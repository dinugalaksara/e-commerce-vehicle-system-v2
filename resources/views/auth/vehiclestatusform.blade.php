<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Vehicle Status Checker</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">
</head>
<body class="bg-gradient-to-br from-indigo-50 to-blue-100 min-h-screen flex items-center">
    <div class="container mx-auto px-4 max-w-2xl">
        <div class="bg-white rounded-xl shadow-2xl overflow-hidden">
          
            <!-- Header with icon -->
            <div class="bg-gradient-to-r from-indigo-600 to-blue-500 p-6 text-center relative">
                <!-- Back to Dashboard Button -->
                <div class="absolute top-4 left-4">
                    <a href="{{ route('dashboard') }}" class="inline-flex items-center px-3 py-1 bg-white/20 hover:bg-white/30 text-white rounded-full transition duration-200 text-sm font-medium">
                        <i class="fas fa-arrow-left mr-2"></i> Back to Dashboard
                    </a>
                </div>
                
                <div class="inline-flex items-center justify-center w-16 h-16 bg-white/20 rounded-full mb-4">
                    <i class="fas fa-car text-white text-2xl"></i>
                </div>
                <h1 class="text-3xl font-bold text-white mb-2">Vehicle Status Check</h1>
                <p class="text-blue-100">Verify your vehicle's current status in seconds</p>
            </div>
            
            <!-- Form Section -->
            <form class="p-8 space-y-6">
                <!-- Search by Plate Number -->
                <div class="space-y-2">
                    <h2 class="text-lg font-semibold text-gray-800 flex items-center">
                        <i class="fas fa-search mr-2 text-blue-500"></i>
                        Search by Plate Number
                    </h2>
                    <div class="flex">
                        <div class="relative flex-grow">
                            <input 
                                type="text" 
                                id="plateNumber" 
                                name="plateNumber" 
                                placeholder="Enter plate number" 
                                class="w-full pl-10 pr-4 py-3 border border-gray-300 rounded-l-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                                required
                            >
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <i class="fas fa-credit-card text-gray-400"></i>
                            </div>
                        </div>
                        <button 
                            type="button" 
                            class="bg-blue-500 hover:bg-blue-600 text-white px-4 rounded-r-lg transition duration-200"
                        >
                            Search
                        </button>
                    </div>
                </div>
                
                <!-- Divider -->
                <div class="relative">
                    <div class="absolute inset-0 flex items-center">
                        <div class="w-full border-t border-gray-300"></div>
                    </div>
                    <div class="relative flex justify-center">
                        <span class="px-2 bg-white text-sm text-gray-500">OR</span>
                    </div>
                </div>
                
                <!-- Search by VIN -->
                <div class="space-y-2">
                    <h2 class="text-lg font-semibold text-gray-800 flex items-center">
                        <i class="fas fa-barcode mr-2 text-blue-500"></i>
                        Search by VIN
                    </h2>
                    <div class="flex">
                        <div class="relative flex-grow">
                            <input 
                                type="text" 
                                id="vin" 
                                name="vin" 
                                placeholder="Enter 17-digit VIN" 
                                class="w-full pl-10 pr-4 py-3 border border-gray-300 rounded-l-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                            >
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <i class="fas fa-fingerprint text-gray-400"></i>
                            </div>
                        </div>
                        <button 
                            type="button" 
                            class="bg-blue-500 hover:bg-blue-600 text-white px-4 rounded-r-lg transition duration-200"
                        >
                            Search
                        </button>
                    </div>
                </div>
                
                <!-- Vehicle Type Quick Select -->
                <div class="pt-4">
                    <h2 class="text-lg font-semibold text-gray-800 mb-3 flex items-center">
                        <i class="fas fa-car-side mr-2 text-blue-500"></i>
                        Quick Select Vehicle Type
                    </h2>
                    <div class="grid grid-cols-4 gap-3">
                        <button type="button" class="vehicle-type-btn bg-blue-50 hover:bg-blue-100 border border-blue-200 text-blue-700">
                            <i class="fas fa-car text-lg"></i>
                            <span>Car</span>
                        </button>
                        <button type="button" class="vehicle-type-btn bg-blue-50 hover:bg-blue-100 border border-blue-200 text-blue-700">
                            <i class="fas fa-truck-pickup text-lg"></i>
                            <span>Truck</span>
                        </button>
                        <button type="button" class="vehicle-type-btn bg-blue-50 hover:bg-blue-100 border border-blue-200 text-blue-700">
                            <i class="fas fa-motorcycle text-lg"></i>
                            <span>Bike</span>
                        </button>
                        <button type="button" class="vehicle-type-btn bg-blue-50 hover:bg-blue-100 border border-blue-200 text-blue-700">
                            <i class="fas fa-bus text-lg"></i>
                            <span>Bus</span>
                        </button>
                    </div>
                </div>
                
                <!-- Advanced Options (Collapsible) -->
                <div class="pt-2">
                    <button type="button" class="flex items-center text-blue-600 hover:text-blue-800 text-sm font-medium">
                        <i class="fas fa-cog mr-2"></i>
                        Advanced Search Options
                        <i class="fas fa-chevron-down ml-2 text-xs"></i>
                    </button>
                </div>
                
                <!-- Submit Button -->
                <div class="pt-6">
                    <button 
                        type="submit" 
                        class="w-full bg-gradient-to-r from-indigo-600 to-blue-500 hover:from-indigo-700 hover:to-blue-600 text-white font-bold py-4 px-4 rounded-lg shadow-md transition duration-200 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2"
                    >
                        <i class="fas fa-search mr-2"></i>
                        Check Vehicle Status
                    </button>
                </div>
            </form>
            
            <!-- Footer Links -->
            <div class="bg-gray-50 px-8 py-4 border-t border-gray-200 flex justify-between items-center">
                <a href="#" class="text-sm text-gray-600 hover:text-blue-600">Need help?</a>
                <a href="#" class="text-sm text-gray-600 hover:text-blue-600">Privacy Policy</a>
                <a href="#" class="text-sm text-gray-600 hover:text-blue-600">Terms of Service</a>
            </div>
        </div>
    </div>

    <style>
        .vehicle-type-btn {
            @apply flex flex-col items-center justify-center p-3 rounded-lg transition duration-200;
        }
        .vehicle-type-btn span {
            @apply mt-2 text-xs font-medium;
        }
    </style>
</body>
</html>