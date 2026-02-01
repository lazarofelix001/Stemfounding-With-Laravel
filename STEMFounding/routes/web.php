<?php
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;

// Rutas publicas
Route::get('/', [App\Http\Controllers\PublicController::class, 'index'])
    ->name('home.public');

Route::get('/proyectos', [App\Http\Controllers\PublicController::class, 'projects'])
    ->name('public.projects');

Route::get('/proyecto/{project}', [App\Http\Controllers\PublicController::class, 'show'])
    ->name('public.project.detail');

// Rutas Autenticacion
Auth::routes();

// Rutas privadas
Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])
    ->name('home')
    ->middleware('auth');

// Inversores
Route::middleware(['auth', 'checkBanned', 'role:investor'])->prefix('investor')->name('investor.')->group(function () {
    Route::get('/projects', [App\Http\Controllers\InvestmentController::class, 'index'])
        ->name('projects.index');

    Route::get('/projects/{project}', [App\Http\Controllers\InvestmentController::class, 'show'])
        ->name('projects.show');

    Route::post('/projects/{project}/invest', [App\Http\Controllers\InvestmentController::class, 'invest'])
        ->name('projects.invest');

    Route::get('/investments', [App\Http\Controllers\InvestmentController::class, 'myInvestments'])
        ->name('investments.index');

    Route::get('/wallet', [App\Http\Controllers\InvestorController::class, 'wallet'])
        ->name('wallet');

    Route::post('/wallet/add', [App\Http\Controllers\InvestmentController::class, 'addFunds'])
        ->name('wallet.add');

    Route::post('/wallet/withdraw', [App\Http\Controllers\InvestmentController::class, 'withdrawFunds'])
        ->name('wallet.withdraw');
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

    // Editar proyecto
    Route::get('/projects/{project}/edit', [App\Http\Controllers\ProjectController::class, 'edit'])
        ->name('projects.edit');

    Route::put('/projects/{project}', [App\Http\Controllers\ProjectController::class, 'update'])
        ->name('projects.update');

    // Eliminar proyecto
    Route::delete('/projects/{project}', [App\Http\Controllers\ProjectController::class, 'destroy'])
        ->name('projects.destroy');

    // Finalizar proyecto
    Route::post('/projects/{project}/finalize', [App\Http\Controllers\ProjectController::class, 'finalize'])
        ->name('projects.finalize');

    Route::get('/wallet', [App\Http\Controllers\EntrepreneurWalletController::class, 'index'])
        ->name('wallet');

    Route::post('/wallet/withdraw', [App\Http\Controllers\EntrepreneurWalletController::class, 'withdraw'])
        ->name('wallet.withdraw');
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

