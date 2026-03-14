<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\User\DashboardController;
use App\Http\Controllers\User\UserController;
use App\Http\Controllers\User\PasswordController;


Route::get('/', function () {
    return auth()->check() ? redirect('/dashboard') : redirect('/home');
});

// All public Routes Here 
Route::middleware('guest')->group(function() {
    Route::get('/home', [HomeController::class, 'index'])->name('home');
    Route::get('/register', [RegisterController::class,'index'])->name('register');
    Route::post('/register', [RegisterController::class,'register'])->name('register.post');
    Route::get('/login', [LoginController::class,'index'])->name('login');
    Route::post('/login', [LoginController::class,'login'])->name('login.post');

    Route::get('forgot-password', [PasswordController::class, 'showLinkRequestForm'])
    ->name('password.request');

Route::post('forgot-password', [PasswordController::class, 'sendResetLink'])
    ->name('password.email');

Route::get('reset-password/{token}', [PasswordController::class, 'showResetForm'])
    ->name('password.reset');

Route::post('reset-password', [PasswordController::class, 'reset'])
    ->name('password.update');
    
});


Route::get('verify-email/{id}/{hash}', [UserController::class, 'verifyEmail'])->name('verification.verify')->middleware('signed');

// All private Routes Here 
Route::middleware('auth')->group(function() {
 Route::get('/dashboard', [DashboardController::class,'dashboard'])->name('user.dashboard'); 


 // Route Binding 
 Route::get('users/{user}/edit', [UserController::class,'edit'])->name('users.edit'); 
 Route::post('users/{user}/update', [UserController::class,'update'])->name('users.update'); 

  Route::get('users/{user}/delete', [UserController::class,'delete'])->name('users.delete'); 
 Route::get('/logout', [DashboardController::class,'logout'])->name('logout'); 
});


//Prevent logged-in users from accessing unknown pages:

Route::fallback(function () {
    return auth()->check()
        ? redirect('/dashboard')
        : redirect('/login');
});