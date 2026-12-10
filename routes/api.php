<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\ChallengeController;
use App\Http\Controllers\ProfilController;
use App\Http\Controllers\TopicController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::apiResource('users', UserController::class);
Route::apiResource('topics', TopicController::class);
Route::apiResource('profils', ProfilController::class);

Route::post('/login', [AuthController::class, 'login']);

Route::get('/generate-challenge', [ChallengeController::class, 'generate_challenge']);