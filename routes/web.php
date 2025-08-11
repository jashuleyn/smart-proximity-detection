<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProximityController;

Route::get('/', [ProximityController::class, 'home'])->name('home');
Route::post('/check-proximity', [ProximityController::class, 'check'])->name('check');
Route::get('/history', [ProximityController::class, 'history'])->name('history');