<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PageController; 
use App\Http\Controllers\NutriologoController;
use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Mail;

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


Route::get('/probar-correo', function () {
    $detalles = [
        'titulo' => '¡Correo desde NutriTrack!',
        'cuerpo' => 'Jonathan, esta es una prueba de que el SMTP de Outlook funciona.'
    ];

    Mail::raw($detalles['cuerpo'], function ($message) {
        $message->to('jonathanarems@hotmail.com') // Pon tu correo real aquí para checar
                ->subject('Prueba SMTP NutriTrack');
    });

    return "¡Correo enviado! Revisa tu bandeja de entrada (y el spam por si las dudas).";
});


Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware('auth')->name('dashboard');