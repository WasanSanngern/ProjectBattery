<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Device;
use Illuminate\Support\Facades\Auth;

class UserDeviceController extends Controller
{
    /**
     * Display a listing of the user's devices.
     *
     * @return \Illuminate\View\View
     */
    public function index()
    {
        // ดึงข้อมูล devices เฉพาะของ user ที่ login อยู่ผ่าน relationship
        $devices = Auth::user()->devices()->latest()->get();

        return view('user.devices.index', ['devices' => $devices]);
    }
}
