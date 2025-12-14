<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Cross-Origin Resource Sharing (CORS) Configuration
    |--------------------------------------------------------------------------
    |
    | Here you may configure your settings for cross-origin resource sharing
    | or "CORS". This determines what cross-origin operations may execute
    | in web browsers. You are free to adjust these settings as needed.
    |
    | To learn more: https://developer.mozilla.org/en-US/docs/Web/HTTP/CORS
    |
    */

    'paths' => ['api/*', 'sanctum/csrf-cookie'],

    // ✅ শুধুমাত্র নির্দিষ্ট উৎস থেকে অনুরোধ গ্রহণ করুন
    'allowed_methods' => ['GET', 'POST', 'PUT', 'DELETE', 'OPTIONS'],

    'allowed_origins' => [
        'http://localhost:8000',
        'http://localhost:3000',
        'https://yourdomain.com',
        // স্থানীয় ডেভেলপমেন্ট শেষে উপরের ডোমেইন কনফিগার করুন
    ],

    'allowed_origins_patterns' => [],

    // নিরাপদ হেডার শুধুমাত্র যা প্রয়োজন
    'allowed_headers' => ['Content-Type', 'Authorization', 'X-Requested-With'],

    'exposed_headers' => [],

    'max_age' => 0,

    'supports_credentials' => true,  // ✅ Cookie সাপোর্ট করতে

];
