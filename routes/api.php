<?php

use App\Http\Controllers\BotController;
use Illuminate\Support\Facades\Route;

// Yeh routes /api/... par chalte hain (widget inhi ko call karta hai)
Route::get('/bot/{bot:public_key}/config', [BotController::class, 'config']);
Route::post('/bot/{bot:public_key}/chat', [BotController::class, 'chat'])->middleware('throttle:20,1');
