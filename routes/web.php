<?php

use App\Http\Controllers\PortfolioController;
use App\Http\Controllers\AdminController;
use Illuminate\Support\Facades\Route;

// Public routes
Route::get('/', [PortfolioController::class, 'index'])->name('portfolio.index');
Route::get('/cv', [PortfolioController::class, 'cv'])->name('portfolio.cv');

// Admin routes
Route::prefix('admin')->group(function () {
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('admin.dashboard');
    
    // Projects routes
    Route::get('/projects', [AdminController::class, 'projectsIndex'])->name('admin.projects.index');
    Route::get('/projects/create', [AdminController::class, 'projectsCreate'])->name('admin.projects.create');
    Route::post('/projects', [AdminController::class, 'projectsStore'])->name('admin.projects.store');
    Route::get('/projects/{project}/edit', [AdminController::class, 'projectsEdit'])->name('admin.projects.edit');
    Route::put('/projects/{project}', [AdminController::class, 'projectsUpdate'])->name('admin.projects.update');
    Route::delete('/projects/{project}', [AdminController::class, 'projectsDestroy'])->name('admin.projects.destroy');
    
    // CV routes
    Route::get('/cv', [AdminController::class, 'cvIndex'])->name('admin.cv.index');
    Route::get('/cv/edit', [AdminController::class, 'cvEdit'])->name('admin.cv.edit');
    Route::put('/cv', [AdminController::class, 'cvUpdate'])->name('admin.cv.update');
});