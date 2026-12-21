<?php

use App\Http\Controllers\AppController;
use App\Http\Controllers\BotController;
use Illuminate\Support\Facades\Route;

// ---- Public pages ----
Route::view('/', 'home');
Route::view('/how-it-works', 'how-it-works');

// ---- Login / Register (abhi sirf design, asli login baad mein banega) ----
Route::view('/login', 'auth.login')->name('login');
Route::view('/register', 'auth.register');
Route::view('/forgot-password', 'auth.forgot');
Route::post('/login', fn () => redirect('/app/dashboard'));
Route::post('/register', fn () => redirect('/app/dashboard'));
Route::post('/forgot-password', fn () => redirect('/login'));

// ---- Dashboard pages ----
Route::prefix('app')->group(function () {
    Route::get('dashboard', [AppController::class, 'dashboard']);
    Route::get('chatbots', [AppController::class, 'chatbots']);
    Route::get('chatbots/create', [AppController::class, 'create']);
    Route::get('chatbots/{bot:public_key}', [AppController::class, 'show']);
    Route::view('analyzer', 'app.analyzer');
    Route::view('account', 'app.account');
    Route::view('admin', 'app.admin');
});

// ---- Chatbot banana (asli kaam: site crawl karke bot save karta hai) ----
Route::post('/bots', [BotController::class, 'store']);

// ---- Purana prototype (test ke liye) ----
Route::get('/prototype', [BotController::class, 'index']);
Route::get('/bots/{bot:public_key}', [BotController::class, 'show']);
