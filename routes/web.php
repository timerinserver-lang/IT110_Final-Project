<?php

use App\Http\Controllers\Admin\InboxController;
use App\Http\Controllers\Admin\ProjectController;
use App\Http\Controllers\ContactMessageController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PortfolioController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PortfolioController::class, 'index'])->name('home');
Route::post('/contact', [ContactMessageController::class, 'store'])->name('contact.store');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('dashboard', DashboardController::class)->name('dashboard');
});

Route::middleware(['auth', 'verified', 'owner'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::get('/projects', [ProjectController::class, 'index'])->name('projects.index');
        Route::post('/projects', [ProjectController::class, 'store'])->name('projects.store');
        Route::put('/projects/{project}', [ProjectController::class, 'update'])->name('projects.update');
        Route::delete('/projects/{project}', [ProjectController::class, 'destroy'])->name('projects.destroy');

        Route::get('/inbox', [InboxController::class, 'index'])->name('inbox.index');
        Route::patch('/inbox/{contactMessage}/read', [InboxController::class, 'markAsRead'])->name('inbox.read');
        Route::delete('/inbox/{contactMessage}', [InboxController::class, 'destroy'])->name('inbox.destroy');
    });

require __DIR__.'/settings.php';
