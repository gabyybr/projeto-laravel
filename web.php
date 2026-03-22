<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AlunoController;
use App\Http\Controllers\Auth\AuthenticatedSessionController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// 🔹 Tela inicial de boas-vindas
Route::get('/', function () {
    return view('welcome'); // mantém layout de boas-vindas
})->name('home');

// 🔹 Registro
Route::get('/register', [AuthenticatedSessionController::class, 'register'])->name('register');
Route::post('/register', [AuthenticatedSessionController::class, 'storeRegister'])->name('register.store');

// 🔹 Login
Route::get('/login', [AuthenticatedSessionController::class, 'create'])->name('login'); // formulário de login
Route::post('/login', [AuthenticatedSessionController::class, 'store'])->name('login.store');

// 🔹 Logout
Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])->name('logout');

// 🔹 Rotas protegidas (usuário precisa estar logado)
Route::middleware(['auth'])->group(function () {
    // CRUD de Alunos
    Route::resource('alunos', AlunoController::class);

    // Dashboard opcional
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');
});