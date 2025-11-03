<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\ResumeController;
use App\Http\Controllers\ResumeEnhancementController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);
Route::get('/resumes', [ResumeController::class, 'index']);
Route::post('/resumes', [ResumeController::class, 'store']);
Route::post('/enhance-resume', [ResumeEnhancementController::class, 'enhance']);
Route::get('/resumes/{id}', [ResumeController::class, 'show']);
Route::put('/resumes/{id}', [ResumeController::class, 'update']);
Route::delete('/resumes/{id}', [ResumeController::class, 'destroy']);

Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/user', fn(Request $request) => $request->user());


});
