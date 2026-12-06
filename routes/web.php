<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\DebugController;
use App\Http\Controllers\GameController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PodiumController;
use App\Http\Middleware\EnsureDebugMenuEnabled;
use App\Models\Role;
use Illuminate\Support\Facades\Route;

Route::get('/', HomeController::class)->name('home');
Route::get('/regles', fn () => view('rules', [
    'roles' => Role::available()->orderBy('id')->get(),
]))->name('rules');

Route::middleware('guest')->group(function () {
    Route::get('/inscription', [RegisterController::class, 'create'])->name('register');
    Route::post('/inscription', [RegisterController::class, 'store']);
    Route::get('/connexion', [LoginController::class, 'create'])->name('login');
    Route::post('/connexion', [LoginController::class, 'store'])->middleware('throttle:6,1');
});

Route::middleware('auth')->group(function () {
    Route::post('/deconnexion', [LoginController::class, 'destroy'])->name('logout');

    Route::get('/podium', PodiumController::class)->name('podium');
    Route::get('/parties', [GameController::class, 'index'])->name('games.index');
    Route::get('/parties/nouvelle', [GameController::class, 'create'])->name('games.create');
    Route::post('/parties', [GameController::class, 'store'])->name('games.store');

    Route::prefix('/parties/{game}')->name('games.')->group(function () {
        Route::get('/', [GameController::class, 'show'])->name('show')->can('view', 'game');
        Route::post('/reponse', [GameController::class, 'answer'])->name('answer')->can('update', 'game');
        Route::post('/action', [GameController::class, 'action'])->name('action')->can('update', 'game');
        Route::post('/theme-suivant', [GameController::class, 'nextTheme'])->name('next-theme')->can('update', 'game');
        Route::get('/resultats', [GameController::class, 'results'])->name('results')->can('view', 'game');
        Route::get('/pdf', [GameController::class, 'pdf'])->name('pdf')->can('view', 'game');
        Route::delete('/', [GameController::class, 'destroy'])->name('destroy')->can('delete', 'game');

        // Menu de debug (local uniquement)
        Route::post('/debug', DebugController::class)->name('debug')
            ->middleware(EnsureDebugMenuEnabled::class)->can('update', 'game');
    });
});
