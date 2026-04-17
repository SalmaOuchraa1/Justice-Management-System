<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\LogoutController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DetenuController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::get('/dashboard',[DashboardController::class,'index'])->name('dashboard')->middleware(['auth', 'role:admin']);

Route::get('/detenus/index',[DetenuController::class,'index'])->name('detenus.index')->middleware(['auth','role:admin,user']);

Route::get('detenus/create',[DetenuController::class,'create'])->name('detenus.create')->middleware(['auth','role:admin']);

Route::post('detenus/store',[DetenuController::class,'store'])->name('detenus.store')->middleware(['auth','role:admin']);

Route::get('/detenus/archive', [DetenuController::class, 'archive'])->name('detenus.archive')->middleware(['auth','role:admin']);

Route::post('/detenus/restore/{id}', [DetenuController::class, 'restore'])->name('detenus.restore')->middleware(['auth','role:admin']);

Route::delete('/detenus/force/{id}', [DetenuController::class, 'forceDelete'])->name('detenus.forceDelete')->middleware(['auth','role:admin']);

Route::get('/detenus/edit/{id}', [DetenuController::class, 'edit'])->name('detenus.edit')->middleware(['auth','role:admin']);

Route::put('/detenus/update/{id}', [DetenuController::class, 'update'])->name('detenus.update')->middleware(['auth','role:admin']);

Route::delete('/detenus/{id}',[DetenuController::class,'destroy'])->name('detenus.destroy')->middleware(['auth','role:admin']);

Route::get('/detenus/export-pdf',[DetenuController::class,'exportPDF'])->name('detenus.export-pdf')->middleware(['auth','role:admin,user']);

Route::get('/users',[UserController::class,'index'])->name('users.index')->middleware(['auth','role:admin']);

Route::post('/users/{user}/toggle',[UserController::class,'toggleStatus'])->name('users.toggle');

Route::delete('/users/{user}',[UserController::class,'destroy'])->name('users.destroy');

Route::get('/register',[RegisterController::class,'create'])->name('register.create')->middleware(['auth','role:admin']);

Route::post('/register',[RegisterController::class,'store'])->name('register.store')->middleware(['auth','role:admin']);

Route::get('/login',[LoginController::class,'create'])->name('login');

Route::post('/login',[LoginController::class,'store'])->name('login.store');

Route::post('/logout',[LogoutController::class,'destroy'])->middleware('auth')->name('logout.destroy');
