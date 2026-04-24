<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Producto;

class ProductoController extends Controller
{
    // =========================
    // 🛒 CLIENTE - MENÚ
    // =========================
public function index()
{
    $productos = Producto::where('stock', '>', 0)->latest()->get();

    return view('menu.index', compact('productos'));
}

    // =========================
    // 🔐 ADMIN - LISTAR
    // =========================
    public function adminIndex()
    {
        $productos = Producto::latest()->get();

        return view('admin.productos.index', compact('productos'));
    }

    // =========================
    // 🔐 ADMIN - FORM CREATE
    // =========================
    public function create()
    {
        return view('admin.productos.create');
    }

    // =========================
    // 🔐 ADMIN - GUARDAR
    // =========================
public function store(Request $request)
{
    $request->validate([
        'nombre' => 'required',
        'precio' => 'required|numeric',
        'categoria_id' => 'required|integer',
        'imagen' => 'nullable|image|mimes:jpg,png,jpeg|max:2048'
    ]);

    $imagenPath = null;

    // Guardar imagen
    if ($request->hasFile('imagen')) {
        $file = $request->file('imagen');
        $nombreArchivo = time() . '.' . $file->getClientOriginalExtension();
        $file->move(public_path('img/productos'), $nombreArchivo);
        $imagenPath = 'img/productos/' . $nombreArchivo;
    }

    Producto::create([
        'nombre' => $request->nombre,
        'descripcion' => $request->descripcion,
        'precio' => $request->precio,
        'stock' => 10,

        // 🔥 AQUÍ ESTABA EL ERROR
        'categoria_id' => $request->categoria_id,

        'imagen' => $imagenPath
    ]);

    return redirect()->route('menu')
        ->with('success', 'Producto agregado correctamente');
}


    // =========================
    // 🔐 ADMIN - EDITAR
    // =========================
    public function edit($id)
    {
        $producto = Producto::findOrFail($id);

        return view('admin.productos.edit', compact('producto'));
    }

    // =========================
    // 🔐 ADMIN - UPDATE
    // =========================
    public function update(Request $request, $id)
    {
        $producto = Producto::findOrFail($id);

        $request->validate([
            'nombre' => 'required',
            'precio' => 'required|numeric'
        ]);

        // 🔥 CORREGIDO (usar español, no inglés)
        $producto->update([
            'nombre' => $request->nombre,
            'descripcion' => $request->descripcion,
            'precio' => $request->precio,
        ]);

        return redirect()->route('productos.admin')->with('success', 'Producto actualizado');
    }

    // =========================
    // 🔐 ADMIN - DELETE
    // =========================
public function destroy($id)
{
    // 🔒 seguridad (solo admin)
    if (auth()->user()->email !== 'admin@thealazangriller.com') {
        abort(403);
    }

    Producto::destroy($id);

    return redirect()->route('menu')->with('success', 'Producto eliminado correctamente');
}
}