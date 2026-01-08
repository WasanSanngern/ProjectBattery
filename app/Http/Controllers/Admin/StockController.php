<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Battery;

class StockController extends Controller
{
    public function index()
    {
        // Group batteries by model and count them
        $batteryModels = Battery::select('battery_model')
            ->selectRaw('count(*) as total')
            ->selectRaw('SUM(CASE WHEN status = \'in_stock\' THEN 1 ELSE 0 END) as in_stock_count')
            ->groupBy('battery_model')
            ->get();

        // Calculate totals
        $totalBatteries = Battery::count();
        $totalModels = $batteryModels->count();
        $lowStockThreshold = 10;
        $lowStockModels = $batteryModels->filter(function ($model) use ($lowStockThreshold) {
            return $model->in_stock_count < $lowStockThreshold && $model->in_stock_count > 0;
        })->count();
        $outOfStockModels = $batteryModels->filter(function ($model) {
            return $model->in_stock_count == 0;
        })->count();

        return view('admin.stock.index', compact(
            'batteryModels',
            'totalBatteries',
            'totalModels',
            'lowStockModels',
            'outOfStockModels'
        ));
    }


    public function create()
    {
        return view('admin.stock.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'battery_model' => 'required|string',
            'batteries' => 'required|array',
            'batteries.*.serial_number' => 'required|string|unique:batteries,serial_number',
            'batteries.*.rfid' => 'nullable|string|unique:batteries,rfid',
        ]);

        foreach ($request->batteries as $batteryData) {
            Battery::create([
                'battery_model' => $request->battery_model,
                'serial_number' => $batteryData['serial_number'],
                'rfid' => $batteryData['rfid'],
                'status' => 'in_stock',
            ]);
        }

        return redirect()->route('admin.stock.index')->with('success', 'แบตเตอรี่ใหม่ถูกเพิ่มเข้าสต็อกเรียบร้อยแล้ว');
    }

    public function show($battery_model)
    {
        $batteries = Battery::where('battery_model', $battery_model)->get();
        return view('admin.stock.show', compact('batteries', 'battery_model'));
    }
}
