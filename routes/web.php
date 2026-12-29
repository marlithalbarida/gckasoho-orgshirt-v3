<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\OrderController;
use Illuminate\Support\Facades\Route;

Route::get('/', [OrderController::class, 'create'])->name('home');
Route::get('/order', [OrderController::class, 'create'])->name('order.create');
Route::post('/order', [OrderController::class, 'store'])->middleware('auth')->name('order.store');
Route::get('/my-orders', [OrderController::class, 'myOrders'])->middleware('auth')->name('orders.mine');
Route::post('/my-orders/{order}/receipt', [OrderController::class, 'uploadReceipt'])->middleware('auth')->name('orders.receipt.upload');

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.submit');

Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register'])->name('register.submit');

Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

Route::get('/forgot-password', [AuthController::class, 'showForgotPassword'])->name('password.request');
Route::post('/forgot-password', [AuthController::class, 'sendResetLink'])->name('password.email');

Route::get('/reset-password/{token}', [AuthController::class, 'showResetPassword'])->name('password.reset');
Route::post('/reset-password', [AuthController::class, 'resetPassword'])->name('password.update');

Route::prefix('admin')->name('admin.')->middleware(['auth', 'admin.role'])->group(function () {
    Route::get('/dashboard', [AdminController::class, 'index'])->name('dashboard');
    Route::post('/payment/{id}/approve', [AdminController::class, 'approvePayment'])->name('approvePayment');
    Route::post('/payment/{id}/reject', [AdminController::class, 'rejectPayment'])->name('rejectPayment');
    Route::post('/order/{id}/payment', [AdminController::class, 'recordPayment'])->name('recordPayment');
    Route::post('/order/{id}/status', [AdminController::class, 'updateOrderStatus'])->name('updateOrderStatus');
    Route::delete('/order/{id}', [AdminController::class, 'destroyOrder'])->name('destroyOrder');
    Route::post('/campaign', [AdminController::class, 'storeCampaign'])->name('storeCampaign');
    Route::post('/campaign/{id}/toggle', [AdminController::class, 'toggleCampaign'])->name('toggleCampaign');
    Route::delete('/campaign/{id}', [AdminController::class, 'destroyCampaign'])->name('destroyCampaign');
    Route::post('/users', [AdminController::class, 'storeUser'])->name('users.store');
    Route::post('/users/{id}/toggle', [AdminController::class, 'toggleUserActive'])->name('users.toggle');
    Route::post('/users/{id}/reset-password', [AdminController::class, 'resetUserPassword'])->name('users.resetPassword');
    Route::get('/export-csv', [AdminController::class, 'exportCsv'])->name('exportCsv');
});