<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\DestinationApiController;
use Illuminate\Support\Facades\Route;

// Endpoint login dapat diakses tanpa token.
Route::post('/login', [AuthController::class, 'login']);

// Semua endpoint di dalam grup ini membutuhkan JWT yang valid.
Route::middleware('jwt')->group(function (): void {
    Route::get('/me', [AuthController::class, 'me']);
    Route::apiResource('destinations', DestinationApiController::class);
});
