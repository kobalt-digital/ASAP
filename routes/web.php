<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('home');
})->name('home');

Route::get('/contcts', function () {
    return view('contacts');
})->name('contacts');


Route::get('/settings', [\App\Http\Controllers\SettingController::class, 'index'])->name('settings');
Route::post('/settings', [\App\Http\Controllers\SettingController::class, 'save'])->name('settings.save');
