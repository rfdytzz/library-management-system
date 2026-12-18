<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\BookController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\LoanController;
use App\Http\Controllers\UserController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/auth/me', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::post('/auth/login', [AuthController::class, 'login']);
Route::post('/auth/logout', [AuthController::class, 'logout'])->middleware('auth:sanctum');
Route::post('/auth/register', [AuthController::class, 'register']);

Route::middleware(['auth:sanctum', 'role:admin'])->group(function () {
    Route::get('/users', [UserController::class, 'index']);

    Route::post('/categories', [CategoryController::class, 'store']);
    Route::put('/categories/{id}', [CategoryController::class, 'update']);
    Route::delete('/categories/{id}', [CategoryController::class, 'destroy']);

    Route::post('/books', [BookController::class, 'store']);
    Route::put('/books/{id}', [BookController::class, 'update']);
    Route::delete('/books/{id}', [BookController::class, 'destroy']);

    Route::put('/book/{id}/addstock', [BookController::class, 'addStock']);
    Route::put('/book/{id}/reducestock', [BookController::class, 'reduceStock']);

    Route::get('/loans', [LoanController::class, 'index']);
    Route::put('/loans/{id}/approve', [LoanController::class, 'handleApprove']);
    Route::put('/loans/{id}/reject', [LoanController::class, 'handleReject']);
    Route::put('/loans/{id}/complete', [LoanController::class, 'handleComplete']);
});

Route::middleware(['auth:sanctum', 'role:admin,member'])->group(function () {
    Route::get('/loans/{id}', [LoanController::class, 'show']);
});

Route::middleware(['auth:sanctum', 'role:member'])->group(function () {
    Route::get('/myloans', [LoanController::class, 'myloans']);
    Route::post('/loans', [LoanController::class, 'loan']);
    Route::put('/loans/{id}/cancel', [LoanController::class, 'cancelLoan']);
});

Route::get('/books', [BookController::class, 'index']);
Route::get('/books/{id}', [BookController::class, 'show']);

Route::get('/categories', [CategoryController::class, 'index']);