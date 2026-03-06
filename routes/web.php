<?php
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\StagiaireController;
use App\Http\Controllers\StageController;
use Illuminate\Support\Facades\Route;

// ── Publiques ──────────────────────────────────────────────────
Route::get('/login',  [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');

// ── Toutes les routes protégées par login ──────────────────────
Route::middleware('auth')->group(function () {

    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // Tableau de bord
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    // Stagiaires — CRUD complet
    Route::resource('stagiaires', StagiaireController::class);

    // Stages — CRUD complet + PDF
    Route::resource('stages', StageController::class);
    Route::get('stages/{stage}/attestation', [StageController::class, 'attestation'])
         ->name('stages.attestation');
});
