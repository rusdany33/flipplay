<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\MediaController;
use App\Http\Controllers\Studio\ContentController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| AUTH
|--------------------------------------------------------------------------
*/
// Public route
Route::post('/auth/register', [AuthController::class, 'register'])->middleware('throttle:register');
Route::post('/auth/login', [AuthController::class, 'login'])->middleware('throttle:login');

// Protected route (wajib Bearer token JWT)
Route::middleware('auth:api')->group(function () {
    Route::get('/me', [AuthController::class, 'me']);
    Route::get('/auth/me', [AuthController::class, 'me']);
    Route::post('/auth/logout', [AuthController::class, 'logout']);
    Route::post('/auth/refresh', [AuthController::class, 'refresh']);
});

/*
|--------------------------------------------------------------------------
| FLIPPLAY v1
|--------------------------------------------------------------------------
*/
Route::prefix('v1')->group(function () {
    // ---------- Public route: katalog bisa dilihat siapa saja ----------
    Route::get('/medias', [MediaController::class, 'index']);
    Route::get('/medias/{media}', [MediaController::class, 'show']);

    // ---------- Protected route: semua pengguna yang sudah login ----------
    Route::middleware('auth:api')->group(function () {
        Route::get('/my-collection', [MediaController::class, 'myCollection']);
        Route::post('/medias/{media}/collection', [MediaController::class, 'addToCollection']);
        Route::delete('/medias/{media}/collection', [MediaController::class, 'removeFromCollection']);

        // ---------- Protected + role: Creator Studio (khusus role creator) ----------
        Route::middleware('role:creator')->prefix('studio')->group(function () {
            Route::apiResource('contents', ContentController::class)
                ->parameters(['contents' => 'media']);
        });
    });
});
