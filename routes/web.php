<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SosController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\CallSomeoneController;

Route::get('/', function () {
    return view('home');
})->name('home');

Route::get('/call-someone', [CallSomeoneController::class, 'index'])
    ->name('call-someone');

Route::get('/contacts', [ContactController::class, 'index'])->name('contacts');
Route::get('/contacts/create',  [ContactController::class, 'create'])->name('contacts.create');
Route::post('/contacts/create', [ContactController::class, 'store'])->name('contacts.store');
Route::delete('/contacts/{contact}', [ContactController::class, 'destroy'])->name('contacts.destroy');

Route::get('/alarm', [\App\Http\Controllers\AlarmController::class, 'index'])->name('alarm');

Route::get('/settings', [\App\Http\Controllers\SettingController::class, 'index'])->name('settings');
Route::post('/settings', [\App\Http\Controllers\SettingController::class, 'save'])->name('settings.save');
