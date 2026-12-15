<?php

use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/users');

Route::get('/users', [UserController::class, 'index'])->name('users.index');
Route::post('/users', [UserController::class, 'store'])->name('users.store');
Route::put('/users/{user}', [UserController::class, 'update'])->name('users.update');
Route::post('/users/{user}/archive', [UserController::class, 'archive'])->name('users.archive');
Route::get('/archived-users', [UserController::class, 'archived'])->name('users.archived');
Route::post('/users/{id}/restore', [UserController::class, 'restore'])->name('users.restore');