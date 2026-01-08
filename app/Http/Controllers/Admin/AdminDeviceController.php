<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Resources\DeviceResource;
use App\Models\Device;
use App\Models\User; // Import the User model
use Illuminate\Http\Request;

class AdminDeviceController extends Controller
{
    public function index()
    {
        $devices = DeviceResource::collection(Device::orderByDesc('id')->paginate(20));
        $users = User::all(); // Fetch all users
        return view('admin.devices.index', compact('devices', 'users')); // Pass users to the view
    }

    // Gets the latest devices since a given ID
    public function getLatest(Request $request)
    {
        $latestId = $request->query('since', 0);
        $devices = Device::where('id', '>', $latestId)->orderByDesc('id')->get();

        return response()->json(['devices' => DeviceResource::collection($devices)]);
    }

    // Counts the latest devices since a given ID
    public function countLatest(Request $request)
    {
        $latestId = $request->query('since', 0);
        $count = Device::where('id', '>', $latestId)->count();
        return response()->json(['count' => $count]);
    }

    public function destroy(Device $device)
    {
        $device->delete();

        return back()->with('success', 'ลบข้อมูลสำเร็จ');
    }
}
