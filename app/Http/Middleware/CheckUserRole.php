<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class CheckUserRole
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // ตรวจสอบว่า Login อยู่หรือไม่
        if (Auth::check()) {

            // 1. ถ้าเป็น 'user' ให้ผ่านไปได้เลย
            if (Auth::user()->usertype == 'user') {
                return $next($request);
            }

            // 2. [แก้ไข] ถ้าเป็น 'admin' ที่เผลอเข้ามาหน้านี้
            //    ให้ redirect ไปยังหน้า admin dashboard ที่ถูกต้อง
            if (Auth::user()->usertype == 'admin') {
                return redirect()->route('admin.dashboard');
            }
        }

        // 3. ถ้าไม่ใช่ทั้ง user และ admin หรือยังไม่ได้ login ให้ปฏิเสธการเข้าถึง
        abort(403, 'UNAUTHORIZED ACTION.');
    }
}
