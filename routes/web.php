<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\StageController;
use App\Http\Controllers\StagiaireController;
use Illuminate\Support\Facades\Route;

// ── Publiques ──────────────────────────────────────────────────
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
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

Route::get('/api/stagiaires/search', function (\Illuminate\Http\Request $request) {
    $q = $request->get('q', '');

    return \App\Models\Stagiaire::where('nom', 'like', "%$q%")
        ->orWhere('prenom', 'like', "%$q%")
        ->orWhere('cin', 'like', "%$q%")
        ->select('id', 'nom', 'prenom', 'cin', 'etablissement')
        ->limit(10)
        ->get();
})->middleware('auth');

Route::get('stagiaires/{stagiaire}/modal', [StagiaireController::class, 'modal'])->name('stagiaires.modal');
Route::get('stagiaires/{stagiaire}/edit-modal', [StagiaireController::class, 'editModal'])->name('stagiaires.editModal');
Route::patch('stagiaires/{stagiaire}/status', [StagiaireController::class, 'updateStatus'])->name('stagiaires.updateStatus');

Route::get('stages/{stage}/modal', [StageController::class, 'modal'])->name('stages.modal');
Route::get('stages/{stage}/edit-modal', [StageController::class, 'editModal'])->name('stages.editModal');
