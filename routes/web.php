<?php

use App\Http\Controllers\AdminController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\MailController;


Route::get('/home', function () {
    if (auth()->check()) { // Pastikan pengguna sudah login
        return redirect()->route('admin');
    }
    return redirect('/login'); // Jika tidak login, redirect ke login
});
Route::post('/send-email', [MailController::class, 'sendEmail'])->name('send.email');
Route::middleware('guest')->group(
    function () {
        Route::get('/', [HomeController::class, 'index'])->name('home.page');
        Route::post('/authentication', [LoginController::class, 'login'])->name('login');
        Route::get('/login', [LoginController::class, 'index'])->name('login.index');
    }
);

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [AdminController::class, 'index'])->name('admin'); // Admin dashboard
    Route::post('/dashboard', [AdminController::class, 'index'])->name('admin'); 
    Route::get('/formulir', [AdminController::class, 'create'])->name('admin.formulir');
    Route::post('/formulir', [AdminController::class, 'create'])->name('admin.formulir');
    Route::get('/terdaftar', [AdminController::class, 'datapendaftaran'])->name('admin.terdaftar');
    Route::post('/formulir/create', [AdminController::class, 'store'])->name('admin.store');
    Route::get('/formulir/{id}/edit', [AdminController::class, 'edit'])->name('admin.edit');
    Route::put('/formulir/update{id}', [AdminController::class, 'update'])->name('admin.update');
    Route::delete('/formulir/{id}', [AdminController::class, 'destroy'])->name('admin.destroy');
    Route::get('/email', [MailController::class, 'index'])->name('email.index'); // Admin dashboard
    Route::get('/email/{id}', [MailController::class, 'edit'])->name('email.edit');
    Route::delete('/email/{id}', [MailController::class, 'destroy'])->name('email.destroy');
    Route::get('/logout', [LoginController::class, 'logout'])->name('logout');
});
