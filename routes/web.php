<?php

use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Route;

// Redirection de la racine vers l'authentification
Route::get('/', function () {
    return redirect()->route('auth.form');
});

// --- ROUTES D'AUTHENTIFICATION (FLEET-5, FLEET-6, FLEET-7, FLEET-8) ---

// 1. Connexion
Route::get('auth', [AuthController::class, 'showLoginForm'])->name('auth.form');
Route::post('login', [AuthController::class, 'login'])->name('login');
Route::post('logout', [AuthController::class, 'logout'])->name('logout');

// 2. Inscription
Route::get('register', [AuthController::class, 'showRegisterForm'])->name('register');
Route::get('auth/inscription', [AuthController::class, 'showRegisterForm'])->name('register.form');
Route::post('register', [AuthController::class, 'register'])->name('register.store');

// 3. Mot de passe oublié
Route::get('auth/mot-de-passe', [AuthController::class, 'showForgotPasswordForm'])->name('password.request');
Route::post('auth/mot-de-passe', [AuthController::class, 'sendResetLinkEmail'])->name('password.email');

// --- ACCÈS SÉCURISÉ (Exemple) ---
Route::middleware(['auth'])->group(function () {
    Route::get('dashboard', function () {
        return view('dashboard'); // Assurez-vous d'avoir une vue dashboard.blade.php
    })->name('dashboard');
});