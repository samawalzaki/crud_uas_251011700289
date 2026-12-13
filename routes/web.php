<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MinumanController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\AdminController;

Route::get('/', function () {
    return view('home');
})->name('home');

Route::get('/koleksi', [MinumanController::class, 'publicIndex'])
    ->name('koleksi');

Route::get('/about', function () {
    return view('about');
})->name('about');

Route::get('/contact', function () {
    return view('contact');
})->name('contact');

Route::get('/login', [LoginController::class, 'index'])->name('login');
Route::post('/login', [LoginController::class, 'login'])->name('login.process');

Route::middleware('auth')->group(function () {

    Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

    Route::get('/minuman/export/pdf', [MinumanController::class, 'exportPdf'])
        ->name('minuman.pdf');

    Route::resource('minuman', MinumanController::class);

    Route::middleware('auth')->group(function () {

    // LOGOUT
    Route::post('/logout', [LoginController::class, 'logout'])
        ->name('logout');

    // DATA MINUMAN
    Route::get('/minuman/export/pdf', [MinumanController::class, 'exportPdf'])
        ->name('minuman.pdf');

    Route::resource('minuman', MinumanController::class);

    // DATA ADMIN
    Route::resource('admin', AdminController::class)->except(['show']);

});

});
