<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

use App\Http\Controllers\AIController;

Route::post('/ai/chat', [AIController::class, 'chat']);

Route::get('/ai/test-gemini', [AIController::class, 'testGemini']);