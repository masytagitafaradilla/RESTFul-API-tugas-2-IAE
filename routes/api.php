<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\AuthController;

// melihat akun login
Route::middleware('auth:api')->group(function () {
    Route::apiResource('students', StudentController::class);
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/me', [AuthController::class, 'me']); // tambah ini
});

// tidak perlu token
Route::post('/login', [AuthController::class, 'login']);
Route::post('/register', [AuthController::class, 'register']);

// pakai token
Route::middleware('auth:api')->group(function () {
    Route::apiResource('students', StudentController::class);
    Route::post('/logout', [AuthController::class, 'logout']);
});