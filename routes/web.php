<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\SiteController;
use Illuminate\Support\Facades\Route;

/* Route::get('/welcome', function () {
    return view('welcome');
}); */

//Get

// Home page
Route::get('/', [SiteController::class, 'index'])->name('site.index');

//Página de Login
Route::get('/login', [LoginController::class, 'index'])->name('site.login');

//Authentificação de Login
Route::post('/auth/login', [LoginController::class, 'authenticate'])->name('auth.login');

//Rotas com autentificação
Route::middleware('auth')->group(function(){
    //Dashboard
    Route::get('/dashboard', [SiteController::class, 'dashboard'])->name('site.dashboard');

    //Logout
    Route::post('/logout', [LoginController::class, 'logout'])->name('auth.logout');

});