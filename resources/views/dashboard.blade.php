<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Vehicle Management System - Dashboard</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script>
      tailwind.config = {
        theme: {
          extend: {
            colors: {
              'primary': '#1e40af',
              'secondary': '#9333ea',
              'accent': '#f59e0b',
            }
          }
        }
      }
    </script>
  </head>
  <body class="bg-gray-100">
    <div class="flex min-h-screen">
      <!-- Sidebar -->
      <nav class="hidden md:block w-64 bg-gray-800 text-white">
        <div class="flex justify-center my-4">
          <img src="{{ asset('images/image2.jpg') }}" width="150" alt="Logo">
        </div>
        <div class="space-y-1 px-2">
          <a href="#" class="block px-4 py-2 rounded hover:bg-gray-700 transition duration-150">Dashboard</a>
          <a href="{{ route('vehicle.list') }}" class="block px-4 py-2 rounded hover:bg-gray-700 transition duration-150">Vehicle List</a>
          <a href="{{ route('item') }}" class="block px-4 py-2 rounded hover:bg-gray-700 transition duration-150">Items</a>
          <a href="{{ route('payment') }}" class="block px-4 py-2 rounded hover:bg-gray-700 transition duration-150">Payments</a>
          <a href="{{ route('vehicle.create') }}" class="block px-4 py-2 rounded hover:bg-gray-700 transition duration-150">
            Register Vehicle
          </a>
          <a href="{{ route('vehicle.status.create') }}" class="block px-4 py-2 rounded hover:bg-gray-700 transition duration-150">
            Vehicle Repair Status
          </a>
          <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="bg-red-500 hover:bg-red-600 text-white px-4 py-2 rounded">
                Logout
            </button>
  `       </form>

        </div>
      </nav>

      <!-- Main Content -->
      <main class="flex-1 overflow-y-auto">
        <!-- Hero Banner -->
        <div class="relative h-64 md:h-96 bg-gradient-to-r from-primary to-secondary">
          <img src="{{ asset('images/image30.jpg') }}" 
     alt="Toyota Hilux" 
     class="absolute inset-0 w-full h-full object-cover opacity-70">
          <div class="absolute inset-0 bg-black/30 flex items-center">
            <div class="container mx-auto px-6 text-white">
              <h1 class="text-4xl md:text-6xl font-bold mb-4">Vehicle Management Pro</h1>
              <p class="text-xl md:text-2xl mb-6">Streamline your fleet operations with our powerful tools</p>
              <a href="{{ route('vehicle.create') }}" 
   class="inline-block bg-accent hover:bg-yellow-700 text-white font-bold py-3 px-8 rounded-lg text-lg transition-all">
    Get Started
</a>
            </div>
          </div>
        </div>
      
        <div class="px-6 py-4 border-b">
    <div class="flex justify-between items-center">
        <div class="p-6 bg-white rounded shadow">
            {{-- Added mb-4 class for a bottom margin --}}
            <h1 class="mb-4">Welcome, {{ Auth::user()->name }}</h1>
            
            @auth
                @if(Auth::user()->role === 'admin')
                <div class="flex space-x-2">
                    <a href="{{ route('admin.dashboard') }}" class="btn bg-blue-500 px-4 py-2 rounded">Admin Panel</a>
                    <a href="{{ route('admin.products.index') }}" class="btn bg-green-500 px-4 py-2 rounded">Manage Products</a>
                </div>
                @endif
            @endauth
        </div>

        <div class="text-sm text-gray-500">Last updated: <span id="current-date"></span></div>
    </div>
</div>

        @if (session('success'))
          <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mx-4 mt-4">
            {{ session('success') }}
          </div>
        @endif

        <!-- Stats Cards -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 p-4">
          <!-- Total Vehicles Card -->
          <div class="bg-white rounded-lg shadow-lg border-t-4 border-primary transform hover:scale-105 transition-transform">
            <div class="p-6 flex items-center">
              <div class="bg-primary/10 p-3 rounded-full mr-4">
                <i class="fas fa-car text-primary text-2xl"></i>
              </div>
              <div>
                <h5 class="text-lg font-medium text-gray-500">Total Vehicles</h5>
                <p class="text-3xl font-bold mt-1">{{ $totalVehicles ?? 0 }}</p>
              </div>
            </div>
          </div>

          <!-- Orders Card -->
          <div class="bg-white rounded-lg shadow-lg border-t-4 border-green-500 transform hover:scale-105 transition-transform">
            <div class="p-6 flex items-center">
              <div class="bg-green-100 p-3 rounded-full mr-4">
                <i class="fas fa-shopping-cart text-green-600 text-2xl"></i>
              </div>
              <div>
                <h5 class="text-lg font-medium text-gray-500">Active Orders</h5>
                <p class="text-3xl font-bold mt-1">{{ $activeOrders ?? 0 }}</p>
                <p class="text-sm text-green-600 mt-1"><i class="fas fa-arrow-up"></i> Active vehicles</p>
              </div>
            </div>
          </div>

          <!-- Pending Payments Card -->
          <div class="bg-white rounded-lg shadow-lg border-t-4 border-accent transform hover:scale-105 transition-transform">
            <div class="p-6 flex items-center">
              <div class="bg-yellow-100 p-3 rounded-full mr-4">
                <i class="fas fa-money-bill-wave text-accent text-2xl"></i>
              </div>
              <div>
                <h5 class="text-lg font-medium text-gray-500">Pending Payments</h5>
                <p class="text-3xl font-bold mt-1">{{ $pendingPayments ?? 0 }}</p>
               
              </div>
            </div>
          </div>
        </div>

        <!-- Vehicle Selection Section -->
        <div class="bg-white rounded-xl shadow-xl m-4 p-6 border border-gray-200">
          <h2 class="text-2xl font-bold text-gray-800 mb-6 flex items-center">
            <i class="fas fa-search mr-3 text-primary"></i> Find Parts for Your Vehicle
          </h2>
          
          <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
           
            
            <!-- Make Selector -->
            <div class="bg-gray-50 p-4 rounded-lg">
              <label class="block text-sm font-medium text-gray-700 mb-2">2. Select Make</label>
              <select class="w-full p-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary focus:border-primary">
                <option value="">All Makes</option>
                <option value="toyota">Toyota</option>
                <option value="honda">Honda</option>
                <option value="ford">Ford</option>
              </select>
            </div>
          
            
            <!-- Search Button -->
            <div class="flex items-end">
              <button class="w-full h-full bg-primary hover:bg-blue-800 text-white font-bold py-3 px-6 rounded-lg transition-colors flex items-center justify-center">
                <i class="fas fa-search mr-2"></i> Find Parts
              </button>
            </div>
          </div>
        </div>

        <!-- Featured Promotions -->
        <div class="m-4">
          <h2 class="text-2xl font-bold text-gray-800 mb-6 flex items-center">
            <i class="fas fa-tags mr-3 text-secondary"></i> Hot Deals & Promotions
          </h2>
          
          <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <!-- Mega Discount Banner -->
            <div class="relative rounded-xl overflow-hidden h-48 bg-gradient-to-r from-secondary to-purple-600 shadow-lg">
              <div class="absolute inset-0 flex items-center p-8 text-white">
                <div class="w-2/3">
                  <span class="inline-block bg-white/20 backdrop-blur-sm text-white px-4 py-1 rounded-full text-sm font-semibold mb-3">LIMITED TIME OFFER</span>
                  <h3 class="text-2xl font-bold mb-2">MEGA SUMMER SALE</h3>
                  <p class="text-lg mb-4">Up to 50% off on select items</p>
                  <button class="bg-white text-secondary font-bold py-2 px-6 rounded-full hover:bg-gray-100 transition-colors">
                    Shop Now <i class="fas fa-arrow-right ml-2"></i>
                  </button>
                </div>
              </div>
              <div class="absolute right-0 bottom-0 w-1/3 h-full bg-[url('https://images.unsplash.com/photo-1492144534655-ae79c964c9d7?auto=format&fit=crop&w=500')] bg-cover bg-center">
              </div>
            </div>
            
            <!-- Flash Sale Countdown -->
            <div class="relative rounded-xl overflow-hidden h-48 bg-gradient-to-r from-accent to-yellow-500 shadow-lg">
              <div class="absolute inset-0 flex items-center p-8 text-white">
                <div>
                  <span class="inline-block bg-white/20 backdrop-blur-sm text-white px-4 py-1 rounded-full text-sm font-semibold mb-3">FLASH SALE</span>
                  <h3 class="text-2xl font-bold mb-2">24-HOUR DEAL</h3>
                  <div class="flex gap-2 mb-4">
                    <div class="bg-white/20 p-2 rounded text-center w-14">
                      <div class="font-bold text-xl" id="countdown-hours">12</div>
                      <div class="text-xs">HOURS</div>
                    </div>
                    <div class="bg-white/20 p-2 rounded text-center w-14">
                      <div class="font-bold text-xl" id="countdown-minutes">45</div>
                      <div class="text-xs">MINUTES</div>
                    </div>
                    <div class="bg-white/20 p-2 rounded text-center w-14">
                      <div class="font-bold text-xl" id="countdown-seconds">30</div>
                      <div class="text-xs">SECONDS</div>
                    </div>
                  </div>
                  <button class="bg-white text-accent font-bold py-2 px-6 rounded-full hover:bg-gray-100 transition-colors">
                    Don't Miss Out <i class="fas fa-bolt ml-2"></i>
                  </button>
                </div>
              </div>
            </div>
          </div>
        </div>

        <!-- Parts Categories -->
        <div class="bg-white rounded-xl shadow-xl m-4 p-6">
          <h2 class="text-2xl font-bold text-gray-800 mb-6 flex items-center">
            <i class="fas fa-boxes mr-3 text-primary"></i> Shop by Category
          </h2>
          
          <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
      <!-- Category 1 -->
<a href="{{ route('item') }}" class="block">
  <div class="bg-gray-50 rounded-lg overflow-hidden border border-gray-200 transform hover:scale-105 transition-transform">
    <div class="h-32 bg-[url('https://images.unsplash.com/photo-1551830820-330a71b99659?auto=format&fit=crop&w=500')] bg-cover bg-center"></div>
    <div class="p-4">
      <h3 class="font-bold text-lg mb-1">Performance Parts</h3>
      <p class="text-sm text-gray-600">Up to 30% off</p>
    </div>
  </div>
</a>

            <!-- Category 2 -->
            <a href="{{ route('item') }}#wheels-tires" class="block">
  <div class="bg-gray-50 rounded-lg overflow-hidden border border-gray-200 transform hover:scale-105 transition-transform">
    <div class="h-32 bg-[url('images/image34.jpg')] bg-cover bg-center"></div>
    <div class="p-4">
      <h3 class="font-bold text-lg mb-1">Wheels & Tires</h3>
      <p class="text-sm text-gray-600">Summer specials</p>
    </div>
  </div>
</a>

            
            <!-- Category 3 -->
             <a href="{{ route('item') }}#modification-parts" class="block">
            <div class="bg-gray-50 rounded-lg overflow-hidden border border-gray-200 transform hover:scale-105 transition-transform">
              <div class="h-32 bg-[url('https://images.unsplash.com/photo-1494905998402-395d579af36f?auto=format&fit=crop&w=500')] bg-cover bg-center"></div>
              <div class="p-4">
                <h3 class="font-bold text-lg mb-1">Interior Accessories</h3>
                <p class="text-sm text-gray-600">New arrivals</p>
              </div>
            </div>
          </div>
        </div>

        <!-- Recent Vehicle Registrations -->
        <div class="bg-white rounded-xl shadow-xl m-4 p-6">
          <div class="flex justify-between items-center mb-6">
            <h2 class="text-2xl font-bold text-gray-800 flex items-center">
              <i class="fas fa-clock mr-3 text-primary"></i> Recent Activity
            </h2>
            <a href="{{ route('vehicle.list') }}" class="text-primary hover:underline">View All</a>
          </div>
          
          <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
              <thead class="bg-gray-50">
                <tr>
                  <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Vehicle</th>
                  <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Owner</th>
                  <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Date</th>
                  <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                  <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Action</th>
                </tr>
              </thead>
              <tbody class="bg-white divide-y divide-gray-200">
                @forelse($recentVehicles as $vehicle)
                <tr>
                  <td class="px-6 py-4 whitespace-nowrap">
                    <div class="flex items-center">
                      <div class="flex-shrink-0 h-10 w-10 bg-blue-100 rounded-full flex items-center justify-center">
                        <i class="fas fa-car text-blue-600"></i>
                      </div>
                      <div class="ml-4">
                        <div class="text-sm font-medium text-gray-900">{{ $vehicle->make }} {{ $vehicle->model }}</div>
                        <div class="text-sm text-gray-500">{{ $vehicle->licensePlate }}</div>
                      </div>
                    </div>
                  </td>
                  <td class="px-6 py-4 whitespace-nowrap">
                    <div class="text-sm text-gray-900">{{ $vehicle->ownerName }}</div>
                    <div class="text-sm text-gray-500">{{ $vehicle->ownerEmail ?? 'N/A' }}</div>
                  </td>
                  <td class="px-6 py-4 whitespace-nowrap">
                    <div class="text-sm text-gray-900">{{ $vehicle->created_at->format('M d, Y H:i A') }}</div>
                  </td>
                  <td class="px-6 py-4 whitespace-nowrap">
                    @if($vehicle->statuses->count() > 0)
                      @php
                        $latestStatus = $vehicle->statuses->sortByDesc('created_at')->first();
                      @endphp
                      <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full 
                        {{ $latestStatus->status === 'active' ? 'bg-green-100 text-green-800' : 
                           ($latestStatus->status === 'pending_payment' ? 'bg-yellow-100 text-yellow-800' : 'bg-gray-100 text-gray-800') }}">
                        {{ ucfirst(str_replace('_', ' ', $latestStatus->status)) }}
                      </span>
                    @else
                      <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-gray-100 text-gray-800">
                        No Status
                      </span>
                    @endif
                  </td>
                  <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                    <a href="{{ route('vehicle.list') }}" class="text-primary hover:underline">View</a>
                  </td>
                </tr>
                @empty
                <tr>
                  <td colspan="5" class="px-6 py-4 text-center text-gray-500">
                    No vehicles found. <a href="{{ route('vehicle.create') }}" class="text-primary hover:underline">Register your first vehicle</a>
                  </td>
                </tr>
                @endforelse
              </tbody>
            </table>
          </div>
        </div>
      </main>
    </div>

    <script>
      // Set current date
      document.getElementById('current-date').textContent = new Date().toLocaleDateString('en-US', { 
        weekday: 'long', 
        year: 'numeric', 
        month: 'long', 
        day: 'numeric' 
      });

      // Countdown timer for flash sale
      function updateCountdown() {
        const now = new Date();
        const endOfDay = new Date();
        endOfDay.setHours(23, 59, 59, 999);
        
        const diff = endOfDay - now;
        
        const hours = Math.floor((diff % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
        const minutes = Math.floor((diff % (1000 * 60 * 60)) / (1000 * 60));
        const seconds = Math.floor((diff % (1000 * 60)) / 1000);
        
        document.getElementById('countdown-hours').textContent = hours.toString().padStart(2, '0');
        document.getElementById('countdown-minutes').textContent = minutes.toString().padStart(2, '0');
        document.getElementById('countdown-seconds').textContent = seconds.toString().padStart(2, '0');
      }
      
      setInterval(updateCountdown, 1000);
      updateCountdown();

      // Dynamic vehicle selection could be added here
    </script>
  </body>
</html>