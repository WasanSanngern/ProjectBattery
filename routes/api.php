<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\DeviceController;

Route::middleware(['auth:sanctum'])->get('/user', function (Request $request) {
    return $request->user();
});

Route::post('/devices/update-warranty', [DeviceController::class, 'updateWarranty']);
Route::post('/rfid/scan', [DeviceController::class, 'handleRfidScan']);
