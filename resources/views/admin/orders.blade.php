<x-app-layout>

<div class="max-w-7xl mx-auto p-6">

    <!-- HEADER -->
    <div class="mb-6">
        <h1 class="text-3xl font-bold">📦 Pedidos del Restaurante</h1>
        <p class="text-gray-500 text-sm">Lista de todos los pedidos realizados</p>
    </div>

    <!-- GRID -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">

        @foreach ($orders as $order)

        <div class="bg-white rounded-2xl shadow-sm hover:shadow-xl transition border border-gray-100 p-5">

            <!-- PRODUCTO -->
            <h2 class="text-lg font-bold text-gray-900">
                {{ $order->producto }}
            </h2>

            <!-- CLIENTE -->
            <div class="mt-3 text-sm text-gray-600 space-y-1">

                <p><span class="font-semibold">Cliente:</span> {{ $order->nombre }}</p>
                <p><span class="font-semibold">DUI:</span> {{ $order->dui }}</p>
                <p><span class="font-semibold">Teléfono:</span> {{ $order->telefono }}</p>

            </div>

            <!-- PRECIO -->
            <div class="mt-4 flex justify-between items-center">

                <span class="text-green-600 font-bold text-lg">
                    ${{ number_format($order->precio, 2) }}
                </span>

                <span class="text-xs text-gray-400">
                    {{ $order->created_at->format('d/m/Y H:i') }}
                </span>

            </div>

        </div>

        @endforeach

    </div>

</div>

</x-app-layout>