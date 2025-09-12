<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log; // Import Log Facade

class WebhookController extends Controller
{
    /**
     * จัดการ Webhook ที่เข้ามาจากระบบชำระเงิน
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function handlePaymentWebhook(Request $request)
    {
        // 1. รับข้อมูลทั้งหมดที่ส่งมา (Payload)
        $payload = $request->all();

        // 2. บันทึกข้อมูลที่ได้รับลง Log เพื่อตรวจสอบและดีบัก
        // Log จะถูกเก็บไว้ที่ storage/logs/laravel.log
        Log::info('Payment Webhook Received:', $payload);

        // 3. (สำคัญ) เขียน Logic ของคุณตรงนี้
        // ตัวอย่าง: ค้นหา Order จาก $payload['order_id'] แล้วอัปเดตสถานะ
        // $order = Order::find($payload['order_id']);
        // if ($order && $payload['status'] === 'completed') {
        //     $order->status = 'paid';
        //     $order->save();
        //     // อาจจะส่งอีเมลหาลูกค้าต่อ...
        // }

        // 4. (สำคัญมาก) ส่ง Response กลับไปด้วย HTTP Status 200 OK
        // เพื่อบอกระบบที่ส่ง Webhook มาว่า "เราได้รับข้อมูลเรียบร้อยแล้ว"
        // หากไม่ส่งกลับไป ระบบนั้นอาจจะพยายามส่งข้อมูลมาให้เราซ้ำๆ
        return response()->json(['status' => 'success'], 200);
    }
}