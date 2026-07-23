<?php

use App\Http\Controllers\BlogController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\SearchController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
*/

Route::middleware('throttle:60,1')->group(function () {
    Route::get('/v1/projects', [ProjectController::class, 'index']);
    Route::get('/v1/projects/{slug}', [ProjectController::class, 'show']);
    Route::get('/v1/blog', [BlogController::class, 'index']);
    Route::post('/v1/contact', [ContactController::class, 'store']);
    Route::get('/v1/search', [SearchController::class, 'search']);
});
