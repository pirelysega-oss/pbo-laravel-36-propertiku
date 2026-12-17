<?php

use App\Http\Controllers\Admin\AgentController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\InquiryController as AdminInquiryController;
use App\Http\Controllers\Admin\LocationController;
use App\Http\Controllers\Admin\TransactionController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\FavoriteController;
use App\Http\Controllers\InquiryController;
use App\Http\Controllers\PropertyController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\SmartMatchingController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PropertyController::class, 'index'])->name('home');
Route::get('/properti/{property}', [PropertyController::class, 'show'])->name('properties.show');
Route::get('/smart-matching', [SmartMatchingController::class, 'index'])->name('smart-matching.index');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.store');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.store');
});

Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', DashboardController::class)->name('dashboard');
    Route::get('/favorit-saya', [FavoriteController::class, 'index'])->name('favorites.index');
    Route::post('/properti/{property}/favorit', [FavoriteController::class, 'toggle'])->name('favorites.toggle');
    Route::get('/survei-saya', [InquiryController::class, 'index'])->name('inquiries.index');
    Route::post('/properti/{property}/survei', [InquiryController::class, 'store'])->name('inquiries.store');
    Route::delete('/survei-saya/{inquiry}', [InquiryController::class, 'destroy'])->name('inquiries.destroy');
    Route::get('/ringkasan-properti', [ReportController::class, 'userSummary'])->name('reports.user');
    Route::get('/laporan', [ReportController::class, 'index'])->middleware('role:admin')->name('reports.index');

    Route::middleware('role:admin')->prefix('admin')->name('admin.')->group(function () {
        Route::get('properti', [PropertyController::class, 'adminIndex'])->name('properti.index');
        Route::resource('properti', PropertyController::class)->except(['index', 'show'])->parameters(['properti' => 'property']);
        Route::resource('kategori', CategoryController::class)->parameters(['kategori' => 'category']);
        Route::resource('lokasi', LocationController::class)->parameters(['lokasi' => 'location']);
        Route::resource('agen', AgentController::class)->parameters(['agen' => 'agent']);
        Route::resource('survei', AdminInquiryController::class)->only(['index', 'update', 'destroy'])->parameters(['survei' => 'inquiry']);
        Route::resource('transaksi', TransactionController::class)->parameters(['transaksi' => 'transaction']);
    });
});
