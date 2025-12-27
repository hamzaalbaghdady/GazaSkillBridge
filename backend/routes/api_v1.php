<?php

use App\Http\Controllers\Api\V1\UserController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/me', [UserController::class, 'show']);
Route::get('/me/edit', [UserController::class, 'update']);
Route::get('/me/change_email', [UserController::class, 'updateEmail']);
Route::get('/me/change_password', [UserController::class, 'updatePassword']);
Route::get('/me/delete', [UserController::class, 'destroy']);

// Route::get('/user', function (Request $request) {
//     return $request->user();
// })->middleware('auth:sanctum');
