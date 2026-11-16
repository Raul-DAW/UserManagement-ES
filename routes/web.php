
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MainController;
use App\Http\Controllers\HomeController;

Route::get('/', [MainController::class, 'index'])
    ->name('index');

Auth::routes(['verify' => true]);

// Página de inicio del menú
Route::get('/inicio', [MainController::class, 'index'])
    ->name('main.about');

// Página Acerca de
Route::get('/about', [MainController::class, 'about'])
    ->name('about');

// Página Home
Route::get('/home', [HomeController::class, 'home'])
    ->name('home');

// Editar usuario
Route::get('/user', [HomeController::class, 'edit'])
    ->name('user.edit');

Route::resource('user/edit', HomeController::class);

Route::get('/home/edit', [HomeController::class, 'edit'])
    ->name('home.edit');

    Route::get('/about', [MainController::class, 'about'])
    ->name('about');
