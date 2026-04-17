<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PortfolioController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdminController;

Route::get('/', [PortfolioController::class, 'index'])->name('home');
Route::post('/contact', [PortfolioController::class, 'sendContact'])->name('contact.send');

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::middleware('auth')->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [AdminController::class, 'dashboard'])->name('dashboard');
    
    Route::get('/projects', [AdminController::class, 'index'])->name('projects.index');
    Route::post('/projects', [AdminController::class, 'store'])->name('projects.store');
    Route::put('/projects/{id}', [AdminController::class, 'update'])->name('projects.update');
    Route::delete('/projects/{id}', [AdminController::class, 'destroy'])->name('projects.destroy');

    Route::get('/skills', [AdminController::class, 'index'])->name('skills.index');
    Route::post('/skills', [AdminController::class, 'storeSkill'])->name('skills.store');
    Route::delete('/skills/{id}', [AdminController::class, 'destroySkill'])->name('skills.destroy');
    Route::get('/settings', [AdminController::class, 'settings'])->name('settings.index');
    Route::post('/settings', [AdminController::class, 'updateSettings'])->name('settings.update');
});