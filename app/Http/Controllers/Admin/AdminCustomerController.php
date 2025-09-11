<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Customer; // [แก้ไข] Import โมเดล Customer ที่ถูกต้องเข้ามา

class AdminCustomerController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\View\View
     */
    public function index()
    {
        // [แก้ไข] ดึงข้อมูลทั้งหมดจากตาราง customers
        $customers = Customer::all();

        // ส่งตัวแปร $customers ไปพร้อมกับ View
        return view('admin.customers.index', [
            'customers' => $customers
        ]);
    }

    // ในอนาคตคุณสามารถเพิ่มฟังก์ชัน create, store, edit, update, destroy ที่นี่ได้
}
