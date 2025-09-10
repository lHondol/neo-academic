<?php

use App\Http\Controllers\Auth\AuthController;
use Illuminate\Support\Facades\Route;

Route::middleware('guest')->group(function () {
    Route::get('sign-in', [AuthController::class, 'signInForm'])
        ->name('sign-in.form');

    Route::post('sign-in', [AuthController::class, 'signIn'])
        ->name('sign-in');
});

Route::middleware('auth')->group(function () {
    Route::post('sign-out', [AuthController::class, 'signOut'])
        ->name('sign-out');
});
