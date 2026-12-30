<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\ScanController;
use Illuminate\Support\Facades\Route;

Route::post('/pair', [AuthController::class, 'pair'])->middleware('throttle:10,1');

// REST API untuk aplikasi scanner WOScan.
Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:10,1');

Route::middleware('auth:sanctum')->group(function () {
    Route::get('/me', [AuthController::class, 'me']);
    Route::post('/logout', [AuthController::class, 'logout']);

    Route::get('/invitations', [ScanController::class, 'invitations']);
    Route::get('/invitations/{invitation}/guests', [ScanController::class, 'guests']);
    Route::post('/invitations/{invitation}/scan', [ScanController::class, 'scan'])->middleware('throttle:120,1');
});
