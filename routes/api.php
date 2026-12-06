<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BookController;
use App\Http\Controllers\LoanController;
use App\Http\Controllers\WishlistController;
use App\Http\Middleware\EnsureIsAdmin;
use Illuminate\Support\Facades\Route;

Route::get('/health', fn () => response()->json(['status' => 'ok', 'app' => 'pustakanusa']));

// Route bernama 'login' WAJIB ada: middleware auth:sanctum memanggil
// route('login') saat request tanpa token. Tanpa ini jadi 500.
Route::get('/login', fn () => response()->json(['error' => 'belum login (token wajib)'], 401))->name('login');

// Auth (publik)
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

// Katalog (publik, tapi tahu siapa yang login bila ada token)
Route::get('/books', [BookController::class, 'index']);
Route::get('/books/{book}', [BookController::class, 'show']);
Route::get('/categories', [BookController::class, 'categories']);

// Butuh login (Sanctum token)
Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/me', [AuthController::class, 'me']);

    Route::get('/read/{book}', [BookController::class, 'read']);
    Route::get('/books/{book}/content', [BookController::class, 'read']);
    Route::get('/books/{book}/file', [BookController::class, 'file']);

    Route::post('/borrow', [LoanController::class, 'borrow']);
    Route::post('/return', [LoanController::class, 'returnBook']);
    Route::post('/loans/{loan}/return', [LoanController::class, 'returnBook']);
    Route::get('/my-borrows', [LoanController::class, 'myBorrows']);
    Route::get('/history', [LoanController::class, 'history']);
    Route::get('/loans', [LoanController::class, 'loans']);

    Route::get('/wishlist', [WishlistController::class, 'index']);
    Route::post('/wishlist', [WishlistController::class, 'store']);
    Route::delete('/wishlist/{bookId}', [WishlistController::class, 'destroy']);

    // Admin
    Route::middleware(EnsureIsAdmin::class)->prefix('admin')->group(function () {
        Route::post('/books', [AdminController::class, 'storeBook']);
        Route::put('/books/{book}', [AdminController::class, 'updateBook']);
        Route::delete('/books/{book}', [AdminController::class, 'destroyBook']);
        Route::get('/loans', [AdminController::class, 'loans']);
        Route::get('/users', [AdminController::class, 'users']);
    });
});
