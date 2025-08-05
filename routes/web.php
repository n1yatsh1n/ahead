<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CageController;
use App\Http\Controllers\AnimalController;
use App\Http\Controllers\AuthController;

// Главная страница - зоопарк
Route::get('/', function () {
    $cages = \App\Models\Cage::with('animals')->get();
    $animals = \App\Models\Animal::all();
    return view('zoo.index', compact('cages', 'animals'));
})->name('home');

// Маршруты для зоопарка
Route::get('/zoo', function () {
    $cages = \App\Models\Cage::with('animals')->get();
    $animals = \App\Models\Animal::all();
    return view('zoo.index', compact('cages', 'animals'));
})->name('zoo.index');

// Маршруты авторизации
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Защищенные маршруты (только для авторизованных пользователей)
Route::middleware(['auth'])->group(function () {
    // Ресурсные маршруты для клеток
    Route::resource('cages', CageController::class);
    
    // Ресурсные маршруты для животных
    Route::resource('animals', AnimalController::class);
});
