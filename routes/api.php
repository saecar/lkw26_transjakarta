<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\BusController;
use App\Http\Controllers\CorridorController;
use App\Http\Controllers\DriverController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::prefix('v1')->group(function (){
    Route::post('/login', [AuthController::class, 'login']);
    Route::delete('/logout', [AuthController::class, 'logout'])->prefix('auth:sanctum');
});

Route::middleware('auth:sanctum')->prefix('v1')->group( function () {
    // Bus
    Route::get('/bus', [BusController::class, 'index']);
    Route::post('/bus/create', [BusController::class, 'store']);
    Route::post('/bus/edit/{id}', [BusController::class, 'update']);
    Route::delete('/bus/delete/{id}', [BusController::class, 'destroy']);
    // Driver
    Route::get('/driver', [DriverController::class, 'index']);
    Route::post('/driver/create', [DriverController::class, 'store']);
    Route::post('/driver/edit/{driver_id}', [DriverController::class, 'update']);
    Route::delete('/driver/delete/{driver_id}', [DriverController::class, 'destroy']);
    // Corridor
    Route::get('/corridor', [CorridorController::class, 'index']);
    Route::post('/corridor/create', [CorridorController::class, 'store']);
    Route::delete('/corridor/delete/{id}', [CorridorController::class, 'destroy']);
}); 