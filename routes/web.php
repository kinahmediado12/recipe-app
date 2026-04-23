<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\RecipeController;
use App\Http\Controllers\PageController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// Home redirect to recipes
Route::get('/', function () {
    return redirect()->route('recipes.index');
});

// Recipe resource routes (CRUD)
Route::resource('recipes', RecipeController::class);

// Static pages
Route::get('/about', [PageController::class, 'about'])->name('about');
