<?php

namespace App\Http\Controllers;

use App\Models\Battery;
use Illuminate\Http\Request;

class BatteryController extends Controller
{
    public function index()
    {
        // ดึงข้อมูลทั้งหมดจากตาราง batteries
        $batteries = Battery::all();

        // ส่งข้อมูลไปยัง view
        return view('admin.batteries.index', compact('batteries'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'warranty_code' => 'required',
            'brand' => 'required',
            'model' => 'required',
            'voltage' => 'required|numeric',
            'capacity' => 'required|numeric',
            'installation_date' => 'nullable|date',
        ]);

        Battery::create($request->all());

        return redirect()->route('admin.batteries.index');
    }

    public function edit($id)
    {
        $battery = Battery::findOrFail($id);
        return view('admin.batteries.edit', compact('battery'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'warranty_code' => 'required',
            'brand' => 'required',
            'model' => 'required',
            'voltage' => 'required|numeric',
            'capacity' => 'required|numeric',
            'installation_date' => 'nullable|date',
        ]);

        $battery = Battery::findOrFail($id);
        $battery->update($request->all());

        return redirect()->route('admin.batteries.index');
    }

    public function destroy($id)
    {
        $battery = Battery::findOrFail($id);
        $battery->delete();

        return redirect()->route('admin.batteries.index');
    }
}
