<?php

use App\Http\Controllers\Api\V1\AuthController;
use App\Http\Controllers\Api\V1\UserController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

Route::middleware('auth:sanctum')->group(function () {
    Route::get('/me', [UserController::class, 'show']);
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::put('/me/edit', [UserController::class, 'update']);
    Route::patch('/me/change_email', [UserController::class, 'updateEmail']);
    Route::patch('/me/change_password', [UserController::class, 'updatePassword']);
    Route::delete('/me/delete', [UserController::class, 'destroy']);
});
