<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\OutgoingLetterController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return auth()->check() ? redirect()->route('dashboard') : view('welcome');
})->name('login');

Route::post('/login', [AuthController::class, 'store'])->name('login.store');
Route::get('/dashboard', [AuthController::class, 'dashboard'])->middleware('auth')->name('dashboard');
Route::post('/logout', [AuthController::class, 'destroy'])->middleware('auth')->name('logout');
Route::get('/surat-keluar/buat', [OutgoingLetterController::class, 'create'])->middleware('auth')->name('outgoing-letters.create');
Route::post('/surat-keluar', [OutgoingLetterController::class, 'store'])->middleware('auth')->name('outgoing-letters.store');

Route::get('/forgot-password', function () {
    return view('forgot-password');
})->name('password.request');
