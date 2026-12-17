<?php

/*
|--------------------------------------------------------------------------
| CORS FlipPlay API
|--------------------------------------------------------------------------
| Dibutuhkan karena frontend (folder frontend/, http://127.0.0.1:5500) berada
| di origin berbeda dengan API Laravel (http://127.0.0.1:8000).
| Daftar origin diatur lewat CORS_ALLOWED_ORIGINS di .env (pisahkan koma).
| Di production, isi dengan alamat frontend yang sudah di-deploy.
| Autentikasi memakai Bearer token (bukan cookie), jadi supports_credentials
| cukup false.
*/

return [

    'paths' => ['api/*'],

    'allowed_methods' => ['GET', 'POST', 'PUT', 'PATCH', 'DELETE', 'OPTIONS'],

    'allowed_origins' => array_filter(array_map(fn ($origin) => rtrim(trim($origin), '/'), explode(',', env(
        'CORS_ALLOWED_ORIGINS',
        'http://127.0.0.1:5500,http://localhost:5500,http://localhost:5173,http://127.0.0.1:5173'
    )))),

    'allowed_origins_patterns' => [],

    'allowed_headers' => ['Content-Type', 'Authorization', 'Accept', 'X-Requested-With'],

    'exposed_headers' => ['Authorization'],

    'max_age' => 3600,

    'supports_credentials' => false,

];
