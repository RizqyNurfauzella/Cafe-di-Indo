<?php

use App\Http\Controllers\Api\CafeController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::get('/cafes', [CafeController::class, 'index']);