<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TaskController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;

Route::get('/login',  [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login']);

Route::get('/register',  [RegisterController::class, 'showRegistrationForm'])->name('register');
Route::post('/register', [RegisterController::class, 'register']);

Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

Route::get('/', [TaskController::class, 'index'])->name('tasks.index');

Route::middleware('auth')->group(function () {
    Route::get('/tasks/create',          [TaskController::class, 'create'])->name('tasks.create');
    Route::post('/tasks',                [TaskController::class, 'store'])->name('tasks.store');
    Route::get('/tasks/{task}/edit',     [TaskController::class, 'edit'])->name('tasks.edit');
    Route::put('/tasks/{task}',          [TaskController::class, 'update'])->name('tasks.update');
    Route::patch('/tasks/{task}/toggle', [TaskController::class, 'toggle'])->name('tasks.toggle');
    Route::delete('/tasks/{task}',       [TaskController::class, 'destroy'])->name('tasks.destroy');
});