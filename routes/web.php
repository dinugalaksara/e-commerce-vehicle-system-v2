<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\ItemController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\VehicleController;
use App\Http\Controllers\VehicleRegisterFormController; 
use App\Http\Controllers\VehicleStatusController;

Route::get('/', function () {
    return view('welcome');
});



Route::middleware('auth')->group(function () {
    Route::get('/vehicles', [VehicleController::class, 'index'])->name('vehicle.list');
});




// Authentication routes
Route::get('login', [AuthController::class, 'index'])->name('login');
Route::post('post-login', [AuthController::class, 'postLogin'])->name('login.post'); 
Route::get('registration', [AuthController::class, 'registration'])->name('register');
Route::post('post-registration', [AuthController::class, 'postRegistration'])->name('register.post'); 
Route::get('logout', [AuthController::class, 'logout'])->name('logout');

// Protected routes
Route::middleware('auth')->group(function () {
    Route::get('dashboard', [AuthController::class, 'dashboard'])->name('dashboard');
Route::get('/item', [ItemController::class, 'index'])->name('item');
Route::get('/payment', [PaymentController::class, 'showPaymentForm'])->name('payment');
//  Route::get('/vehicles', [VehicleController::class, 'index'])->name('vehicle.list')->middleware('auth');





Route::middleware('auth')->group(function () {
    Route::get('/vehicles/register', [VehicleRegisterFormController::class, 'create'])->name('vehicle.create');
    Route::post('/vehicles/register', [VehicleRegisterFormController::class, 'store'])->name('vehicle.store');
});

Route::get('/vehicle/status/create', [VehicleStatusController::class, 'create'])->name('vehicle.status.create');
Route::post('/vehicle/status/store', [VehicleStatusController::class, 'store'])->name('vehicle.status.store');







});
