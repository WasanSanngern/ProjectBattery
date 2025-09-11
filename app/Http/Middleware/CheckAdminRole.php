<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class CheckAdminRole
{
    public function handle(Request $request, Closure $next): Response
    {
        // ตรวจสอบว่า user ที่ login อยู่ มี usertype เป็น 'admin' หรือไม่
        if (Auth::check() && Auth::user()->usertype == 'admin') {
            // ถ้าใช่, ให้ผ่านด่านไปได้เลย
            return $next($request);
        }

        // ถ้าไม่ใช่ 'admin' ให้ปฏิเสธการเข้าถึง
        abort(403, 'UNAUTHORIZED ACTION. YOU ARE NOT AN ADMIN.');
    }
}
