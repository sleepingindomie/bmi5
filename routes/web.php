<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\RegistrationController;

Route::get('/', function () {
    return view('welcome');
});

// Rute untuk menampilkan form
Route::get('/register', [RegistrationController::class, 'showRegisterForm'])->name('register');

// Rute untuk memproses data form
Route::post('/register', [RegistrationController::class, 'processForm']);