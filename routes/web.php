<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ExaminateurController;
use App\Http\Controllers\EvaluationController;

Route::view('/', 'welcome')->name('home');

Route::middleware(['auth', 'verified'])->group(function () {

   Route::get('/dashboard', function () {
    $user = auth()->user();

    if ($user->role === 'examinateur') {
        return redirect()->route('examinateur.dashboard');
    }

    return redirect()->route('collaborateur.dashboard');
})->name('dashboard');

    // Espace examinateur
   // Espace examinateur
Route::middleware(['role:examinateur'])
    ->prefix('examinateur')
    ->name('examinateur.')
    ->group(function () {

        Route::get('/dashboard', [ExaminateurController::class, 'index'])
            ->name('dashboard');

        Route::get('/evaluations/{id}/create', [EvaluationController::class, 'create'])
            ->name('evaluations.create');
    });
    // Espace collaborateur
    Route::middleware(['role:collaborateur'])->prefix('collaborateur')->name('collaborateur.')->group(function () {
        Route::view('/dashboard', 'collaborateur.dashboard')->name('dashboard');
    });

});

require __DIR__.'/settings.php';