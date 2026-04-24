<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\Producto; // 👈 IMPORTANTE

class OrderController extends Controller
{
    // =========================
    // 🍽️ MOSTRAR MENÚ REAL DESDE BD
    // =========================
public function menu()
{
    $productos = Producto::latest()->get();

    return view('menu.index', compact('productos'));
}


    // =========================
    // 🧾 FORMULARIO
    // =========================
    public function create(Request $request)
    {
        return view('menu.create');
    }

    // =========================
    // 🔐 ADMIN PEDIDOS
    // =========================
    public function admin()
    {
        $orders = Order::latest()->get();

        return view('admin.orders', compact('orders'));
    }

    // =========================
    // 📲 WHATSAPP
    // =========================
    public function whatsapp($id)
    {
        $pedido = Order::findOrFail($id);

        $telefono = preg_replace('/[^0-9]/', '', $pedido->telefono);

        $mensaje = implode("\n", [
            "🍽️ PEDIDO LISTO PARA ENTREGA",
            "----------------------------",
            "📦 Producto: {$pedido->producto}",
            "👤 Cliente: {$pedido->nombre}",
            "💰 Total: $" . number_format($pedido->total, 2),
            "📌 Estado: LISTO",
            "⏰ Tiempo de preparación: listo"
        ]);

        $url = "https://wa.me/{$telefono}?text=" . urlencode($mensaje);

        return redirect()->away($url);
    }

    // =========================
    // 💾 GUARDAR PEDIDO
    // =========================
    public function store(Request $request)
    {
        $request->validate([
            'producto' => 'required',
            'precio' => 'required',
            'nombre' => 'required',
            'dui' => 'required',
            'telefono' => 'required',
        ]);

        Order::create([
            'producto' => $request->producto,
            'precio' => $request->precio,
            'nombre' => $request->nombre,
            'dui' => $request->dui,
            'telefono' => $request->telefono,
            'total' => $request->precio,
        ]);

        return redirect('/menu')->with('success', 'Pedido realizado con éxito 🔥');
    }
}