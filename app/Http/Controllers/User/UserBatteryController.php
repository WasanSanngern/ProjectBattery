<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class UserBatteryController extends Controller
{
    /**
     * แสดงหน้า Dashboard สำหรับ User
     */
    public function index()
    {
        // ⬇️ แก้ไขบรรทัดนี้ ⬇️
        // ให้ชี้ไปที่ไฟล์ View ของ Dashboard (resources/views/dashboard.blade.php)
        return view('user.dashboard');
    }
}