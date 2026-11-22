<?php

use App\Http\Controllers\MediaController;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->group(function () {
    // Daftar media
    Route::get('/medias', [MediaController::class, 'index']);

    // Detail media (dengan_related pengguna)
    Route::get('/medias/{media}', [MediaController::class, 'show']);

    // CRUD media
    Route::post('/medias', [MediaController::class, 'store']);
    Route::put('/medias/{media}', [MediaController::class, 'update']);
    Route::delete('/medias/{media}', [MediaController::class, 'destroy']);

    // Custom actions untuk manajemen koleksi
    Route::post('/medias/{media}/add-to-collection/{pengguna}', [MediaController::class, 'addToCollection']);
    Route::delete('/medias/{media}/remove-from-collection/{pengguna}', [MediaController::class, 'removeFromCollection']);
});
