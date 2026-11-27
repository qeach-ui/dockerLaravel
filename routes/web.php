<?php

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\Main\IndexController;
use App\Http\Controllers\Admin\Main\IndexController as AdminIndexController;
use App\Http\Controllers\Admin\Category\IndexController as CategoryIndexController;

// Публичная часть блога
Route::get('/', IndexController::class)->name('main.index');

// Админ-панель
Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/', AdminIndexController::class)->name('main.index');

    Route::prefix('categories')->name('category.')->group(function () {
        Route::get('/', CategoryIndexController::class)->name('index');
    });
});

// Авторизация
Auth::routes();

Route::middleware('auth')->group(function () {
    Route::get('/home', [HomeController::class, 'index'])->name('home');
});