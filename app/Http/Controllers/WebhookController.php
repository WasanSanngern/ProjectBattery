<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Events\DeviceStatusReceived;

class WebhookController extends Controller
{
    public function handle(Request $request)
    {
        $validated = $request->validate([
            'uid' => 'required|string',
            'status' => 'required|string',
            'expireAt' => 'required|date',
        ]);

        // ส่งข้อมูลไปยัง Event เพื่อแจ้งเตือนแบบ Real-time
        event(new DeviceStatusReceived($validated));

        return response()->json(['message' => 'Received'], 200);
    }
}
