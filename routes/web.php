<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AgentController;
use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Route;

Route::get('/', [AuthController::class, 'showAuthForm'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/register', [AuthController::class, 'register'])->name('register.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::middleware('auth')->group(function () {
    // Rute Agen Konter
    Route::get('/dashboard', [AgentController::class, 'dashboard'])->name('agent.dashboard');
    Route::post('/dashboard/purchase', [AgentController::class, 'purchase'])->name('agent.purchase');
    Route::get('/dashboard/history', [AgentController::class, 'history'])->name('agent.history');
    Route::get('/dashboard/receipt/{id}', [AgentController::class, 'receipt'])->name('agent.receipt');
    Route::post('/dashboard/deposit', [AgentController::class, 'requestDeposit'])->name('agent.deposit');

    // Rute Profil & Keamanan Agen
    Route::get('/dashboard/profile', [AgentController::class, 'profile'])->name('agent.profile');
    Route::post('/dashboard/profile/update', [AgentController::class, 'updateProfile'])->name('agent.profile.update');
    Route::post('/dashboard/profile/password', [AgentController::class, 'updatePassword'])->name('agent.profile.password');
    Route::post('/dashboard/profile/pin', [AgentController::class, 'updatePin'])->name('agent.profile.pin');

    // Rute Super Admin Pemilik Server
    Route::get('/admin', [AdminController::class, 'dashboard'])->name('admin.dashboard');
    Route::post('/admin/deposit/{id}/approve', [AdminController::class, 'approveDeposit'])->name('admin.deposit.approve');
    Route::post('/admin/deposit/{id}/reject', [AdminController::class, 'rejectDeposit'])->name('admin.deposit.reject');
    Route::post('/admin/margin/global', [AdminController::class, 'updateGlobalMargin'])->name('admin.margin.global');
    Route::post('/admin/margin/product/{id}', [AdminController::class, 'updateProductMargin'])->name('admin.margin.product');
    Route::post('/admin/product/store', [AdminController::class, 'storeProduct'])->name('admin.product.store');
    Route::post('/admin/product/{id}/toggle', [AdminController::class, 'toggleProductStatus'])->name('admin.product.toggle');
});