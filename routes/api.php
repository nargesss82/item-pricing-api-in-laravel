<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CommissionController;
use App\Http\Controllers\ItemController;
use App\Http\Controllers\ItemPercentageController;
use App\Http\Controllers\PercentageController;
use Illuminate\Support\Facades\Route;

Route::prefix('percentage')->group(function () {
    Route::get('/', [PercentageController::class, 'index']);
    Route::post('/', [PercentageController::class, 'store']);
});
Route::prefix('item')->group(function () {
    Route::get('/', [ItemController::class, 'index']);
    Route::post('/', [ItemController::class, 'store']);
});
Route::prefix('commission')->group(function () {
    Route::get('/', [CommissionController::class, 'index']);
    Route::post('/', [CommissionController::class, 'store']);
});

Route::post('/calculate-items',[ItemPercentageController::class,'calculateItems'])->middleware('auth:api');

Route::post('/login', [AuthController::class, 'login']);
