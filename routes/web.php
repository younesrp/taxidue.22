<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\EstimationController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\ReservationController;

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/estimation', [EstimationController::class, 'index'])->name('estimation');
Route::get('/admin', [AdminController::class, 'index'])->name('admin');
Route::post('/reservations', [ReservationController::class, 'store'])->name('reservations.store');
