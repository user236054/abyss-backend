<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\ChallengeController;
use App\Http\Controllers\ProfilController;
use App\Http\Controllers\ReplyController;
use App\Http\Controllers\TopicController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::middleware('auth:sanctum')->group(function () {
Route::apiResource('topics', TopicController::class)->except('index', 'show');
Route::delete('/logout', [AuthController::class, 'logout']);
Route::apiResource('profils', ProfilController::class);
Route::apiResource('replies', ReplyController::class)->except('index', 'show', 'destroy');
});

Route::apiResource('topics', TopicController::class)->only('index', 'show');
Route::apiResource('replies', ReplyController::class)->only('index', 'show', 'destroy');
Route::apiResource('users', UserController::class);
Route::post('/login', [AuthController::class, 'login']);

Route::get('/generate-challenge', [ChallengeController::class, 'generate_challenge']);
