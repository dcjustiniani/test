<?php

use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

<<<<<<< HEAD
Route::redirect('/', '/users');

Route::get('/users', [UserController::class, 'index'])->name('users.index');
Route::post('/users', [UserController::class, 'store'])->name('users.store');
Route::put('/users/{user}', [UserController::class, 'update'])->name('users.update');
Route::post('/users/{user}/archive', [UserController::class, 'archive'])->name('users.archive');
Route::get('/archived-users', [UserController::class, 'archived'])->name('users.archived');
Route::post('/users/{id}/restore', [UserController::class, 'restore'])->name('users.restore');
=======
Route::get('/', [UserController::class, 'index']);
Route::get('/users', [UserController::class, 'index'])->name('users.index');

Route::get('/users/create', [UserController::class, 'create'])->name('users.create');
Route::post('/users', [UserController::class, 'store'])->name('users.store');

Route::get('/users/archive', [UserController::class, 'archiveList'])->name('users.archive.index');
Route::patch('/users/{id}/archive', [UserController::class, 'archive'])->name('users.archive');
Route::patch('/users/{id}/restore', [UserController::class, 'restore'])->name('users.restore');

Route::get('/users/{id}/edit', [UserController::class, 'edit'])->name('users.edit');
Route::put('/users/{id}', [UserController::class, 'update'])->name('users.update');
>>>>>>> f66d85d8c42f24b58b9c9b50724134e3a34c1a8c
