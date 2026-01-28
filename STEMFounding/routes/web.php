<?php
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;

// Rutas publicas
Route::get('/', function () {
    return view('welcome');
})->name('home.public');

Route::get('/proyectos', function () {
    return '<h1>Proyectos Públicos</h1><p>Aquí verás todos los proyectos activos</p>';
})->name('public.projects');

// Rutas Autenticacion
Auth::routes();

// Rutas privadas
Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])
    ->name('home')
    ->middleware('auth');

// Inversores
Route::middleware(['auth', 'role:investor'])->prefix('investor')->name('investor.')->group(function () {
    Route::get('/projects', function () {
        return '<h1>Área de Inversor</h1><p>Usuario: ' . Auth::user()->name . '</p><p>Rol: ' . Auth::user()->role . '</p>';
    })->name('projects');
});

// Emprendedores
Route::middleware(['auth', 'role:entrepreneur'])->prefix('entrepreneur')->name('entrepreneur.')->group(function () {

    Route::get('/projects', [App\Http\Controllers\ProjectController::class, 'index'])
        ->name('projects.index');


    Route::get('/projects/create', [App\Http\Controllers\ProjectController::class, 'create'])
        ->name('projects.create');

    Route::post('/projects', [App\Http\Controllers\ProjectController::class, 'store'])
        ->name('projects.store');


    Route::get('/projects/{project}', [App\Http\Controllers\ProjectController::class, 'show'])
        ->name('projects.show');
});

// Administradores
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', function () {
        return '<h1>Área de Administrador</h1><p>Usuario: ' . Auth::user()->name . '</p><p>Rol: ' . Auth::user()->role . '</p>';
    })->name('dashboard');
});
