<?php

namespace App\Listeners;

// ตรวจสอบว่ามีการ use Login event ถูกต้อง
use Illuminate\Auth\Events\Login;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;

class LogSuccessfulLogin
{
    /**
     * Create the event listener.
     */
    public function __construct()
    {
        //
    }

    /**
     * Handle the event.
     */
    public function handle(Login $event): void
    {
        // ======================================================
        // == เพิ่มโค้ดบรรทัดนี้เพื่อสร้างข้อความแจ้งเตือน ==
        // ======================================================
        session()->flash('success', 'เข้าสู่ระบบสำเร็จ!');
    }
}