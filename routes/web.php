<?php
/*
    modelo-> task
    borramos los comments
    titulo,decripcion use id

*/

use Illuminate\Support\Facades\Route;
Route::redirect('/','dashboard');

Route::view('/', 'welcome')->name('home');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::view('dashboard', 'dashboard')->name('dashboard');
});

require __DIR__.'/settings.php';
