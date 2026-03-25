<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PageController; 
use App\Http\Controllers\NutriologoController;
use App\Http\Controllers\AuthController;

Route::get('/', [PageController::class, 'index']);
Route::get('/contact', [PageController::class, 'contact']);
Route::resource('nutriologos', NutriologoController::class);

// ESTA RUTA DEBE ESTAR LIBRE (FUERA DE MIDDLEWARES)
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');

Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');
    
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
});



Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware('auth')->name('dashboard');