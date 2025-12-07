<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PageController;
use App\Http\Controllers\PaketController;

// Route untuk root
Route::get('/', [PageController::class, 'home'])->name('home');

// Route untuk /home (redirect ke /)
Route::get('/home', function () {
    return redirect('/');
});

// Route resource untuk paket
Route::resource('paket', PaketController::class);