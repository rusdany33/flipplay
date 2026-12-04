<?php

/*
|--------------------------------------------------------------------------
| CORS FlipPlay API
|--------------------------------------------------------------------------
| Dibutuhkan bila frontend (mis. React/Vue di http://localhost:5173) berada
| di origin berbeda dengan API Laravel (http://127.0.0.1:8000).
| Daftar origin diatur lewat CORS_ALLOWED_ORIGINS di .env (pisahkan koma).
| Autentikasi memakai Bearer token (bukan cookie), jadi supports_credentials
| cukup false.
*/

return [

    'paths' => ['api/*'],

    'allowed_methods' => ['GET', 'POST', 'PUT', 'PATCH', 'DELETE', 'OPTIONS'],

    'allowed_origins' => array_filter(array_map('trim', explode(',', env(
        'CORS_ALLOWED_ORIGINS',
        'http://localhost:5173,http://127.0.0.1:5173,http://localhost:3000'
    )))),

    'allowed_origins_patterns' => [],

    'allowed_headers' => ['Content-Type', 'Authorization', 'Accept', 'X-Requested-With'],

    'exposed_headers' => ['Authorization'],

    'max_age' => 3600,

    'supports_credentials' => false,

];
