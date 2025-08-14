<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ReturnRequestController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () { return redirect()->route('dashboard'); });

Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
Route::resource('returns', ReturnRequestController::class);