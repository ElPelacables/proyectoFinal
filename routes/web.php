<?php

use App\Http\Controllers\LoginController;
use App\Http\Controllers\PasswordResetController;
use App\Http\Controllers\RegisterController;
use App\Http\Controllers\TaskController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('login');
});

Route::get('/login', function () {
    return view('login');
})->name('login');
Route::post('/login', [LoginController::class, 'login'])->name('login.store');

Route::get('/registro', [RegisterController::class, 'create'])->name('register');
Route::post('/registro', [RegisterController::class, 'store'])->name('register.store');

Route::middleware('auth')->group(function () {
    Route::get('/inicio', function () {
        return redirect()->route('tasks.index');
    })->name('inicio');

    Route::post('/logout', [LoginController::class, 'logout'])->name('logout');Route::get('/historial', [TaskController::class, 'historial'])->name('tasks.historial');

    Route::resource('tasks', TaskController::class);
});

// Rutas de recuperación y restablecimiento de contraseña
Route::get('/recuperar', function () {
    return view('recuperar');
});
Route::post('/recuperar-password', [PasswordResetController::class, 'solicitarRecuperacion']);

Route::get('/restablecer', function (Request $request) {
    return view('restablecer', ['token' => $request->token]);
});
Route::post('/restablecer-password', [PasswordResetController::class, 'restablecerPassword']);