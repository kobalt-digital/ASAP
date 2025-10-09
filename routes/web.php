<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('home');
})->name('home');

Route::get('/contcts', function () {
    return view('contacts');
})->name('contacts');

Route::get('/settings', function () {
    return view('settings');
})->name('settings');
