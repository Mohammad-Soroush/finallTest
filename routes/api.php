<?php

use App\Http\Controllers\Api\AirlineController;
use App\Http\Controllers\Api\AuthController;
use Illuminate\Support\Facades\Route;

// ۱. این مسیر عمومی هست (نیاز به توکن ندارد تا بتونی لاگین کنی)
Route::post('/login', [AuthController::class, 'login']);

// ۲. این مسیرها محافظت شده هستند (حتماً باید توکن داشته باشی)
Route::middleware('auth:sanctum')->group(function () {

    // مسیرهای مربوط به ناوگان (Fleets)
    Route::post('/fleets', [AirlineController::class, 'storeFleet']);
    Route::delete('/fleets/{fleet}', [AirlineController::class, 'destroyFleet']);

    // مسیرهای مربوط به مسیر پروازی (Routes)
    Route::post('/routes', [AirlineController::class, 'storeRoute']);

    // مسیر خرید بلیط (Tickets)
    Route::post('/tickets/buy', [AirlineController::class, 'buyTicket']);

});
