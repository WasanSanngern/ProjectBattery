<?php

namespace App\Http\Responses;

use Illuminate\Support\Facades\Auth;
use Laravel\Fortify\Contracts\LoginResponse as LoginResponseContract;

class LoginResponse implements LoginResponseContract
{
    /**
     * Create an HTTP response that represents the object.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Symfony\Component\HttpFoundation\Response
     */
    public function toResponse($request)
    {
        // ดึงข้อมูล user ที่เพิ่ง login สำเร็จ
        $user = Auth::user();

        // --- นี่คือหัวใจหลักของการแยกระบบ ---
        // ตรวจสอบคอลัมน์ 'usertype' ของ user
        if ($user->usertype === 'admin') {
            // ถ้าเป็น admin, ให้ redirect ไปยัง route ที่ชื่อ 'admin.dashboard'
            return redirect()->route('admin.dashboard');
        }

        // ถ้าไม่ใช่ admin (เป็น user ทั่วไป), ให้ redirect ไปยัง route ที่ชื่อ 'dashboard'
        return redirect()->route('dashboard');
    }
}
