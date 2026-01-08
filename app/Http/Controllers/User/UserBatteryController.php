<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Device;

class UserBatteryController extends Controller
{
    /**
     * แสดงหน้า Dashboard สำหรับ User พร้อมข้อมูลสรุปของอุปกรณ์
     */
    public function index()
    {
        // 1. ดึงข้อมูลผู้ใช้ที่กำลังล็อกอิน
        $user = Auth::user();

        // 2. ดึงข้อมูลอุปกรณ์ทั้งหมดที่เป็นของผู้ใช้นี้
        $devices = Device::where('user_id', $user->id)->get();

        // 3. คำนวณค่าสถิติต่างๆ
        // สมมติว่า "แบตเตอรี่ต่ำ" คือระดับแบตเตอรี่ที่น้อยกว่าหรือเท่ากับ 40%
        $totalDevices = $devices->count();
        $lowBatteryDevices = $devices->where('battery_level', '<', 40)->count();
        $normalBatteryDevices = $totalDevices - $lowBatteryDevices;

        // 4. ส่งข้อมูลไปยัง View
        // เราจะส่งตัวแปร 3 ตัวนี้ไปให้ dashboard view เพื่อนำไปแสดงผล
        return view('dashboard', compact(
            'totalDevices',
            'lowBatteryDevices',
            'normalBatteryDevices'
        ));
    }
}
