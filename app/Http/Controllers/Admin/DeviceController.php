<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Device;
use Illuminate\Http\Request;

class DeviceController extends Controller
{
    public function index()
    {
        $devices = Device::orderByDesc('id')->paginate(20);
        return view('admin.devices.index', compact('devices'));
    }

    public function create()
    {
        return view('admin.devices.create');
    }

    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'uid' => 'required|string|max:64|unique:devices,uid',
            'brand' => 'required|string|max:255',
            'model' => 'required|string|max:255',
            'capacity' => 'nullable|string|max:255',
        ]);

        $device = new Device();
        $device->uid = strtoupper($validatedData['uid']);
        $device->brand = $validatedData['brand'];
        $device->model = $validatedData['model'];
        $device->capacity = $validatedData['capacity'];
        $device->createAt = now();
        // เราได้ลบคอลัมน์ updateAt ออกไปแล้วในขั้นตอนก่อนหน้า จึงไม่จำเป็นต้องมีบรรทัดนี้
        // $device->updateAt = now(); 
        $device->save();

        return redirect()->route('admin.devices.index')->with('success', 'สร้างอุปกรณ์ใหม่สำเร็จ!');
    }

    public function show(Device $device)
    {
        return view('admin.devices.show', compact('device'));
    }

    public function edit(Device $device)
    {
        return view('admin.devices.edit', compact('device'));
    }

    public function update(Request $request, Device $device)
    {
        $validatedData = $request->validate([
            'brand' => 'required|string|max:255',
            'model' => 'required|string|max:255',
            'capacity' => 'nullable|string|max:255',
        ]);
    
        // ใช้แค่บรรทัดนี้บรรทัดเดียวก็เพียงพอ
        $device->update($validatedData);
    
        return response()->json(['message' => 'อัปเดตข้อมูลสำเร็จ!']);
    }

    public function destroy(Device $device)
    {
        $device->delete();

        // ================== จุดแก้ไขที่ 2 ==================
        // เปลี่ยนจาก response()->json() เป็น back() เพราะปุ่มลบเป็นการส่งฟอร์มแบบปกติ
        return back()->with('success', 'ลบข้อมูลสำเร็จ');
        // =================================================
    }
}