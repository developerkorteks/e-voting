<?php

use App\Http\Controllers\AdminAuthController;
use App\Http\Controllers\AdminCandidateController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\AdminResultController;
use App\Http\Controllers\AdminRoomController;
use App\Http\Controllers\AdminTokenController;
use App\Http\Controllers\AdminTransactionController;
use App\Http\Controllers\RoomOrderController;
use App\Http\Controllers\VoteController;
use Illuminate\Support\Facades\Route;

Route::get('/', [VoteController::class, 'index'])->name('home');
Route::post('/enter-room', [VoteController::class, 'enterRoom'])->name('vote.enter');
Route::get('/bilik-suara', [VoteController::class, 'votingRoom'])->name('vote.room');
Route::get('/kandidat/{id}', [VoteController::class, 'candidateDetail'])->name('vote.candidate');
Route::post('/coblos', [VoteController::class, 'castVote'])->name('vote.cast');
Route::get('/bukti-suara', [VoteController::class, 'receipt'])->name('vote.receipt');

Route::get('/pesan-room', [RoomOrderController::class, 'create'])->name('order.create');
Route::post('/pesan-room', [RoomOrderController::class, 'store'])->name('order.store');
Route::get('/tracking', [RoomOrderController::class, 'tracking'])->name('order.tracking');
Route::post('/tracking/cek-status', [RoomOrderController::class, 'checkStatus'])->name('order.check');
Route::post('/tracking/simulasi-bayar', [RoomOrderController::class, 'simulatePayment'])->name('order.simulate');
Route::post('/api/webhook/gateqris', [RoomOrderController::class, 'webhook'])->name('order.webhook');

Route::get('/admin/login', [AdminAuthController::class, 'showLogin'])->name('admin.login');
Route::post('/admin/login', [AdminAuthController::class, 'login'])->name('admin.login.post');
Route::post('/admin/logout', [AdminAuthController::class, 'logout'])->name('admin.logout');

Route::middleware(['admin'])->group(function () {
    Route::get('/admin', [AdminController::class, 'dashboard'])->name('admin.dashboard');
    Route::resource('/admin-candidates', AdminCandidateController::class);
    Route::resource('/admin-rooms', AdminRoomController::class);
    Route::resource('/admin-tokens', AdminTokenController::class);
    Route::get('/admin-results', [AdminResultController::class, 'index'])->name('admin.results');
    Route::get('/admin-transactions', [AdminTransactionController::class, 'index'])->name('admin.transactions.index');
    Route::patch('/admin-transactions/{room}/toggle', [AdminTransactionController::class, 'toggleStatus'])->name('admin.transactions.toggle');
});
