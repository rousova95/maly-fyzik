<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ExperimentController;
use App\Http\Controllers\SearchController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdminExperimentController;

Route::get('/', [HomeController::class, 'index'])
    ->name('home');

Route::get('/kategorie/{category}', [CategoryController::class, 'show'])
    ->name('category.show');

Route::get('/pokus/{experiment}', [ExperimentController::class, 'show'])
    ->name('experiment.show');

Route::get('/vyhledavani', [SearchController::class, 'index'])
    ->name('search');





// Administrace
Route::get('/admin', [AuthController::class, 'showLogin'])
    ->name('login');

Route::post('/admin', [AuthController::class, 'login'])
    ->middleware('throttle:5,1')
    ->name('login.submit');

Route::post('/admin/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

Route::get('/admin/experiments', [AdminExperimentController::class, 'index'])
    ->middleware('auth')
    ->name('admin.experiments');

Route::get('/admin/experiments/create', [AdminExperimentController::class, 'create'])
    ->middleware('auth')
    ->name('admin.experiments.create');

Route::post('/admin/experiments', [AdminExperimentController::class, 'store'])
    ->middleware('auth')
    ->name('admin.experiments.store');

Route::get('/admin/experiments/{experiment}/edit', [AdminExperimentController::class, 'edit'])
    ->middleware('auth')
    ->name('admin.experiments.edit');

Route::put('/admin/experiments/{experiment}', [AdminExperimentController::class, 'update'])
    ->middleware('auth')
    ->name('admin.experiments.update');


Route::delete('/admin/experiments/{experiment}', [AdminExperimentController::class, 'destroy'])
    ->middleware('auth')
    ->name('admin.experiments.destroy');
