<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AIController;

Route::prefix('ai')->middleware(['web', 'auth'])->group(function () {
    Route::post('/chat', [AIController::class, 'chat']);
    Route::post('/recommendations', [AIController::class, 'getRecommendations']);
});


