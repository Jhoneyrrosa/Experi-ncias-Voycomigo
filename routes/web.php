<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PackageController;

// Página inicial padrão
Route::get('/', fn () => view('welcome'));

// Dashboard do Breeze (protegida)
Route::get('/dashboard', fn () => view('dashboard'))
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

// Grupo autenticado (perfil + pacotes + premium)
Route::middleware('auth')->group(function () {
    // Perfil (Breeze)
    Route::get('/profile',  [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile',[ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile',[ProfileController::class, 'destroy'])->name('profile.destroy');

    // Pacotes: criar e salvar
    Route::get('/pacotes/novo', [PackageController::class, 'create'])->name('packages.create');
    Route::post('/pacotes',      [PackageController::class, 'store'])->name('packages.store');

    // Pacotes: editar, atualizar e excluir
    Route::get('/pacotes/{package}/editar', [PackageController::class, 'edit'])->name('packages.edit');
    Route::put('/pacotes/{package}',        [PackageController::class, 'update'])->name('packages.update');
    Route::delete('/pacotes/{package}',     [PackageController::class, 'destroy'])->name('packages.destroy');

    // Página premium (por enquanto reaproveita a lista)
    Route::get('/premium', fn () => redirect()->route('packages.index'))->name('premium');
});

// LISTA de pacotes (pode ser pública)
Route::get('/pacotes', [PackageController::class, 'index'])->name('packages.index');

// Rotas de autenticação (Breeze)
require __DIR__ . '/auth.php';
