<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\EmailLoginController;

// Route::view('/', 'welcome')->name('home');
Route::redirect('/', '/login/email')->name('home');
Route::redirect('/login', '/login/email');

Route::middleware(['guest'])->group(function () {
    Route::get('login/email', [EmailLoginController::class, 'create'])
        ->name('login.email');

    Route::post('login/email', [EmailLoginController::class, 'store'])
        ->name('login.email.store');

    Route::get('login/email/verify', [EmailLoginController::class, 'createVerify'])
        ->name('login.email.verify');

    Route::post('login/email/verify', [EmailLoginController::class, 'storeVerify'])
        ->name('login.email.verify.store');
});

Route::middleware(['auth', 'verified'])->group(function () {
    Route::view('dashboard', 'dashboard')->name('dashboard');
});

require __DIR__.'/settings.php';
