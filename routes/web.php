<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ContactController;

Route::get('/', function () {
    return view('home');
})->name('home');

Route::get('/contacts', [ContactController::class, 'index'])->name('contacts');
Route::get('/contacts/create',  [ContactController::class, 'create'])->name('contacts.create');
Route::post('/contacts/create', [ContactController::class, 'store'])->name('contacts.store');
Route::delete('/contacts/{contact}', [ContactController::class, 'destroy'])->name('contacts.destroy');


Route::get('/settings', [\App\Http\Controllers\SettingController::class, 'index'])->name('settings');
Route::post('/settings', [\App\Http\Controllers\SettingController::class, 'save'])->name('settings.save');
