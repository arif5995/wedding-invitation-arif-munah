<?php

use App\Http\Controllers\WishController;
use App\Http\Middleware\ParseJsonRequest;
use Illuminate\Support\Facades\Route;

Route::prefix('{slug}')->middleware(ParseJsonRequest::class)->group(function () {
    Route::get('/wishes', [WishController::class, 'index'])->middleware('throttle:60,1');
    Route::post('/wishes', [WishController::class, 'store'])->middleware('throttle:10,1');
});