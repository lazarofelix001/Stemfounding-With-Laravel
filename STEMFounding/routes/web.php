<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;

Route::get('/', function () {
    return view('home');
});

Auth::routes();

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])
    ->name('home')
    ->middleware('auth');

Route::middleware(['auth', 'role:investor'])->prefix('investor')->name('investor.')->group(function () {
    Route::get('/projects', function () {
        return '<h1>Área de Inversor</h1><p>Usuario: ' . Auth::user()->name . '</p><p>Rol: ' . Auth::user()->role . '</p>';
    })->name('projects');
});

Route::middleware(['auth', 'role:entrepreneur'])->prefix('entrepreneur')->name('entrepreneur.')->group(function () {
    Route::get('/projects', function () {
        return '<h1>Área de Emprendedor</h1><p>Usuario: ' . Auth::user()->name . '</p><p>Rol: ' . Auth::user()->role . '</p>';
    })->name('projects');
});

Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', function () {
        return '<h1>Área de Administrador</h1><p>Usuario: ' . Auth::user()->name . '</p><p>Rol: ' . Auth::user()->role . '</p>';
    })->name('dashboard');
});
