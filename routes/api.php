<?php

declare(strict_types=1);

<<<<<<< HEAD
=======
use App\Http\Controllers\Api\V1\AuthController;
>>>>>>> main
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Root aggregator — versioned routes live in routes/api/v1.php
| (see docs/ARCHITECTURE.md §8 Lapisan API).
|
*/

Route::prefix('v1')
    ->name('api.v1.')
    ->group(base_path('routes/api/v1.php'));

// Backward compatibility for existing mobile clients.
<<<<<<< HEAD
Route::post('/login', [\App\Http\Controllers\Api\V1\AuthController::class, 'login']);
Route::post('/refresh-token', [\App\Http\Controllers\Api\V1\AuthController::class, 'refresh'])
=======
Route::post('/login', [AuthController::class, 'login']);
Route::post('/refresh-token', [AuthController::class, 'refresh'])
>>>>>>> main
    ->middleware('auth:sanctum');
