<?php

return [

    /*
    |--------------------------------------------------------------------------
    | FedaPay Merchant Configuration
    |--------------------------------------------------------------------------
    |
    | Here you can configure your FedaPay merchant account settings. Make sure
    | to replace the placeholder values with your actual FedaPay credentials.
    |
    */

    'public_key' => env('FEDAPAY_PUBLIC_KEY', ''),
    'secret_key' => env('FEDAPAY_SECRET_KEY', ''),
    'environment' => env('FEDAPAY_ENVIRONMENT', 'sandbox'), // 'sandbox' or 'production'
    'currency' => env('FEDAPAY_CURRENCY', 'XOF'),
    'timeout' => env('FEDAPAY_TIMEOUT', 30),
    'redirect_url' => env('FEDAPAY_REDIRECT_URL', 'http://localhost:8000/subscription/callback'),
    'webhook_url' => env('FEDAPAY_WEBHOOK_URL', 'http://localhost:8000/fedawebhook'),
    'merchant_name' => env('FEDAPAY_MERCHANT_NAME', 'TechDepot'),
    'merchant_logo' => env('FEDAPAY_MERCHANT_LOGOT', ''),
    'merchant_description' => env('FEDAPAY_MERCHANT_DESCRIPTION', "Gestion des reparations d'appareils"),

];