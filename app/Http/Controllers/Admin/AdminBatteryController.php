<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Battery;
use Illuminate\Http\Request;

class AdminBatteryController extends Controller
{
    /**
     * [แก้ไข] ฟังก์ชันสำหรับแสดงหน้า Dashboard ของ Admin
     */
    public function dashboard()
    {
        // 1. ดึงข้อมูลแบตเตอรี่ทั้งหมดจากฐานข้อมูล
        $batteries = Battery::all();

        // 2. ส่งตัวแปร $batteries ไปพร้อมกับ View
        return view('admin.dashboard', [
            'batteries' => $batteries
        ]);
    }

    /**
     * ฟังก์ชันแสดงรายการแบตเตอรี่ (เหมือนเดิม)
     */
    public function index()
    {
        $batteries = Battery::all();
        return view('admin.batteries.index', [
            'batteries' => $batteries
        ]);
    }

    // ฟังก์ชันแสดงฟอร์มแก้ไข
    public function edit($id)
    {
        $battery = Battery::findOrFail($id);
        return view('admin.batteries.edit', compact('battery'));
    }

    // ฟังก์ชันอัปเดตข้อมูลแบตเตอรี่
    public function update(Request $request, $id)
    {
        $battery = Battery::findOrFail($id);

        $request->validate([
            'warranty_code' => 'required|string|max:255',
            'brand' => 'required|string|max:255',
            'model' => 'required|string|max:255',
            'voltage' => 'required|numeric',
            'capacity' => 'required|numeric',
            'installation_date' => 'nullable|date',
        ]);

        $battery->update($request->all());

        return redirect()->route('admin.batteries.index')->with('success', 'ข้อมูลแบตเตอรี่ได้รับการอัปเดตแล้ว');
    }

    // ฟังก์ชัน cancel หรือ ยกเลิกการแก้ไข
    public function cancelEdit()
    {
        return redirect()->route('admin.batteries.index');
    }
}
