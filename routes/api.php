<?php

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

Route::post('/calculate-items',[ItemPercentageController::class,'calculate']);
