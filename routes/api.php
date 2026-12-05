<?php

use App\Http\Controllers\Api\CalculatorController as ApiCalculatorController;
use App\Http\Controllers\Api\ValueController as ApiValueController;
use Illuminate\Support\Facades\Route;

Route::middleware('throttle:60,1')->group(function () {
    // Value List
    Route::get('/values', [ApiValueController::class, 'index']);
    Route::get('/values/{slug}/history', [ApiValueController::class, 'history']);

    // Calculator (dari fitur sebelumnya)
    if (class_exists(ApiCalculatorController::class)) {
        Route::post('/calculator/calculate', [ApiCalculatorController::class, 'calculate']);
        Route::post('/calculator/save', [ApiCalculatorController::class, 'save']);
        Route::get('/castings/search', [ApiCalculatorController::class, 'searchCastings']);
    }
});
