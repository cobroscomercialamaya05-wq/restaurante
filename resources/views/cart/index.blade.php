<x-app-layout>

<div class="max-w-4xl mx-auto py-10">

    <h1 class="text-3xl font-extrabold mb-6">🛒 Tu carrito</h1>

    {{-- MENSAJES --}}
    @if(session('success'))
        <div class="bg-green-100 text-green-700 p-3 mb-4 rounded">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="bg-red-100 text-red-700 p-3 mb-4 rounded">
            {{ session('error') }}
        </div>
    @endif

    @php $total = 0; @endphp

    {{-- LISTA DE PRODUCTOS --}}
    @forelse($cart as $item)

        @php
            $subtotal = $item['precio'] * $item['cantidad'];
            $total += $subtotal;
        @endphp

        <div class="flex justify-between items-center border-b py-4">

            <div>
                <h2 class="font-bold text-lg">{{ $item['producto'] }}</h2>
                <p class="text-sm text-gray-500">
                    ${{ number_format($item['precio'], 2) }} x {{ $item['cantidad'] }}
                </p>
                <p class="text-sm font-semibold text-orange-600">
                    Subtotal: ${{ number_format($subtotal, 2) }}
                </p>
            </div>

            <div class="flex gap-2">

                <!-- + -->
                <form method="POST" action="{{ route('cart.add') }}">
                    @csrf
                    <input type="hidden" name="producto" value="{{ $item['producto'] }}">
                    <input type="hidden" name="precio" value="{{ $item['precio'] }}">
                    <button class="bg-green-500 text-white px-3 py-1 rounded hover:scale-105 transition">
                        +
                    </button>
                </form>

                <!-- - -->
                <form method="POST" action="{{ route('cart.decrease') }}">
                    @csrf
                    <input type="hidden" name="producto" value="{{ $item['producto'] }}">
                    <button class="bg-yellow-500 text-white px-3 py-1 rounded hover:scale-105 transition">
                        -
                    </button>
                </form>

                <!-- eliminar -->
                <form method="POST" action="{{ route('cart.remove') }}">
                    @csrf
                    <input type="hidden" name="producto" value="{{ $item['producto'] }}">
                    <button class="bg-red-500 text-white px-3 py-1 rounded hover:scale-105 transition">
                        x
                    </button>
                </form>

            </div>

        </div>

    @empty

        <p class="text-gray-500 mb-6">Tu carrito está vacío 😢</p>

    @endforelse


    {{-- TOTAL --}}
    @if(count($cart) > 0)
        <div class="mt-6 text-right">
            <h2 class="text-2xl font-bold">
                Total: <span class="text-orange-600">${{ number_format($total, 2) }}</span>
            </h2>
        </div>

        {{-- FORMULARIO CLIENTE --}}
        <div class="mt-8 bg-white p-6 rounded-2xl shadow">

            <h2 class="text-xl font-bold mb-4">📋 Datos del cliente</h2>

            <form method="POST" action="{{ route('cart.checkout') }}">
                @csrf

                <div class="grid md:grid-cols-2 gap-4">

                    <input type="text" name="nombre" placeholder="Nombre completo"
                        class="border p-3 rounded w-full" required>

                    <input type="text" name="telefono" placeholder="Teléfono"
                        class="border p-3 rounded w-full" required>

                    <input type="text" name="dui" placeholder="DUI"
                        class="border p-3 rounded w-full md:col-span-2" required>

                </div>

                <button class="mt-6 w-full bg-gradient-to-r from-orange-500 to-red-500 text-white py-3 rounded-xl font-bold text-lg hover:scale-105 transition">
                    ✅ Confirmar Pedido
                </button>

            </form>

        </div>
    @endif

</div>

</x-app-layout>