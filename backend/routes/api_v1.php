<?php

use App\Http\Controllers\Api\V1\AuthController;
use App\Http\Controllers\Api\V1\EducationController;
use App\Http\Controllers\Api\V1\LanguageController;
use App\Http\Controllers\Api\V1\ProfileController;
use App\Http\Controllers\Api\V1\SkillController;
use App\Http\Controllers\Api\V1\UserController;
use App\Http\Controllers\Api\V1\CountryController;
use Illuminate\Support\Facades\Route;

Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

// Countries
Route::prefix('countries')->group(function () {
    Route::get('/', [CountryController::class, 'index']);
    Route::get('/currencies', [CountryController::class, 'currencies']);
    Route::get('/{country}', [CountryController::class, 'show']);
    Route::get('/{country}/timezones', [CountryController::class, 'timezones']);
});

Route::middleware('auth:sanctum')->group(function () {

    // User data
    Route::get('/me', [UserController::class, 'show']);
    Route::put('/me/edit', [UserController::class, 'update']);
    Route::patch('/me/change_email', [UserController::class, 'updateEmail']);
    Route::patch('/me/change_password', [UserController::class, 'updatePassword']);
    Route::delete('/me/delete', [UserController::class, 'destroy']);

    // Profile
    Route::get('/me/profile/', [ProfileController::class, 'show']);
    Route::put('/me/profile/update', [ProfileController::class, 'update']);

    // Skill
    Route::apiResource('/skills', SkillController::class);
    Route::post('/skills/attach', [SkillController::class, 'attach']);
    Route::delete('/skills/{id}/detach', [SkillController::class, 'detach']);
    Route::patch('/skills/{id}/proficiency/update', [SkillController::class, 'updateProficiency']);

    // Language
    Route::apiResource('/languages', LanguageController::class);
    Route::post('/languages/attach', [LanguageController::class, 'attach']);
    Route::delete('/languages/{id}/detach', [LanguageController::class, 'detach']);
    Route::patch('/languages/{id}/proficiency/update', [LanguageController::class, 'updateProficiency']);

    // Education
    Route::apiResource('/educations', EducationController::class);
    Route::post('/educations/{education}', [EducationController::class,'update']); // for files upload

    Route::post('/logout', [AuthController::class, 'logout']);
});
