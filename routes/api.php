<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\CatalogController;
use App\Http\Controllers\Api\GameController;
use App\Http\Middleware\EnsureDebugMenuEnabled;
use Illuminate\Support\Facades\Route;

/*
 | API de l'app mobile — préfixe /api, auth par token Sanctum :
 |   Authorization: Bearer <token>
 | Documentation : docs/API.md
 */

Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:6,1');

Route::get('/roles', [CatalogController::class, 'roles']);
Route::get('/themes', [CatalogController::class, 'themes']);
Route::get('/config', fn () => ['debug_menu' => (bool) config('game.debug_menu')]);

Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/me', [AuthController::class, 'me']);
    Route::get('/podium', [CatalogController::class, 'podium']);

    Route::get('/games', [GameController::class, 'index']);
    Route::post('/games', [GameController::class, 'store']);

    Route::prefix('/games/{game}')->group(function () {
        Route::get('/', [GameController::class, 'show'])->can('view', 'game');
        Route::post('/answer', [GameController::class, 'answer'])->can('update', 'game');
        Route::post('/action', [GameController::class, 'action'])->can('update', 'game');
        Route::post('/next-theme', [GameController::class, 'nextTheme'])->can('update', 'game');
        Route::get('/results', [GameController::class, 'results'])->can('view', 'game');
        Route::delete('/', [GameController::class, 'destroy'])->can('delete', 'game');

        // Menu debug de l'app mobile (local uniquement)
        Route::post('/debug', [GameController::class, 'debug'])
            ->middleware(EnsureDebugMenuEnabled::class)->can('update', 'game');
    });
});
