<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Producto;
use App\Models\Rol;

class ProductoController extends Controller
{
    public function listar()
    {
        // Consultamos todos los productos de tu tabla 'producto'
        $productos = Producto::all();

        // Consultamos los roles si los necesitas en la misma vista
        $roles = Rol::all();

        // Retornamos tu vista 'roles.blade.php' pasándole los datos
        return view('roles', compact('productos', 'roles'));
    }
}
