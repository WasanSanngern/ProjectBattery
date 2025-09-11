<?php

namespace App\Http\Controllers\User; // <-- สังเกต Namespace เป็นของ User

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Device; // <-- 1. Import Model Device
use Illuminate\Support\Facades\Auth; // <-- 2. Import Auth Facade

class UserDeviceController extends Controller
{
    /**
     * Display a listing of the user's devices.
     *
     * @return \Illuminate\View\View
     */
    public function index()
    {
        // 1. ดึงข้อมูลอุปกรณ์โดยเทียบจากคอลัมน์ 'uid' 
        //    กับค่า 'UID' ของผู้ใช้ที่ล็อกอินอยู่
        $devices = Device::where('uid', Auth::user()->UID)->latest()->get();

        // 2. ส่งตัวแปร $devices ไปยัง View
        return view('user.devices.index', ['devices' => $devices]);
    }

    // หากมี method อื่นๆ ในไฟล์นี้ ก็ปล่อยไว้เหมือนเดิม
}
