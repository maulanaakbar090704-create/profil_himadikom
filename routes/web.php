<?php

use App\Http\Controllers\AspirationController;
use App\Http\Controllers\HomeController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/profil', [HomeController::class, 'profile'])->name('profile');
Route::get('/divisi', [HomeController::class, 'divisions'])->name('divisions');
Route::get('/proker', [HomeController::class, 'programs'])->name('programs');
Route::get('/aspirasi', [HomeController::class, 'aspirations'])->name('aspirations');

Route::post('/aspirations', [AspirationController::class, 'store'])->name('aspirations.store');
Route::post('/aspirations/{id}/like', [AspirationController::class, 'like'])->name('aspirations.like');
