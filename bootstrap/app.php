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
        // เพิ่ม TrustProxies middleware ให้ทำงานเป็นตัวแรก
        $middleware->prepend(\App\Http\Middleware\TrustProxies::class);

        // การลงทะเบียน Middleware Aliases
        $middleware->alias([
            'admin' => CheckAdminRole::class,
            'user'  => CheckUserRole::class,
        ]);

        // ป้องกันการ Cache ของเบราว์เซอร์
        $middleware->append(\App\Http\Middleware\PreventBrowserCaching::class);
    })
    ->withExceptions(function (Exceptions $exceptions) {
        //
    })->create();
