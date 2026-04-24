<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;

class CartController extends Controller
{
    // VER CARRITO
    public function index()
    {
        $cart = session()->get('cart', []);
        return view('cart.index', compact('cart'));
    }

    // AGREGAR PRODUCTO
    public function add(Request $request)
    {
        $cart = session()->get('cart', []);

        $key = $request->producto;

        if (isset($cart[$key])) {
            $cart[$key]['cantidad']++;
        } else {
            $cart[$key] = [
                "producto" => $request->producto,
                "precio" => $request->precio,
                "cantidad" => 1
            ];
        }

        session()->put('cart', $cart);

        // 🔥 IMPORTANTE: redirigir + mensaje
        return redirect()
            ->route('cart.index')
            ->with('success', 'Producto agregado al carrito');
    }

    // DISMINUIR
    public function decrease(Request $request)
    {
        $cart = session()->get('cart', []);

        $key = $request->producto;

        if (isset($cart[$key])) {
            $cart[$key]['cantidad']--;

            if ($cart[$key]['cantidad'] <= 0) {
                unset($cart[$key]);
            }
        }

        session()->put('cart', $cart);

        return redirect()->route('cart.index');
    }

    // ELIMINAR
    public function remove(Request $request)
    {
        $cart = session()->get('cart', []);

        unset($cart[$request->producto]);

        session()->put('cart', $cart);

        return redirect()->route('cart.index');
    }

    // LIMPIAR
    public function clear()
    {
        session()->forget('cart');

        return redirect()->route('cart.index');
    }

    // CHECKOUT
    public function checkout(Request $request)
    {
        $cart = session()->get('cart', []);

        if (empty($cart)) {
            return back()->with('error', 'El carrito está vacío');
        }

        foreach ($cart as $item) {
            Order::create([
                'producto' => $item['producto'],
                'precio' => $item['precio'],
                'nombre' => $request->nombre,
                'dui' => $request->dui,
                'telefono' => $request->telefono,
                'total' => $item['precio'] * $item['cantidad'],
                'status' => 'pendiente'
            ]);
        }

        session()->forget('cart');

        return redirect('/menu')->with('success', 'Pedido enviado correctamente');
    }
}