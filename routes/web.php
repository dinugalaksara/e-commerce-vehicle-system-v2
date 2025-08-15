<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\ItemController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\VehicleController;
use App\Http\Controllers\VehicleRegisterFormController; 
use App\Http\Controllers\VehicleStatusController;
use App\Http\Controllers\CartController;

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AdminProductController;
use App\Http\Controllers\MechanicController;
use App\Http\Controllers\CustomerController;



Route::get('/', function () {
    return view('welcome');
});



Route::middleware('auth')->group(function () {
    Route::get('/vehicles', [VehicleController::class, 'index'])->name('vehicle.list');
});




// Authentication routes
Route::get('login', [AuthController::class, 'index'])->name('login');
//Route::post('post-login', [AuthController::class, 'postLogin'])->name('login.post'); 
Route::post('post-login', [AuthController::class, 'postLogin'])->name('login.post'); 



Route::get('registration', [AuthController::class, 'registration'])->name('register');
Route::post('post-registration', [AuthController::class, 'postRegistration'])->name('register.post'); 

Route::post('/logout', [AuthController::class, 'logout'])->name('logout');


// Protected routes
Route::middleware('auth')->group(function () {
    Route::get('dashboard', [AuthController::class, 'dashboard'])->name('dashboard');
Route::get('/item', [ItemController::class, 'index'])->name('item');
Route::get('/payment', [PaymentController::class, 'showPaymentForm'])->name('payment');
Route::post('/payment/process', [PaymentController::class, 'processPayment'])->name('payment.process');
//  Route::get('/vehicles', [VehicleController::class, 'index'])->name('vehicle.list')->middleware('auth');





Route::middleware('auth')->group(function () {
    Route::get('/vehicles/register', [VehicleRegisterFormController::class, 'create'])->name('vehicle.create');
    Route::post('/vehicles/register', [VehicleRegisterFormController::class, 'store'])->name('vehicle.store');
});

Route::get('/vehicle/status/create', [VehicleStatusController::class, 'create'])->name('vehicle.status.create');
Route::post('/vehicle/status/store', [VehicleStatusController::class, 'store'])->name('vehicle.status.store');

});



Route::middleware(['auth'])->group(function () {
    Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
    Route::post('/cart/add/{id}', [CartController::class, 'add'])->name('cart.add');
    Route::post('/cart/update/{id}', [CartController::class, 'update'])->name('cart.update');
    Route::post('/cart/remove/{id}', [CartController::class, 'remove'])->name('cart.remove');
    Route::post('/cart/clear', [CartController::class, 'clear'])->name('cart.clear');
});



Route::get('/vehicle/search', [VehicleStatusController::class, 'search'])->name('vehicle.search');




// Admin routes
Route::middleware(['role:admin'])->group(function () {
    Route::get('/admin/dashboard', [AdminController::class, 'index'])->name('admin.dashboard');
    
    // Admin Product Management Routes
    Route::resource('admin/products', AdminProductController::class)->names([
        'index' => 'admin.products.index',
        'create' => 'admin.products.create',
        'store' => 'admin.products.store',
        'edit' => 'admin.products.edit',
        'update' => 'admin.products.update',
        'destroy' => 'admin.products.destroy',
    ]);
    
    Route::patch('/admin/products/{product}/toggle-status', [AdminProductController::class, 'toggleStatus'])->name('admin.products.toggle-status');
    

});

// Mechanic routes
Route::middleware(['role:mechanic'])->group(function () {
    Route::get('/mechanic/dashboard', [MechanicController::class, 'index'])->name('mechanic.dashboard');
    // More mechanic-only routes
});

// Customer routes
Route::middleware(['role:customer'])->group(function () {
    Route::get('/customer/dashboard', [CustomerController::class, 'index'])->name('customer.dashboard');
    // More customer-only routes
});

Route::put('/vehicle-status/{id}', [VehicleStatusController::class, 'update'])
    ->name('vehicle-status.update')
    ->middleware('auth'); // optionally, add admin middleware
    

Route::delete('/vehicle/{vehicle}', [VehicleController::class, 'destroy'])->name('vehicle.destroy');


Route::middleware(['auth'])->group(function () {
    Route::get('/vehicles', [VehicleController::class, 'index'])->name('vehicle.list'); // <-- route name
    Route::get('/vehicles/{vehicle}/edit', [VehicleController::class, 'edit'])->name('vehicle.edit');
    Route::delete('/vehicles/{vehicle}', [VehicleController::class, 'destroy'])->name('vehicle.destroy');
});



Route::middleware(['auth'])->group(function () {
    // Vehicle list
    Route::get('/vehicles', [VehicleController::class, 'index'])->name('vehicle.list');

    // Show single vehicle
    Route::get('/vehicles/{vehicle}', [VehicleController::class, 'show'])->name('vehicle.show');

    // Edit vehicle
    Route::get('/vehicles/{vehicle}/edit', [VehicleController::class, 'edit'])->name('vehicle.edit');

    // Delete vehicle
    Route::delete('/vehicles/{vehicle}', [VehicleController::class, 'destroy'])->name('vehicle.destroy');
});













