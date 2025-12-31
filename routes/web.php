<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\TxnController;
use App\Http\Controllers\AdminAuthController;
use App\Http\Controllers\AdminController;

Route::get('/', fn() => redirect('/login'));

Route::middleware('merchant.auth')->group(function () {
    Route::get('/dashboard', [TxnController::class, 'dashboard']);
    Route::get('/transactions', [TxnController::class, 'index']);
});

Route::get('/login', [AuthController::class, 'show'])->name('login');
Route::post('/login', [AuthController::class, 'doLogin']);
Route::post('/logout', [AuthController::class, 'logout'])->middleware('merchant.auth');
Route::get('/transactions', [TxnController::class, 'index']);

Route::get('/transactions/{id}', [TxnController::class, 'show']);
Route::post('/transactions/{id}/dispute', [TxnController::class, 'createDispute']);
Route::post('/transactions/{id}/upload-proof', [TxnController::class, 'uploadProof']);
Route::post('/transactions/export/csv', [TxnController::class, 'exportCsv'])->name('transactions.export.csv');

// Admin
Route::get('/admin', fn() => redirect('/admin/login'));

Route::get('/admin/login', [AdminAuthController::class, 'show']);
Route::post('/admin/login', [AdminAuthController::class, 'doLogin']);
Route::post('/admin/logout', [AdminAuthController::class, 'logout']);

Route::get('/admin/dashboard', [AdminController::class, 'dashboard']);
Route::get('/admin/merchants', [AdminController::class, 'merchants']);
Route::get('/admin/transactions', [AdminController::class, 'transactions']);
Route::get('/admin/disputes', [AdminController::class, 'disputes']);
