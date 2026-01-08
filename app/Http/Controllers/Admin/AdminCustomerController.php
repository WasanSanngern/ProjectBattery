<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Customer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;

class AdminCustomerController extends Controller
{
    public function index()
    {
        $customers = Customer::all();
        return view('admin.customers.index', ['customers' => $customers]);
    }

    public function store(Request $request)
    {
        $rules = [
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:customers,email',
            'phone' => 'nullable|string|max:20',
            'address' => 'nullable|string',
        ];

        if ($request->ajax()) {
            $validator = Validator::make($request->all(), $rules);
            if ($validator->fails()) {
                return response()->json(['success' => false, 'message' => 'ข้อมูลไม่ถูกต้อง', 'errors' => $validator->errors()], 422);
            }
            try {
                $customer = Customer::create($validator->validated());
                return response()->json(['success' => true, 'message' => 'ลูกค้าถูกสร้างขึ้นเรียบร้อยแล้ว', 'customer' => $customer], 201);
            } catch (\Exception $e) {
                Log::error('Customer creation failed: ' . $e->getMessage());
                return response()->json(['success' => false, 'message' => 'เกิดข้อผิดพลาดในการบันทึกข้อมูล'], 500);
            }
        }

        $validatedData = $request->validate($rules);
        Customer::create($validatedData);
        return redirect()->route('admin.customers.index')->with('success', 'ลูกค้าถูกสร้างขึ้นเรียบร้อยแล้ว');
    }

    public function show(Customer $customer)
    {
        // Return customer data as JSON for the edit modal
        return response()->json($customer);
    }

    public function update(Request $request, Customer $customer)
    {
        $rules = [
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:customers,email,' . $customer->id,
            'phone' => 'nullable|string|max:20',
            'address' => 'nullable|string',
        ];

        if ($request->ajax()) {
            $validator = Validator::make($request->all(), $rules);
            if ($validator->fails()) {
                return response()->json(['success' => false, 'message' => 'ข้อมูลไม่ถูกต้อง', 'errors' => $validator->errors()], 422);
            }
            try {
                $customer->update($validator->validated());
                return response()->json(['success' => true, 'message' => 'ข้อมูลลูกค้าได้รับการอัปเดตเรียบร้อยแล้ว', 'customer' => $customer]);
            } catch (\Exception $e) {
                Log::error('Customer update failed: ' . $e->getMessage());
                return response()->json(['success' => false, 'message' => 'เกิดข้อผิดพลาดในการอัปเดตข้อมูล'], 500);
            }
        }

        $validatedData = $request->validate($rules);
        $customer->update($validatedData);
        return redirect()->route('admin.customers.index')->with('success', 'ข้อมูลลูกค้าได้รับการอัปเดตเรียบร้อยแล้ว');
    }

    public function destroy(Customer $customer)
    {
        try {
            $customer->delete();
            return response()->json(['success' => true, 'message' => 'ลูกค้าถูกลบเรียบร้อยแล้ว']);
        } catch (\Exception $e) {
            Log::error('Customer deletion failed: ' . $e->getMessage());
            return response()->json(['success' => false, 'message' => 'เกิดข้อผิดพลาดในการลบข้อมูล'], 500);
        }
    }
}
