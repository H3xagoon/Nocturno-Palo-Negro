<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;

Route::get('/me', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::post('/v1/login', [AuthController::class, 'login']);

Route::prefix('v1')->group(function () {
    Route::post('logout', [AuthController::class, 'logout']);
})->middleware('auth:sanctum');
