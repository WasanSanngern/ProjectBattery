<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Device;
use App\Models\Customer;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $totalDevices = Device::count();
        $totalCustomers = Customer::count();
        $recentCustomers = Customer::latest()->take(5)->get();
        
        return view('admin.dashboard', compact('totalDevices', 'totalCustomers', 'recentCustomers'));
    }
}
