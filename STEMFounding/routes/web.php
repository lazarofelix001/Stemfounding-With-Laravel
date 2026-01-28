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
Route::middleware(['auth', 'checkBanned', 'role:investor'])->prefix('investor')->name('investor.')->group(function () {
    Route::get('/projects', function () {
        return '<h1>Área de Inversor</h1><p>Usuario: ' . Auth::user()->name . '</p><p>Rol: ' . Auth::user()->role . '</p>';
    })->name('projects');
});

// Emprendedores
Route::middleware(['auth', 'checkBanned', 'role:entrepreneur'])->prefix('entrepreneur')->name('entrepreneur.')->group(function () {
    // Lista de proyectos
    Route::get('/projects', [App\Http\Controllers\ProjectController::class, 'index'])
        ->name('projects.index');

    // Crear proyecto
    Route::get('/projects/create', [App\Http\Controllers\ProjectController::class, 'create'])
        ->name('projects.create');

    Route::post('/projects', [App\Http\Controllers\ProjectController::class, 'store'])
        ->name('projects.store');

    // Ver detalle de proyecto
    Route::get('/projects/{project}', [App\Http\Controllers\ProjectController::class, 'show'])
        ->name('projects.show');
});

// Administradores
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    // Dashboard
    Route::get('/dashboard', [App\Http\Controllers\AdminController::class, 'dashboard'])
        ->name('dashboard');

    // Gestión de Proyectos
    Route::get('/projects/pending', [App\Http\Controllers\AdminController::class, 'pendingProjects'])
        ->name('projects.pending');

    Route::get('/projects', [App\Http\Controllers\AdminController::class, 'allProjects'])
        ->name('projects.index');

    Route::post('/projects/{project}/approve', [App\Http\Controllers\AdminController::class, 'approveProject'])
        ->name('projects.approve');

    Route::post('/projects/{project}/reject', [App\Http\Controllers\AdminController::class, 'rejectProject'])
        ->name('projects.reject');

    Route::post('/projects/{project}/deactivate', [App\Http\Controllers\AdminController::class, 'deactivateProject'])
        ->name('projects.deactivate');

    // Gestión de Usuarios
    Route::get('/users', [App\Http\Controllers\AdminController::class, 'users'])
        ->name('users.index');

    Route::post('/users/{user}/ban', [App\Http\Controllers\AdminController::class, 'banUser'])
        ->name('users.ban');

    Route::post('/users/{user}/unban', [App\Http\Controllers\AdminController::class, 'unbanUser'])
        ->name('users.unban');
});
