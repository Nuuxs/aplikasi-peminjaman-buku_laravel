<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin;
use App\Http\Controllers\Peminjam;

// Redirect root berdasarkan role
Route::get('/', function () {
    if (auth()->check()) {
        return auth()->user()->isAdmin()
            ? redirect()->route('admin.dashboard')
            : redirect()->route('peminjam.dashboard');
    }
    return view('welcome'); // ← tampilkan welcome page
});

// =====================
// ROUTE ADMIN
// =====================
Route::prefix('admin')->name('admin.')->middleware(['auth', 'admin'])->group(function () {

    // Dashboard
    Route::get('/dashboard', [Admin\DashboardController::class, 'index'])->name('dashboard');

    // Kategori
    Route::resource('categories', Admin\CategoryController::class);

    // Buku
    Route::resource('books', Admin\BookController::class);

    // Peminjaman
    Route::get('/loans', [Admin\LoanController::class, 'index'])->name('loans.index');
    Route::get('/loans/{loan}', [Admin\LoanController::class, 'show'])->name('loans.show');
    Route::patch('/loans/{loan}/approve', [Admin\LoanController::class, 'approve'])->name('loans.approve');
    Route::patch('/loans/{loan}/reject', [Admin\LoanController::class, 'reject'])->name('loans.reject');
    Route::patch('/loans/{loan}/return', [Admin\LoanController::class, 'return'])->name('loans.return');

    // Denda
    Route::get('/fines', [Admin\FineController::class, 'index'])->name('fines.index');
    Route::patch('/fines/{fine}/pay', [Admin\FineController::class, 'markAsPaid'])->name('fines.pay');

    // Members
    Route::get('/members', [Admin\MemberController::class, 'index'])->name('members.index');
    Route::get('/members/{user}', [Admin\MemberController::class, 'show'])->name('members.show');
    Route::patch('/members/{user}/toggle', [Admin\MemberController::class, 'toggle'])->name('members.toggle');
    Route::delete('/members/{user}', [Admin\MemberController::class, 'destroy'])->name('members.destroy'); // ← tambah ini

    // Laporan
    Route::get('/reports', [Admin\ReportController::class, 'index'])->name('reports.index');
    Route::get('/reports/export-pdf', [Admin\ReportController::class, 'exportPdf'])->name('reports.export-pdf');
});

// =====================
// ROUTE PEMINJAM
// =====================
Route::prefix('peminjam')->name('peminjam.')->middleware(['auth', 'peminjam'])->group(function () {

    // Dashboard
    Route::get('/dashboard', [Peminjam\DashboardController::class, 'index'])->name('dashboard');

    // Katalog Buku
    Route::get('/books', [Peminjam\BookController::class, 'index'])->name('books.index');
    Route::get('/books/{book}', [Peminjam\BookController::class, 'show'])->name('books.show');

    // Peminjaman
    Route::get('/loans', [Peminjam\LoanController::class, 'index'])->name('loans.index');
    Route::get('/loans/create', [Peminjam\LoanController::class, 'create'])->name('loans.create');
    Route::post('/loans', [Peminjam\LoanController::class, 'store'])->name('loans.store');
    Route::get('/loans/{loan}', [Peminjam\LoanController::class, 'show'])->name('loans.show');

    // Profile
    Route::get('/profile', [Peminjam\ProfileController::class, 'edit'])->name('profile');
    Route::put('/profile', [Peminjam\ProfileController::class, 'update'])->name('profile.update');

    // Denda
    Route::get('/fines', [Peminjam\FineController::class, 'index'])->name('fines.index');
});

require __DIR__.'/auth.php';
