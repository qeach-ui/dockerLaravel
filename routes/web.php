<?php

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;

// Публичная главная страница
Route::get('/', function () {
    return view('welcome');
})->name('welcome');

// Маршруты авторизации (login, register, logout, password reset)
Auth::routes();

// Страницы только для авторизованных пользователей
Route::middleware('auth')->group(function () {
    Route::get('/home', [HomeController::class, 'index'])->name('home');

    // Сюда добавляй остальные защищённые разделы
});