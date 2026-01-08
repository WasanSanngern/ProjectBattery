<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Laravel\Fortify\Contracts\LoginResponse as LoginResponseContract;
use App\Http\Responses\LoginResponse;
use Illuminate\Support\Facades\URL;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        // ลงทะเบียน LoginResponse ของเรา
        $this->app->singleton(
            LoginResponseContract::class,
            LoginResponse::class
        );
    }

    public function boot(): void
    {
        if ($this->app->environment('production')) {
            // บังคับให้ทุก URL ที่สร้างขึ้น ใช้ scheme เป็น https
            URL::forceScheme('https');
            
            // บังคับให้ทุก URL ที่สร้างขึ้น ใช้ root URL จากไฟล์ .env
            URL::forceRootUrl(config('app.url'));
        }
    }
}
