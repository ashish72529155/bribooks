<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\BookController;
use App\Http\Middleware\JwtMiddleware;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Part 1 — JWT Authentication
| Part 2 — Books CRUD (protected)
|
*/

// ─── Auth routes (public) ────────────────────────────────────────────────────
Route::prefix('auth')->group(function () {
    Route::post('register', [AuthController::class, 'register']);
    Route::post('login',    [AuthController::class, 'login']);

    // Protected auth routes
    Route::middleware(JwtMiddleware::class)->group(function () {
        Route::get('profile', [AuthController::class, 'profile']);
    });
});

// ─── Books CRUD (JWT protected) ──────────────────────────────────────────────
Route::middleware(JwtMiddleware::class)->prefix('books')->group(function () {
    Route::get('/',        [BookController::class, 'index']);   // GET  /books
    Route::post('/',       [BookController::class, 'store']);   // POST /books
    Route::get('/{id}',    [BookController::class, 'show']);    // GET  /books/{id}
    Route::put('/{id}',    [BookController::class, 'update']);  // PUT  /books/{id}
    Route::delete('/{id}', [BookController::class, 'destroy']); // DELETE /books/{id}
});
