<?php

use Laravel\Socialite\Facades\Socialite;
use Illuminate\Support\Facades\Route;

// 1. AÑADE ESTA RUTA PARA VER TU VISTA PRINCIPAL
Route::get('/', function () {
    return view('welcome');
});

// 2. Redirige al usuario a Google
Route::get('/auth/google/redirect', function () {
    return Socialite::driver('google')->redirect();
})->name('google.login');

// 3. Recibe la respuesta de Google
Route::get('/auth/google/callback', function () {
    $user = Socialite::driver('google')->user();
    
    // Aquí puedes registrar el usuario en tu BD o iniciar sesión
    dd($user); 
});