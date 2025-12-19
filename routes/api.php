<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\QuizController;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

// Endpoints pour les quizzes
Route::post('/quizzes/generate', [QuizController::class, 'generate']);
Route::get('/quizzes/{id}', [QuizController::class, 'show']);