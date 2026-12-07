<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MainController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\AdminController;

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
Route::get('/user', [HomeController::class, 'edit'])->name('user.edit');

// Actualizar tras editar
Route::put('home', [HomeController::class, 'update'])->name('home.update');

// Comentada porque puede generar rutas que no necesitas y conflictos
// Route::resource('user/edit', HomeController::class);

Route::get('/home/edit', [HomeController::class, 'edit'])
    ->name('home.edit');

// Página Acerca de (duplicada, ya declarada arriba)
// Route::get('/about', [MainController::class, 'about'])
//     ->name('about');

// CRUD de administración (genera automáticamente la ruta show y provoca el error)
// Route::resource('admin', App\Http\Controllers\AdminController::class);

// Página principal de administración
Route::get('admin', [App\Http\Controllers\AdminController::class, 'index'])
    ->name('admin.index');


Route::middleware('auth')->group(function () {

    Route::get('/admin/dashboard', function () {

        if (auth()->user()->rol != 'admin' && auth()->user()->rol != 'advanced') {
    abort(403);
}

        return view('admin.base');

    })->name('admin.dashboard');

});