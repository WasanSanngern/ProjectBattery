<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\WebhookController;

Route::post('/device-webhook', [WebhookController::class, 'receive']);
