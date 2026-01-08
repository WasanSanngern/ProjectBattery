<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Admin\DeviceController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\User\UserDeviceController;
use App\Http\Controllers\Admin\AdminCustomerController;
use App\Http\Controllers\Admin\AdminProfileController;
use App\Http\Controllers\User\UserBatteryController;
use App\Http\Controllers\WebhookRevController;
use App\Http\Controllers\MaintenanceHistoryController;
use App\Http\Controllers\Admin\PosController;
use App\Http\Controllers\Admin\StockController;
use App\Http\Controllers\Admin\EmployeeController;

// --- Part 1: Public Routes ---
Route::get('/', [HomeController::class, 'index'])->name('home');

// --- Part 2: Authenticated User Routes ---
Route::middleware(['auth', 'user'])->group(function () {
    Route::get('/dashboard', [UserBatteryController::class, 'index'])->name('dashboard');
    Route::get('/user/devices', [UserDeviceController::class, 'index'])->name('devices.index');
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// --- Part 3: Admin Routes ---
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::get('devices/latest', [DeviceController::class, 'getLatest'])->name('devices.latest');
    Route::get('devices/find-by-uid/{uid}', [DeviceController::class, 'findByUid'])->name('devices.findByUid');

    // Use resource routing for standard CRUD operations
    Route::resource('devices', DeviceController::class)->except(['create', 'store', 'show']);
    Route::resource('customers', AdminCustomerController::class);
    Route::resource('employees', EmployeeController::class);
    Route::resource('maintenance-histories', MaintenanceHistoryController::class);

    Route::get('/profile', [AdminProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [AdminProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [AdminProfileController::class, 'destroy'])->name('profile.destroy');

    Route::get('/pos', [PosController::class, 'index'])->name('pos.index');
    Route::get('/stock', [StockController::class, 'index'])->name('stock.index');
    Route::get('/stock/create', [StockController::class, 'create'])->name('stock.create');
    Route::post('/stock', [StockController::class, 'store'])->name('stock.store');
    Route::get('/stock/{battery_model}', [StockController::class, 'show'])->name('stock.show');
});

Route::post('/webhook-rev', [WebhookRevController::class, 'handleWebhook'])->name('webhook.rev');

// --- Part 4: Auth Routes ---
require __DIR__ . '/auth.php';
