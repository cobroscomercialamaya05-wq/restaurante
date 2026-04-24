<x-app-layout>

<div class="max-w-6xl mx-auto p-6">

    <div class="flex justify-between mb-6">
        <h1 class="text-2xl font-bold">🍔 Productos</h1>

        <a href="{{ route('productos.create') }}"
           class="bg-black text-white px-4 py-2 rounded">
            + Nuevo
        </a>
    </div>

    <table class="w-full text-sm bg-white shadow rounded">

        <thead class="bg-gray-100">
            <tr>
                <th class="p-3">Nombre</th>
                <th class="p-3">Precio</th>
                <th class="p-3">Stock</th>
            </tr>
        </thead>

        <tbody>

            @foreach ($productos as $producto)

            <tr class="border-b">
                <td class="p-3">{{ $producto->nombre }}</td>
                <td class="p-3">${{ $producto->precio }}</td>
                <td class="p-3">{{ $producto->stock }}</td>
            </tr>

            @endforeach

        </tbody>

    </table>

</div>

</x-app-layout>