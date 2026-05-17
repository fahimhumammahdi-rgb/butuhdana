<?php

use App\Http\Controllers\MainController;
use Illuminate\Support\Facades\Route;

Route::get('/', [MainController::class, 'showWelcome'])->name('welcome');
Route::get('/register', [MainController::class, 'showRegister'])->name('register');
Route::post('/register', [MainController::class, 'register']);
Route::get('/login', [MainController::class, 'showLogin'])->name('login');
Route::post('/login', [MainController::class, 'login']);

Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', [MainController::class, 'dashboard'])->name('dashboard');
    Route::get('/peminjaman', [MainController::class, 'showPeminjaman'])->name('peminjaman');
    Route::post('/peminjaman', [MainController::class, 'ajukanPeminjaman']);
    Route::get('/pembayaran/{loan_id}', [MainController::class, 'showPembayaran'])->name('pembayaran.show');
    Route::post('/pembayaran/{loan_id}', [MainController::class, 'bayarCicilan'])->name('pembayaran.bayar');
    Route::get('/reviews', [MainController::class, 'listReview'])->name('review.list');
    Route::get('/review/{loan_id}', [MainController::class, 'showReview'])->name('review.form');
    Route::post('/review/{loan_id}', [MainController::class, 'simpanReview'])->name('review.simpan');
    Route::get('/profil', [MainController::class, 'showProfil'])->name('profil.show');
    Route::post('/profil', [MainController::class, 'updateProfil'])->name('profil.update');
    Route::get('/notifikasi', [MainController::class, 'showNotifikasi'])->name('notifikasi.show');
    Route::post('/logout', [MainController::class, 'logout'])->name('logout');


Route::get('/admin/dashboard', [MainController::class, 'adminDashboard'])->name('admin.dashboard');
Route::post('/admin/loan/{id}/approve', [MainController::class, 'adminApprove'])->name('admin.loan.approve');
Route::post('/admin/loan/{id}/reject', [MainController::class, 'adminReject'])->name('admin.loan.reject');
});