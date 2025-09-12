<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Log;

Route::post('/webhook/receive', function (Request $request) {
    // รับข้อมูลทั้งหมดที่ส่งเข้ามา
    $data = $request->all();

    // บันทึกข้อมูลลง Log เพื่อตรวจสอบ
    // Log จะอยู่ที่ storage/logs/laravel.log
    Log::info('Webhook Received:', $data);

    // ส่งคำตอบกลับไปว่าได้รับข้อมูลเรียบร้อยแล้ว
    return response()->json([
        'status' => 'success',
        'message' => 'Hello world.'
    ], 200);
});
