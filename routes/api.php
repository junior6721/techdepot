<?php
use Illuminate\Support\Facades\Route;
// FedaPay webhook route
Route::post('/webhook/fedapay', [\App\Http\Controllers\FedaPayWebhookController::class, 'handleWebhook']);
