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
            <form action="{{ route('vehicle.search') }}" method="GET" class="p-8 space-y-6">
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
                                name="plate_number" 
                                placeholder="Enter plate number" 
                                class="w-full pl-10 pr-4 py-3 border border-gray-300 rounded-l-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                                required
                            >
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <i class="fas fa-credit-card text-gray-400"></i>
                            </div>
                        </div>
                        <button 
                            type="submit" 
                            class="bg-blue-500 hover:bg-blue-600 text-white px-4 rounded-r-lg transition duration-200"
                        >
                            Search
                        </button>
                    </div>
                </div>
            </form>

            @if(isset($vehicle))
                <div class="mt-6 p-4 bg-green-50 rounded-lg border border-green-200">
                    <h3 class="text-lg font-semibold text-green-700">Vehicle Found:</h3>
                    <p>Plate: {{ $vehicle->licensePlate }}</p>
                    <p>Make: {{ $vehicle->make }}</p>
                    <p>Model: {{ $vehicle->model }}</p>
                    <p>Year: {{ $vehicle->year }}</p>

                    @if($status)
                        <div class="mt-4 p-3 bg-white rounded-md shadow relative">
                            <h4 class="font-semibold text-gray-800">Current Status:</h4>
                            <p>Status: <span class="font-medium text-blue-600">{{ $status->status }}</span></p>
                            <p>Remarks: {{ $status->remarks ?? 'No remarks' }}</p>

                            @if(Auth::user()->role === 'admin')
    <div class="mt-4 flex gap-2">
        <!-- Edit Button -->
        <button 
            type="button" 
            class="bg-yellow-500 hover:bg-yellow-600 text-white px-4 py-2 rounded-md transition duration-200"
            onclick="openEditModal({{ $vehicle->id }})"
        >
            Edit
        </button>

        <!-- Delete Button -->
        <form action="{{ route('vehicle.destroy', $vehicle->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this vehicle?');">
            @csrf
            @method('DELETE')
            <button 
                type="submit" 
                class="bg-red-500 hover:bg-red-600 text-white px-4 py-2 rounded-md transition duration-200"
            >
                Delete
            </button>
        </form>
    </div>
@endif

                        </div>
                    @endif

                </div>
            @endif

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

    <!-- Edit Status Modal -->
    <div id="editModal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center hidden">
        <div class="bg-white rounded-lg w-full max-w-md p-6 relative">
            <h3 class="text-xl font-semibold mb-4">Edit Vehicle Status</h3>
            <form id="editStatusForm" method="POST">
                @csrf
                @method('PUT')
                <input type="hidden" name="status_id" id="status_id">
                
                <div class="mb-4">
                    <label for="status" class="block text-sm font-medium text-gray-700">Status</label>
                    <input type="text" name="status" id="status" class="w-full px-3 py-2 border rounded-md" required>
                </div>
                
                <div class="mb-4">
                    <label for="remarks" class="block text-sm font-medium text-gray-700">Remarks</label>
                    <textarea name="remarks" id="remarks" class="w-full px-3 py-2 border rounded-md"></textarea>
                </div>

                <div class="flex justify-end gap-2">
                    <button type="button" class="bg-gray-300 px-4 py-2 rounded" onclick="closeEditModal()">Cancel</button>
                    <button type="submit" class="bg-blue-500 px-4 py-2 text-white rounded">Save</button>
                </div>
            </form>
        </div>
    </div>



    

    <script>
        function openEditModal(id, status, remarks) {
            document.getElementById('editModal').classList.remove('hidden');
            document.getElementById('status_id').value = id;
            document.getElementById('status').value = status;
            document.getElementById('remarks').value = remarks;

            // Update the form action dynamically
            document.getElementById('editStatusForm').action = '/vehicle-status/' + id;
        }

        function closeEditModal() {
            document.getElementById('editModal').classList.add('hidden');
        }
    </script>




</body>
</html>