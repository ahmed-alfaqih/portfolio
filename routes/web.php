<?php

use App\Http\Controllers\Admin\BlogCrudController;
use App\Http\Controllers\Admin\ContactAdminController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\ProjectCrudController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BlogController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\LanguageController;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\SearchController;
use App\Http\Middleware\SetLocaleMiddleware;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes with Localization & Dedicated Admin Authentication
|--------------------------------------------------------------------------
*/

Route::middleware([SetLocaleMiddleware::class])->group(function () {

    // Language Switching Route
    Route::get('/lang/{locale}', [LanguageController::class, 'switch'])->name('lang.switch');

    // Public Portfolio Home Page
    Route::get('/', [HomeController::class, 'index'])->name('home');

    // Guest Authentication Routes
    Route::middleware('guest')->group(function () {
        Route::get('/login', function () {
            return view('auth.login');
        })->name('login');

        Route::post('/login', [AuthController::class, 'login']);

        Route::get('/forgot-password', function () {
            return view('auth.forgot-password');
        })->name('password.request');
    });

    // Dedicated Authenticated Admin Routes
    Route::middleware(['auth'])->group(function () {
        Route::get('/dashboard', function () {
            return view('admin.dashboard');
        })->name('dashboard');

        Route::get('/admin', function () {
            return redirect()->route('dashboard');
        });

        Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

        // Admin CMS API endpoints
        Route::prefix('admin')->group(function () {
            Route::get('/dashboard/stats', [DashboardController::class, 'stats']);
            Route::post('/projects', [ProjectCrudController::class, 'store']);
            Route::delete('/projects/{id}', [ProjectCrudController::class, 'destroy']);
            Route::post('/blog', [BlogCrudController::class, 'store']);
            Route::delete('/blog/{id}', [BlogCrudController::class, 'destroy']);
            Route::get('/messages', [ContactAdminController::class, 'index']);
            Route::patch('/messages/{id}/read', [ContactAdminController::class, 'markAsRead']);
            Route::delete('/messages/{id}', [ContactAdminController::class, 'destroy']);
        });
    });

    // Public API endpoints
    Route::get('/api/projects', [ProjectController::class, 'index']);
    Route::get('/api/projects/{slug}', [ProjectController::class, 'show']);
    Route::get('/api/blog', [BlogController::class, 'index']);
    Route::post('/api/contact', [ContactController::class, 'store']);
    Route::get('/api/search', [SearchController::class, 'search']);
});
