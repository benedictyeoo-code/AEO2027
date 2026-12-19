<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('home');
})->name('home');

Route::redirect('/home', '/'); // atau biarkan /home tanpa duplikat ->name('home')

Route::get('/aboutUs', function () {
    return view('aboutUs');
})->name('aboutUs');

Route::get('/competitions', function () {
    return view('competitions');
})->name('competitions');
