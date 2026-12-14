<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ExperimentController;
use App\Http\Controllers\SearchController;

Route::get('/', [HomeController::class, 'index'])
    ->name('home');

Route::get('/kategorie/{category}', [CategoryController::class, 'show'])
    ->name('category.show');

Route::get('/pokus/{experiment}', [ExperimentController::class, 'show'])
    ->name('experiment.show');

Route::get('/vyhledavani', [SearchController::class, 'index'])
    ->name('search');