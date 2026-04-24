<?php

namespace App\Http\Controllers;

use App\Models\Producto;

class HomeController extends Controller
{
    public function index()
    {
        $productos = Producto::where('activo', 1)->get();

        return view('welcome', compact('productos'));
    }
}