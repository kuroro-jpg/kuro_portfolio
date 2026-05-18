<?php

use App\Http\Controllers\PortfolioController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\AdminController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PortfolioController::class, 'index'])->name('home');

Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login']);
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

Route::middleware(['auth'])->prefix('admin')->group(function () {
    Route::get('/', [AdminController::class, 'index'])->name('admin.dashboard');
    
    // CRUD routes will go here
    Route::get('/hero', [AdminController::class, 'editHero'])->name('admin.hero.edit');
    Route::post('/hero', [AdminController::class, 'updateHero'])->name('admin.hero.update');
    
    Route::get('/about', [AdminController::class, 'editAbout'])->name('admin.about.edit');
    Route::post('/about', [AdminController::class, 'updateAbout'])->name('admin.about.update');
    
    Route::resource('experiences', AdminController::class)->except(['index', 'show']); // simplified for now
    Route::get('/experiences', [AdminController::class, 'listExperiences'])->name('admin.experiences.index');

    Route::get('/settings', [AdminController::class, 'editSettings'])->name('admin.settings.edit');
    Route::post('/settings', [AdminController::class, 'updateSettings'])->name('admin.settings.update');

    Route::get('/services', [AdminController::class, 'listServices'])->name('admin.services.index');
    Route::get('/services/create', [AdminController::class, 'createService'])->name('admin.services.create');
    Route::post('/services', [AdminController::class, 'storeService'])->name('admin.services.store');
    Route::get('/services/{service}/edit', [AdminController::class, 'editService'])->name('admin.services.edit');
    Route::post('/services/{service}', [AdminController::class, 'updateService'])->name('admin.services.update');
    Route::post('/services/{service}/delete', [AdminController::class, 'deleteService'])->name('admin.services.delete');

    Route::get('/projects', [AdminController::class, 'listProjects'])->name('admin.projects.index');
    Route::get('/projects/create', [AdminController::class, 'createProject'])->name('admin.projects.create');
    Route::post('/projects', [AdminController::class, 'storeProject'])->name('admin.projects.store');
    Route::get('/projects/{project}/edit', [AdminController::class, 'editProject'])->name('admin.projects.edit');
    Route::post('/projects/{project}', [AdminController::class, 'updateProject'])->name('admin.projects.update');
    Route::post('/projects/{project}/delete', [AdminController::class, 'deleteProject'])->name('admin.projects.delete');

    Route::get('/testimonials', [AdminController::class, 'listTestimonials'])->name('admin.testimonials.index');
    Route::get('/testimonials/create', [AdminController::class, 'createTestimonial'])->name('admin.testimonials.create');
    Route::post('/testimonials', [AdminController::class, 'storeTestimonial'])->name('admin.testimonials.store');
    Route::get('/testimonials/{testimonial}/edit', [AdminController::class, 'editTestimonial'])->name('admin.testimonials.edit');
    Route::post('/testimonials/{testimonial}', [AdminController::class, 'updateTestimonial'])->name('admin.testimonials.update');
    Route::post('/testimonials/{testimonial}/delete', [AdminController::class, 'deleteTestimonial'])->name('admin.testimonials.delete');
});
