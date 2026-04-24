<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;

class OrderAdminController extends Controller
{
    // LISTAR PEDIDOS
    public function index()
    {
        $pedidos = Order::latest()->get();
        return view('admin.pedidos.index', compact('pedidos'));
    }

    // CAMBIAR ESTADO
public function updateStatus(Request $request, $id)
{
    $order = \App\Models\Order::findOrFail($id);

    $order->status = $request->status;
    $order->save();

    return back();
}


public function kitchen()
{
    $orders = Order::whereIn('status', ['pendiente', 'cocina'])
        ->latest()
        ->get();

    return view('admin.kitchen', compact('orders'));
}

public function dashboard()
{
    return view('admin.dashboard', [
        'totalOrders' => Order::count(),
        'pendingOrders' => Order::where('status', 'pendiente')->count(),
        'kitchenOrders' => Order::where('status', 'cocina')->count(),
        'totalSales' => Order::sum('total'),
        'latestOrders' => Order::latest()->take(10)->get(),
    ]);
}



public function checkNew(Request $request)
{
    $lastId = $request->last_id;

    $newOrders = Order::where('id', '>', $lastId)
        ->orderBy('id', 'asc')
        ->get();

    return response()->json($newOrders);
}




    // ELIMINAR PEDIDO
    public function destroy($id)
    {
        Order::findOrFail($id)->delete();
        return back();
    }
}