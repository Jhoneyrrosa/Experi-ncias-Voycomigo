<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PackageController;

// Página inicial padrão
Route::get('/', fn () => view('welcome'));

// Dashboard do Breeze (protegia)
Route::get('/dashboard', fn () => view('dashboard'))
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

// Grupo autenticado (perfil + criar pacotes + premium)
Route::middleware('auth')->group(function () {
    // Perfil (Breeze)
    Route::get('/profile',  [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile',[ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile',[ProfileController::class, 'destroy'])->name('profile.destroy');

    // Form de novo pacote (GET) e salvar (POST)
    Route::get('/pacotes/novo', [PackageController::class, 'create'])->name('packages.create');
    Route::post('/pacotes',      [PackageController::class, 'store'])->name('packages.store');

    // Página premium (só logado)
    Route::get('/premium', function () {
        return redirect()->route('packages.index'); // provisório: reaproveita a lista
    })->name('premium');
});

// LISTA de pacotes (pode ser pública por enquanto)
Route::get('/pacotes', [PackageController::class, 'index'])->name('packages.index');

require __DIR__ . '/auth.php';
