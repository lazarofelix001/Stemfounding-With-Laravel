<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\ApiProjectController;

// Rutas públicas (sin autenticación)
Route::get('/projects', [ApiProjectController::class, 'index']);
Route::get('/projects/entrepreneur/{userId}', [ApiProjectController::class, 'byEntrepreneur']);
Route::get('/projects/{project}', [ApiProjectController::class, 'show']);

// Rutas que requieren user_id en el body
Route::post('/projects', [ApiProjectController::class, 'store']);
Route::put('/projects/{project}', [ApiProjectController::class, 'update']);
Route::delete('/projects/{project}', [ApiProjectController::class, 'destroy']);
