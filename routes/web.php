<?php

use App\Http\Controllers\Admin\BukuTamuController as AdminBukuTamuController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\GuestbookController;
use Illuminate\Support\Facades\Route;

Route::get('/', [GuestbookController::class, 'create'])->name('guestbook.create');
Route::post('/buku-tamu', [GuestbookController::class, 'store'])
    ->middleware('throttle:10,1')
    ->name('guestbook.store');

Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/buku-tamu', [AdminBukuTamuController::class, 'index'])->name('buku-tamu.index');
    Route::get('/buku-tamu/create', [AdminBukuTamuController::class, 'create'])->name('buku-tamu.create');
    Route::post('/buku-tamu', [AdminBukuTamuController::class, 'store'])->name('buku-tamu.store');
    Route::get('/buku-tamu/{bukuTamu}/edit', [AdminBukuTamuController::class, 'edit'])->name('buku-tamu.edit');
    Route::put('/buku-tamu/{bukuTamu}', [AdminBukuTamuController::class, 'update'])->name('buku-tamu.update');
    Route::delete('/buku-tamu/{bukuTamu}', [AdminBukuTamuController::class, 'destroy'])->name('buku-tamu.destroy');
});
