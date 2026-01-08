<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\RfidLog;
use Illuminate\Support\Facades\Log;

class WebhookRevController extends Controller
{
    public function handleWebhook(Request $request)
    {
        try {
            $validatedData = $request->validate([
                'uuid' => 'required|string',
                'status' => 'required|string',
            ]);

            $rfidLog = RfidLog::create([
                'uid' => $validatedData['uuid'],
                'status' => $validatedData['status'],
            ]);

            return response()->json([
                'message' => 'Webhook received successfully',
                'data' => $rfidLog
            ], 200);

        } catch (\Exception $e) {
            Log::error('Webhook processing error: ' . $e->getMessage());
            return response()->json(['message' => 'Error processing webhook'], 500);
        }
    }
}
