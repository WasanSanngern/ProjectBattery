<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Admin\AdminBatteryController;
use App\Http\Controllers\User\UserBatteryController;
use App\Http\Controllers\Admin\AdminCustomerController;
use App\Http\Controllers\WebhookController;

// --- 1. ตั้งชื่อเล่น (Alias) ให้กับ Controller ที่ชื่อซ้ำกัน ---
use App\Http\Controllers\Admin\DeviceController as AdminDeviceController;
use App\Http\Controllers\User\UserDeviceController;

Route::post('/device-webhook', [WebhookController::class, 'receive']);

// --- ส่วนที่ 1: Route สำหรับบุคคลทั่วไป (ไม่ต้อง Login) ---
Route::get('/', [HomeController::class, 'index'])->name('home');

// --- ส่วนที่ 2: Route สำหรับผู้ใช้ที่ Login แล้ว (User ทั่วไปเท่านั้น) ---
Route::middleware(['auth', 'user'])->group(function () {
    // ... routes ของ user ...
    Route::get('/dashboard', [UserBatteryController::class, 'index'])->name('dashboard');

    // --- 2. เรียกใช้ Controller ของ User ด้วยชื่อเล่นที่ตั้งไว้ ---
    Route::get('/user/devices', [UserDeviceController::class, 'index'])->name('devices.index');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// --- ส่วนที่ 3: Route สำหรับ Admin ---
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminBatteryController::class, 'dashboard'])->name('dashboard');
    Route::resource('batteries', AdminBatteryController::class)->except(['index']);
    Route::resource('customers', AdminCustomerController::class);

    // --- 3. เรียกใช้ Controller ของ Admin ด้วยชื่อเล่นที่ตั้งไว้ ---
    Route::resource('devices', AdminDeviceController::class);

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// --- ส่วนที่ 4: Route สำหรับการยืนยันตัวตน (Login, Register, etc.) ---
require __DIR__ . '/auth.php';
