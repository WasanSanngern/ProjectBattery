<?php

namespace App\Http\Controllers;

use App\Models\Device;
use App\Models\MaintenanceHistory;
use Illuminate\Http\Request;

class MaintenanceHistoryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $maintenanceHistories = MaintenanceHistory::with('device')->latest()->paginate(10);
        return view('admin.maintenance-histories.index', compact('maintenanceHistories'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $devices = Device::all();
        return view('admin.maintenance-histories.create', compact('devices'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'device_id' => 'required|exists:devices,id',
            'maintenance_date' => 'required|date',
            'description' => 'required|string',
            'status' => 'required|string',
        ]);

        MaintenanceHistory::create($request->all());

        return redirect()->route('admin.maintenance-histories.index')
                        ->with('success', 'Maintenance history created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(MaintenanceHistory $maintenanceHistory)
    {
        return view('admin.maintenance-histories.show', compact('maintenanceHistory'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(MaintenanceHistory $maintenanceHistory)
    {
        $devices = Device::all();
        return view('admin.maintenance-histories.edit', compact('maintenanceHistory', 'devices'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, MaintenanceHistory $maintenanceHistory)
    {
        $request->validate([
            'device_id' => 'required|exists:devices,id',
            'maintenance_date' => 'required|date',
            'description' => 'required|string',
            'status' => 'required|string',
        ]);

        $maintenanceHistory->update($request->all());

        return redirect()->route('admin.maintenance-histories.index')
                        ->with('success', 'Maintenance history updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(MaintenanceHistory $maintenanceHistory)
    {
        $maintenanceHistory->delete();

        return redirect()->route('admin.maintenance-histories.index')
                        ->with('success', 'Maintenance history deleted successfully.');
    }
}
