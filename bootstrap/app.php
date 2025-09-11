<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use App\Http\Middleware\CheckAdminRole;
use App\Http\Middleware\CheckUserRole;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__ . '/../routes/web.php',
        commands: __DIR__ . '/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {
        // การลงทะเบียน Middleware Aliases (ส่วนนี้ของคุณถูกต้องแล้ว)
        $middleware->alias([
            'admin' => CheckAdminRole::class,
            'user'  => CheckUserRole::class,
        ]);

        // =================================================================
        // == เพิ่มบรรทัดนี้เพื่อป้องกันการ Cache ของเบราว์เซอร์ ==
        // =================================================================
        $middleware->append(\App\Http\Middleware\PreventBrowserCaching::class);
    })
    ->withExceptions(function (Exceptions $exceptions) {
        //
    })->create();
