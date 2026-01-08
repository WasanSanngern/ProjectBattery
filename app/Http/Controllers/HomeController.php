<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Battery;

class HomeController extends Controller
{
    public function index()
    {
        // ดึงข้อมูลเดิม
        $topics = ['Data', 'Design', 'Marketing', 'Development', 'Business'];

        // 2. เพิ่มโค้ดดึงข้อมูลแบตเตอรี่ทั้งหมด
        // $battery = Battery::all();

        // 3. ส่งตัวแปร $batteries เพิ่มเข้าไปใน View
        return view('home', [
            'topics' => $topics,
            // 'battery' => $battery
        ]);
    }
}
