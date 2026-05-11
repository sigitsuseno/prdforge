<?php

use App\Http\Controllers\Admin\AIProviderController;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\RevisionController;
use Illuminate\Foundation\Application;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

Route::get('/', function () {
    return Inertia::render('Welcome', [
        'canLogin' => Route::has('login'),
        'canRegister' => Route::has('register'),
        'laravelVersion' => Application::VERSION,
        'phpVersion' => PHP_VERSION,
    ]);
});

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/dashboard', [ProjectController::class, 'index'])->name('dashboard');
    
    // Projects
    Route::resource('projects', ProjectController::class);
    Route::post('projects/{project}/answers', [ProjectController::class, 'submitAnswers'])->name('projects.answers');
    
    // Revisions
    Route::post('projects/{project}/regenerate', [RevisionController::class, 'regenerate'])->name('revisions.regenerate');
    Route::get('revisions/{revision}/download', [RevisionController::class, 'download'])->name('revisions.download');

    // Profile
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// Admin Routes
Route::middleware(['auth', 'verified', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/providers', [AIProviderController::class, 'index'])->name('providers.index');
    Route::post('/providers', [AIProviderController::class, 'store'])->name('providers.store');
    Route::patch('/providers/{provider}', [AIProviderController::class, 'update'])->name('providers.update');
    Route::delete('/providers/{provider}', [AIProviderController::class, 'destroy'])->name('providers.destroy');
});

require __DIR__.'/auth.php';
