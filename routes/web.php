<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductoController;

Route::get('/', function () {
    return view('welcome');
});

// Página principal (Landing Page)
Route::get('/', function () {
    return view('index');
});

// Vista de inicio de sesión
Route::get('/login', function () {
    return view('login');
});

// Vista de registro de usuarios
Route::get('/registro', function () {
    return view('registro');
});

// Vista de recuperación de contraseña
Route::get('/olvidarcontrasena', function () {
    return view('olvidarcontrasena');
});

// Panel principal de inventario y roles
Route::get('/roles', [ProductoController::class, 'listar']);
