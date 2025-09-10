<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LibroController;
use App\Http\Controllers\AuthController;

Route::get('/', [LibroController::class, 'index'])->name('libros.index');
Route::get('/libros/create', [LibroController::class, 'create'])->name('libros.create');
Route::post('/libros', [LibroController::class, 'store'])->name('libros.store');
Route::post('/libros/registrar-seleccion', [LibroController::class, 'registrarSeleccion'])->name('libros.registrarSeleccion');
Route::get('/libros/{libro}', [LibroController::class, 'show'])->name('libros.show');
Route::delete('/libros/{libro}', [LibroController::class, 'destroy'])->name('libros.destroy');



Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::get('/logout', [AuthController::class, 'logout'])->name('logout');

Route::middleware('admin')->group(function () {
    Route::get('/admin', function() {
        return view('admin.dashboard');
    })->name('admin.dashboard');
});