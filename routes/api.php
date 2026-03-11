<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\PlanteController;
use App\Http\Controllers\StatsController;
use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use App\Models\User; // N'oubliez pas l'import pour User::all()

// 1. Route publique pour checkAdminExists (React appelle /api/users-check)
// On change l'URL pour éviter le conflit avec la route protégée /users
Route::get('/users-check', function () {
    return User::all();
});

// 2. Routes d'authentification
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);
Route::get('/plantes', [PlanteController::class, 'index']);
Route::get('/plantes/map', [PlanteController::class, 'getMapData']);

// 3. Routes protégées
Route::middleware('auth:sanctum')->group(function () {
    Route::get('/user', function (Request $request) {
        return $request->user();
    });
    Route::get('/users', [UserController::class, 'getAllUsers']); 
    Route::delete('/users/{id}', [UserController::class, 'deleteUser']);
    Route::put('/plantes/{id}', [PlanteController::class, 'update']);
    Route::post('/plantes/add', [PlanteController::class, 'store']);
    Route::delete('/plantes/{id}', [PlanteController::class, 'destroy']);
});
Route::middleware('auth:sanctum')->get('/stats', [StatsController::class, 'getDashboardStats']);