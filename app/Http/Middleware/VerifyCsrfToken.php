<?php

namespace App\Http\Middleware;

use Illuminate\Foundation\Http\Middleware\VerifyCsrfToken as Middleware;

class VerifyCsrfToken extends Middleware
{
    /**
     * The URIs that should be excluded from CSRF verification.
     *
     * @var array<int, string>
     */
    protected $except = [
        // เพิ่มบรรทัดนี้เข้าไป
        'api/webhook/*' // ใช้ wildcard (*) เพื่อยกเว้นทุก URL ที่ขึ้นต้นด้วย /api/webhook/
    ];
}