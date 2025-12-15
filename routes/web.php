<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProyectoController;
use App\Http\Controllers\AuthWebController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Aquí se registran las rutas web para la aplicación. Estas rutas son
| cargadas por el RouteServiceProvider dentro del grupo "web" middleware.
| Puedes agregar aquí las rutas para la gestión de proyectos.
|
*/

// Rutas de autenticación básica con JWT
Route::get('/login', [AuthWebController::class, 'showLoginForm'])->name('loginBasic');
Route::post('/login', [AuthWebController::class, 'login'])->name('login.process');
Route::post('/logout', [AuthWebController::class, 'logout'])->name('logout');

// Rutas protegidas por JWT
Route::middleware('jwt')->group(function () {
    Route::resource('proyectos', ProyectoController::class);
});

// Ruta principal que muestra la vista de bienvenida
Route::get('/', function () {
    return view('welcome');
});