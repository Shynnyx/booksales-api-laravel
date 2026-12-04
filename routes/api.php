<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\GenreController;
use App\Http\Controllers\AuthorController;
use App\Http\Controllers\BookController;
use App\Http\Controllers\TransactionController;

// Authentication
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);
});

// Public Routes
Route::apiResource('genres', GenreController::class)
    ->only(['index', 'show']);

Route::apiResource('authors', AuthorController::class)
    ->only(['index', 'show']);

Route::get('/books', [BookController::class, 'index']);

// Admin Only Routes
Route::middleware(['auth:sanctum', 'admin'])->group(function () {

    Route::apiResource('genres', GenreController::class)
        ->only(['store', 'update', 'destroy']);

    Route::apiResource('authors', AuthorController::class)
        ->only(['store', 'update', 'destroy']);

    // Books CRUD
    Route::apiResource('books', BookController::class)
        ->only(['store', 'show', 'update', 'destroy']);
});

// Transaction Routes
Route::middleware('auth:sanctum')->group(function () {

    // Customer: Create, Show, Update
    Route::post('/transactions', [TransactionController::class, 'store']);
    Route::get('/transactions/{id}', [TransactionController::class, 'show']);
    Route::put('/transactions/{id}', [TransactionController::class, 'update']);
    Route::patch('/transactions/{id}', [TransactionController::class, 'update']);

    // Admin Only: Read All, Delete
    Route::middleware('admin')->group(function () {
        Route::get('/transactions', [TransactionController::class, 'index']);
        Route::delete('/transactions/{id}', [TransactionController::class, 'destroy']);
    });

});
