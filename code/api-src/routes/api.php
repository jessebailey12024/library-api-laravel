<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\BookController;
use App\Http\Controllers\Api\LoanController;
use Illuminate\Support\Facades\Route;

// Public: log in, read the catalog, summary, ISBN lookup
Route::post('/login', [AuthController::class, 'login']);
Route::get('/books', [BookController::class, 'index']);
Route::get('/books/{book}', [BookController::class, 'show']);
Route::get('/summary', [BookController::class, 'summary']);
Route::get('/lookup', [BookController::class, 'lookup']);

// Protected: a valid Bearer token is required (401 otherwise)
Route::middleware('auth:sanctum')->group(function () {
    Route::get('/me', [AuthController::class, 'me']);
    Route::post('/logout', [AuthController::class, 'logout']);

    Route::post('/books', [BookController::class, 'store']);
    Route::put('/books/{book}', [BookController::class, 'update']);
    Route::patch('/books/{book}', [BookController::class, 'patch']);
    Route::delete('/books/{book}', [BookController::class, 'destroy']);

    Route::get('/loans', [LoanController::class, 'index']);
    Route::post('/checkout/{book}', [LoanController::class, 'checkout']);
    Route::post('/books/{book}/return', [LoanController::class, 'returnBook']);
});
