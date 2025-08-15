<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Vehicle Management System</title>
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
                        <a href="{{ route('dashboard') }}" class="text-gray-500 hover:text-gray-700 mr-4">
                            <i class="fas fa-arrow-left text-xl"></i>
                        </a>
                        <h1 class="text-2xl font-bold text-gray-900">Admin Dashboard</h1>
                    </div>
                    <div class="flex space-x-3">
                        <a href="{{ route('admin.products.index') }}" 
                           class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg flex items-center">
                            <i class="fas fa-boxes mr-2"></i> Manage Products
                        </a>
                        <a href="{{ route('vehicle.list') }}" 
                           class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-lg flex items-center">
                            <i class="fas fa-car mr-2"></i> View Vehicles
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Main Content -->
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
            <!-- Statistics Cards -->
            <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
                <!-- Total Vehicles -->
                <div class="bg-white rounded-lg shadow-sm p-6 border-l-4 border-blue-500">
                    <div class="flex items-center">
                        <div class="bg-blue-100 p-3 rounded-full">
                            <i class="fas fa-car text-blue-600 text-2xl"></i>
                        </div>
                        <div class="ml-4">
                            <p class="text-sm font-medium text-gray-600">Total Vehicles</p>
                            <p class="text-2xl font-bold text-gray-900">{{ $totalVehicles }}</p>
                        </div>
                    </div>
                </div>

                <!-- Total Products -->
                <div class="bg-white rounded-lg shadow-sm p-6 border-l-4 border-green-500">
                    <div class="flex items-center">
                        <div class="bg-green-100 p-3 rounded-full">
                            <i class="fas fa-boxes text-green-600 text-2xl"></i>
                        </div>
                        <div class="ml-4">
                            <p class="text-sm font-medium text-gray-600">Total Products</p>
                            <p class="text-2xl font-bold text-gray-900">{{ $totalProducts }}</p>
                        </div>
                    </div>
                </div>

                <!-- Active Products -->
                <div class="bg-white rounded-lg shadow-sm p-6 border-l-4 border-purple-500">
                    <div class="flex items-center">
                        <div class="bg-purple-100 p-3 rounded-full">
                            <i class="fas fa-check-circle text-purple-600 text-2xl"></i>
                        </div>
                        <div class="ml-4">
                            <p class="text-sm font-medium text-gray-600">Active Products</p>
                            <p class="text-2xl font-bold text-gray-900">{{ $activeProducts }}</p>
                        </div>
                    </div>
                </div>

                <!-- Low Stock Products -->
                <div class="bg-white rounded-lg shadow-sm p-6 border-l-4 border-red-500">
                    <div class="flex items-center">
                        <div class="bg-red-100 p-3 rounded-full">
                            <i class="fas fa-exclamation-triangle text-red-600 text-2xl"></i>
                        </div>
                        <div class="ml-4">
                            <p class="text-sm font-medium text-gray-600">Low Stock</p>
                            <p class="text-2xl font-bold text-gray-900">{{ $lowStockProducts }}</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Recent Activity Grid -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                <!-- Recent Products -->
                <div class="bg-white rounded-lg shadow-sm">
                    <div class="px-6 py-4 border-b border-gray-200">
                        <div class="flex justify-between items-center">
                            <h2 class="text-lg font-medium text-gray-900">Recent Products</h2>
                            <a href="{{ route('admin.products.index') }}" class="text-blue-600 hover:text-blue-800 text-sm">View All</a>
                        </div>
                    </div>
                    <div class="p-6">
                        @if($recentProducts->count() > 0)
                            <div class="space-y-4">
                                @foreach($recentProducts as $product)
                                <div class="flex items-center space-x-4 p-3 bg-gray-50 rounded-lg">
                                    <div class="flex-shrink-0">
                                        @if($product->image)
                                            <img class="h-12 w-12 rounded-lg object-cover" src="{{ asset($product->image) }}" alt="{{ $product->name }}">
                                        @else
                                            <div class="h-12 w-12 rounded-lg bg-gray-200 flex items-center justify-center">
                                                <i class="fas fa-image text-gray-400"></i>
                                            </div>
                                        @endif
                                    </div>
                                                                            <div class="flex-1 min-w-0">
                                            <p class="text-sm font-medium text-gray-900 truncate">{{ $product->name }}</p>
                                            <p class="text-sm text-gray-500">Rs. {{ number_format($product->price, 2) }} • Stock: {{ $product->stock }}</p>
                                        </div>
                                        <div class="flex-shrink-0">
                                            <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full 
                                                {{ $product->is_active ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                                                {{ $product->is_active ? 'Active' : 'Inactive' }}
                                            </span>
                                        </div>
                                </div>
                                @endforeach
                            </div>
                        @else
                            <div class="text-center py-8 text-gray-500">
                                <i class="fas fa-box-open text-4xl text-gray-300 mb-4"></i>
                                <p>No products yet</p>
                                <a href="{{ route('admin.products.create') }}" class="text-blue-600 hover:text-blue-800">Add your first product</a>
                            </div>
                        @endif
                    </div>
                </div>

                <!-- Recent Vehicles -->
                <div class="bg-white rounded-lg shadow-sm">
                    <div class="px-6 py-4 border-b border-gray-200">
                        <div class="flex justify-between items-center">
                            <h2 class="text-lg font-medium text-gray-900">Recent Vehicles</h2>
                            <a href="{{ route('vehicle.list') }}" class="text-blue-600 hover:text-blue-800 text-sm">View All</a>
                        </div>
                    </div>
                    <div class="p-6">
                        @if($recentVehicles->count() > 0)
                            <div class="space-y-4">
                                @foreach($recentVehicles as $vehicle)
                                <div class="flex items-center space-x-4 p-3 bg-gray-50 rounded-lg">
                                    <div class="flex-shrink-0">
                                        <div class="h-12 w-12 rounded-lg bg-blue-100 flex items-center justify-center">
                                            <i class="fas fa-car text-blue-600"></i>
                                        </div>
                                    </div>
                                    <div class="flex-1 min-w-0">
                                        <p class="text-sm font-medium text-gray-900 truncate">{{ $vehicle->make }} {{ $vehicle->model }}</p>
                                        <p class="text-sm text-gray-500">{{ $vehicle->licensePlate }} • {{ $vehicle->ownerName }}</p>
                                    </div>
                                    <div class="flex-shrink-0">
                                        <span class="text-xs text-gray-500">{{ $vehicle->created_at->format('M d, Y') }}</span>
                                    </div>
                                </div>
                                @endforeach
                            </div>
                        @else
                            <div class="text-center py-8 text-gray-500">
                                <i class="fas fa-car text-4xl text-gray-300 mb-4"></i>
                                <p>No vehicles registered yet</p>
                                <a href="{{ route('vehicle.create') }}" class="text-blue-600 hover:text-blue-800">Register first vehicle</a>
                            </div>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Quick Actions -->
            <div class="mt-8 bg-white rounded-lg shadow-sm p-6">
                <h2 class="text-lg font-medium text-gray-900 mb-4">Quick Actions</h2>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <a href="{{ route('admin.products.create') }}" 
                       class="flex items-center p-4 border border-gray-200 rounded-lg hover:border-blue-300 hover:bg-blue-50 transition-colors">
                        <div class="bg-blue-100 p-3 rounded-full mr-4">
                            <i class="fas fa-plus text-blue-600"></i>
                        </div>
                        <div>
                            <h3 class="font-medium text-gray-900">Add New Product</h3>
                            <p class="text-sm text-gray-500">Create a new vehicle part</p>
                        </div>
                    </a>

                    <a href="{{ route('vehicle.create') }}" 
                       class="flex items-center p-4 border border-gray-200 rounded-lg hover:border-green-300 hover:bg-green-50 transition-colors">
                        <div class="bg-green-100 p-3 rounded-full mr-4">
                            <i class="fas fa-car text-green-600"></i>
                        </div>
                        <div>
                            <h3 class="font-medium text-gray-900">Register Vehicle</h3>
                            <p class="text-sm text-gray-500">Add a new vehicle</p>
                        </div>
                    </a>

                    <a href="{{ route('admin.products.index') }}" 
                       class="flex items-center p-4 border border-gray-200 rounded-lg hover:border-purple-300 hover:bg-purple-50 transition-colors">
                        <div class="bg-purple-100 p-3 rounded-full mr-4">
                            <i class="fas fa-cog text-purple-600"></i>
                        </div>
                        <div>
                            <h3 class="font-medium text-gray-900">Manage Inventory</h3>
                            <p class="text-sm text-gray-500">View and edit products</p>
                        </div>
                    </a>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
