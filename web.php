<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

// Route Categorias
use App\Http\Controllers\CategoriaController;
Route::resource('categorias', CategoriaController::class);

// Route Lenguajes
use App\Http\Controllers\LenguajeController;
Route::resource('lenguajes', LenguajeController::class);

// Route Usuarios
use App\Http\Controllers\UsuarioController;
Route::resource('usuarios', UsuarioController::class);

// Route Autenticacion
//use App\Http\Controllers\AuthController;
//Route::get('login', [AuthController::class, 'showLoginForm'])->name('login');
//Route::post('login', [AuthController::class, 'login']);
//Route::post('logout', [AuthController::class, 'logout'])->name('logout');

//Route Cursos
use App\Http\Controllers\CursoController;
Route::resource('cursos', CursoController::class);

// Route Lecciones
use App\Http\Controllers\LeccionController;
Route::resource('lecciones', LeccionController::class);

// Route ProgresoUsuarios
use App\Http\Controllers\ProgresoUsuarioController;
Route::resource('progresousuarios', ProgresoUsuarioController::class);

//Route desafios
use App\Http\Controllers\DesafioController;
Route::resource('desafios', DesafioController::class);

//Route desafios usuarios
use App\Http\Controllers\DesafioUsuarioController;
Route::resource('desafiosusuarios', DesafioUsuarioController::class);

//Route Logros
use App\Http\Controllers\LogroController;
Route::resource('logros', LogroController::class);

use App\Http\Controllers\AuthController;

Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::get('/register', [AuthController::class, 'showRegisterForm'])->name('register');
Route::post('/register', [AuthController::class, 'register']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

use App\Http\Controllers\AdminController;

Route::middleware(['auth', 'admin'])->prefix('admin')->group(function () {
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('admin.dashboard');
    // otras rutas...
});
