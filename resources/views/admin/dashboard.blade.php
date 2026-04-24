<x-app-layout>

<div class="bg-[#0b0b0b] min-h-screen text-white p-6">

    <!-- TITULO -->
    <h1 class="text-3xl font-bold mb-6">
        🍽️ Admin Dashboard - Restaurante
    </h1>

    <!-- CARDS -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-6">

        <div class="bg-white/5 border border-white/10 backdrop-blur-md p-4 rounded-xl shadow">
            <h2 class="text-white/60">Total Pedidos</h2>
            <p class="text-2xl font-bold text-white">{{ $totalOrders }}</p>
        </div>

        <div class="bg-yellow-500/10 border border-yellow-500/20 p-4 rounded-xl shadow">
            <h2 class="text-yellow-200">Pendientes</h2>
            <p class="text-2xl font-bold text-yellow-300">{{ $pendingOrders }}</p>
        </div>

        <div class="bg-blue-500/10 border border-blue-500/20 p-4 rounded-xl shadow">
            <h2 class="text-blue-200">En Cocina</h2>
            <p class="text-2xl font-bold text-blue-300">{{ $kitchenOrders }}</p>
        </div>

        <div class="bg-green-500/10 border border-green-500/20 p-4 rounded-xl shadow">
            <h2 class="text-green-200">Ventas</h2>
            <p class="text-2xl font-bold text-green-300">
                ${{ number_format($totalSales,2) }}
            </p>
        </div>

    </div>

    <!-- TABLA -->
    <div class="bg-white/5 border border-white/10 backdrop-blur-md p-4 rounded-xl shadow">

        <h2 class="text-xl font-bold mb-4">
            🧾 Últimos pedidos
        </h2>

        <div class="overflow-x-auto">

        <table class="w-full text-sm text-white">

            <thead class="bg-white/10 text-white uppercase text-xs">
                <tr>
                    <th class="p-3">Producto</th>
                    <th class="p-3">Cliente</th>
                    <th class="p-3">Total</th>
                    <th class="p-3">Estado</th>
                </tr>
            </thead>

            <tbody class="divide-y divide-white/10">

                @foreach($latestOrders as $order)

                <tr class="hover:bg-white/5 transition">

                    <td class="p-3 font-semibold text-white">
                        {{ $order->producto }}
                    </td>

                    <td class="p-3 text-white/80">
                        {{ $order->nombre }}
                    </td>

                    <td class="p-3 text-green-300 font-bold">
                        ${{ $order->total }}
                    </td>

                    <td class="p-3">

                        @if($order->status == 'pendiente')
                            <span class="px-2 py-1 text-xs rounded bg-yellow-500/20 text-yellow-300">
                                Pendiente
                            </span>

                        @elseif($order->status == 'cocina')
                            <span class="px-2 py-1 text-xs rounded bg-blue-500/20 text-blue-300">
                                Cocina
                            </span>

                        @else
                            <span class="px-2 py-1 text-xs rounded bg-green-500/20 text-green-300">
                                Listo
                            </span>
                        @endif

                    </td>

                </tr>

                @endforeach

            </tbody>

        </table>

        </div>

    </div>

</div>

</x-app-layout>