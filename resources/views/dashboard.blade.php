<x-app-layout>

<div class="p-6 bg-gray-100 min-h-screen">

    <h1 class="text-3xl font-bold mb-6">
        🍽️ Admin Dashboard - Restaurante
    </h1>

    <!-- CARDS -->
    <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-6">

        <div class="bg-white p-4 rounded-xl shadow">
            <h2 class="text-gray-500">Total Pedidos</h2>
            <p class="text-2xl font-bold">{{ $totalOrders }}</p>
        </div>

        <div class="bg-yellow-100 p-4 rounded-xl shadow">
            <h2 class="text-gray-600">Pendientes</h2>
            <p class="text-2xl font-bold">{{ $pendingOrders }}</p>
        </div>

        <div class="bg-blue-100 p-4 rounded-xl shadow">
            <h2 class="text-gray-600">En Cocina</h2>
            <p class="text-2xl font-bold">{{ $kitchenOrders }}</p>
        </div>

        <div class="bg-green-100 p-4 rounded-xl shadow">
            <h2 class="text-gray-600">Ventas</h2>
            <p class="text-2xl font-bold">${{ number_format($totalSales,2) }}</p>
        </div>

    </div>

    <!-- ÚLTIMOS PEDIDOS -->
    <div class="bg-white p-4 rounded-xl shadow">

        <h2 class="text-xl font-bold mb-4">🧾 Últimos pedidos</h2>

        <table class="w-full text-left">
            <thead>
                <tr class="border-b">
                    <th>Producto</th>
                    <th>Cliente</th>
                    <th>Total</th>
                    <th>Status</th>
                </tr>
            </thead>

            <tbody>
                @foreach($latestOrders as $order)
                <tr class="border-b">
                    <td>{{ $order->producto }}</td>
                    <td>{{ $order->nombre }}</td>
                    <td>${{ $order->total }}</td>
                    <td>
                        <span class="px-2 py-1 text-xs rounded
                            @if($order->status == 'pendiente') bg-yellow-200
                            @elseif($order->status == 'cocina') bg-blue-200
                            @else bg-green-200 @endif">
                            {{ $order->status }}
                        </span>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>

    </div>

</div>

</x-app-layout>