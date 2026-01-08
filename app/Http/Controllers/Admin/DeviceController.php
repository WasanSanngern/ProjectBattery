<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Device;
use App\Models\User;
use Illuminate\Http\Request;
use App\Http\Resources\DeviceResource;
use Carbon\Carbon;

class DeviceController extends Controller
{
    public function index(Request $request)
    {
        $users = User::all();
        $devices = Device::latest()->paginate(10);

        if ($request->wantsJson()) {
            return DeviceResource::collection($devices);
        }

        return view('admin.devices.index', [
            'devices' => $devices, // Reverted to passing the paginator instance
            'users' => $users
        ]);
    }

    public function edit(Device $device)
    {
        $users = User::all();
        return view('admin.devices.edit', compact('device', 'users'));
    }

    public function update(Request $request, Device $device)
    {
        $validated = $request->validate([
            'user_id' => 'nullable|exists:users,id',
            'battery_brand' => 'nullable|string|max:255',
            'capacity' => 'nullable|string|max:255',
            'voltage' => 'nullable|string|max:255',
            'car_license_plate' => 'nullable|string|max:255',
            'warranty_expires_at' => 'nullable|date',
        ]);

        $device->update($validated);

        return new DeviceResource($device);
    }

    public function destroy(Device $device)
    {
        $device->delete();
        return redirect()->route('admin.devices.index')->with('success', 'ลบข้อมูลสำเร็จ');
    }

    public function getLatest(Request $request)
    {
        $query = Device::query();

        if ($request->has('since')) {
            $query->where('id', '>', $request->input('since'));
        }

        $latestDevices = $query->latest()->get();

        return DeviceResource::collection($latestDevices);
    }

    public function findByUid($uid)
    {
        $device = Device::firstOrCreate(['uid' => $uid]);
        return new DeviceResource($device);
    }

    public function countLatest(Request $request)
    {
        $count = Device::where('created_at', '>', now()->subMinutes(1))->count();
        return response()->json(['count' => $count]);
    }

    public function handleWebhook(Request $request)
    {
        $validated = $request->validate([
            'uid' => 'required|string|unique:devices,uid',
        ]);

        $device = Device::create($validated);

        return response()->json([
            'message' => 'Device registered successfully from webhook!',
            'data' => new DeviceResource($device)
        ], 201);
    }

    public function updateWarranty(Request $request)
    {
        $validated = $request->validate([
            'uid' => 'required|string|exists:devices,uid',
        ]);

        $device = Device::where('uid', $validated['uid'])->first();
        $device->warranty_expires_at = Carbon::now()->addYear();
        $device->save();

        return response()->json([
            'message' => 'Warranty updated successfully!',
            'data' => new DeviceResource($device)
        ], 200);
    }

    public function handleRfidScan(Request $request)
    {
        $validated = $request->validate([
            'uid' => 'required|string|max:255',
        ]);

        $device = Device::firstOrCreate(['uid' => $validated['uid']]);

        if ($device->wasRecentlyCreated) {
            return response()->json([
                'message' => 'New device registered from RFID scan!',
                'data' => new DeviceResource($device)
            ], 201);
        }

        return response()->json([
            'message' => 'Existing device scanned.',
            'data' => new DeviceResource($device)
        ], 200);
    }
}
