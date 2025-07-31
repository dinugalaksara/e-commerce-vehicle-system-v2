<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register New Vehicle</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-gray-50">
    <div class="container mx-auto px-4 py-8 max-w-4xl">
        <!-- Header Section -->
        <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-8 gap-4">
            <div>
                <h1 class="text-3xl font-bold text-gray-800">Register New Vehicle</h1>
                <p class="text-gray-600 mt-1">Add a new vehicle to your fleet</p>
            </div>
            <div class="flex gap-3 w-full md:w-auto">
                <a href="/vehicles" class="w-full md:w-auto bg-gray-200 hover:bg-gray-300 text-gray-800 px-4 py-2 rounded-md flex items-center justify-center gap-2 transition-colors">
                    <i class="fas fa-arrow-left"></i> Back to List
                </a>

                <a href="/dashboard" class="w-full md:w-auto bg-gray-200 hover:bg-gray-300 text-gray-800 px-4 py-2 rounded-md flex items-center justify-center gap-2 transition-colors">
                    <i class="fas fa-arrow-left"></i> Dashboard
                </a>
            </div>
        </div>

        <!-- Registration Form -->
        <div class="bg-white p-6 rounded-lg shadow-sm">
            <form>
                <!-- Vehicle Information Section -->
                <div class="mb-8">
                    <h2 class="text-xl font-semibold text-gray-800 mb-4 border-b pb-2">
                        <i class="fas fa-car mr-2 text-blue-600"></i>Vehicle Information
                    </h2>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <!-- License Plate -->
                        <div>
                            <label for="licensePlate" class="block text-sm font-medium text-gray-700 mb-1">License Plate*</label>
                            <input type="text" id="licensePlate" name="licensePlate" required
                                class="block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500"
                                placeholder="ABC-1234">
                        </div>
                        
                        <!-- VIN -->
                        <div>
                            <label for="vin" class="block text-sm font-medium text-gray-700 mb-1">VIN (Vehicle Identification Number)</label>
                            <input type="text" id="vin" name="vin"
                                class="block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500"
                                placeholder="1HGBH41JXMN109186">
                        </div>
                        
                        <!-- Make -->
                        <div>
                            <label for="make" class="block text-sm font-medium text-gray-700 mb-1">Make*</label>
                            <input type="text" id="make" name="make" required
                                class="block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500"
                                placeholder="Toyota">
                        </div>
                        
                        <!-- Model -->
                        <div>
                            <label for="model" class="block text-sm font-medium text-gray-700 mb-1">Model*</label>
                            <input type="text" id="model" name="model" required
                                class="block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500"
                                placeholder="Camry">
                        </div>
                        
                        <!-- Year -->
                        <div>
                            <label for="year" class="block text-sm font-medium text-gray-700 mb-1">Year*</label>
                            <input type="number" id="year" name="year" min="1900" max="2099" required
                                class="block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500"
                                placeholder="2023">
                        </div>
                        
                        <!-- Vehicle Type -->
                        <div>
                            <label for="vehicleType" class="block text-sm font-medium text-gray-700 mb-1">Vehicle Type*</label>
                            <select id="vehicleType" name="vehicleType" required
                                class="block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                                <option value="">Select a type</option>
                                <option value="sedan">Sedan</option>
                                <option value="suv">SUV</option>
                                <option value="truck">Truck</option>
                                <option value="van">Van</option>
                                <option value="motorcycle">Motorcycle</option>
                                <option value="other">Other</option>
                            </select>
                        </div>
                        
                        <!-- Color -->
                        <div>
                            <label for="color" class="block text-sm font-medium text-gray-700 mb-1">Color</label>
                            <input type="text" id="color" name="color"
                                class="block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500"
                                placeholder="Red">
                        </div>
                        
                        <!-- Mileage -->
                        <div>
                            <label for="mileage" class="block text-sm font-medium text-gray-700 mb-1">Current Mileage</label>
                            <div class="relative rounded-md shadow-sm">
                                <input type="number" id="mileage" name="mileage" min="0"
                                    class="block w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-blue-500 focus:border-blue-500"
                                    placeholder="0">
                                <div class="absolute inset-y-0 right-0 pr-3 flex items-center pointer-events-none">
                                    <span class="text-gray-500 sm:text-sm">km</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Owner Information Section -->
                <div class="mb-8">
                    <h2 class="text-xl font-semibold text-gray-800 mb-4 border-b pb-2">
                        <i class="fas fa-user-tie mr-2 text-blue-600"></i>Owner Information
                    </h2>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <!-- Owner Name -->
                        <div>
                            <label for="ownerName" class="block text-sm font-medium text-gray-700 mb-1">Owner Name*</label>
                            <input type="text" id="ownerName" name="ownerName" required
                                class="block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500"
                                placeholder="John Smith">
                        </div>
                        
                        <!-- Owner Email -->
                        <div>
                            <label for="ownerEmail" class="block text-sm font-medium text-gray-700 mb-1">Owner Email</label>
                            <input type="email" id="ownerEmail" name="ownerEmail"
                                class="block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500"
                                placeholder="owner@example.com">
                        </div>
                    </div>
                </div>
                
                <!-- Additional Notes Section -->
                <div class="mb-8">
                    <h2 class="text-xl font-semibold text-gray-800 mb-4 border-b pb-2">
                        <i class="fas fa-edit mr-2 text-blue-600"></i>Additional Information
                    </h2>
                    
                    <div>
                        <label for="notes" class="block text-sm font-medium text-gray-700 mb-1">Notes</label>
                        <textarea id="notes" name="notes" rows="3"
                            class="block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500"
                            placeholder="Any additional notes about the vehicle..."></textarea>
                    </div>
                </div>
                
                <!-- Form Actions -->
                <div class="flex justify-end gap-3 pt-4 border-t border-gray-200">
                    <button type="reset" class="bg-gray-200 hover:bg-gray-300 text-gray-800 px-4 py-2 rounded-md transition-colors">
                        Reset Form
                    </button>
                    <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-2 rounded-md transition-colors">
                        Register Vehicle
                    </button>
                </div>
            </form>
        </div>
    </div>
</body>
</html>