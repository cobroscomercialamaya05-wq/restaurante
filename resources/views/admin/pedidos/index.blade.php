<x-app-layout>

<div class="max-w-7xl mx-auto p-6 text-white">

    <h1 class="text-2xl font-bold mb-6 text-white">
        🍽️ Panel de Pedidos - The Alazan Griller
    </h1>

    <!-- CONTENEDOR -->
    <div class="bg-gray-900 border border-gray-700 shadow-2xl rounded-xl overflow-hidden">

        <div class="overflow-x-auto">

        <table class="w-full text-sm text-gray-100">

            <!-- HEADER -->
            <thead class="bg-gray-800 text-gray-200 uppercase text-xs tracking-wider">
                <tr>
                    <th class="p-3 text-left">ID</th>
                    <th class="p-3 text-left">Producto</th>
                    <th class="p-3 text-left">Cliente</th>
                    <th class="p-3 text-left">Teléfono</th>
                    <th class="p-3 text-left">Total</th>
                    <th class="p-3 text-left">Estado</th>
                    <th class="p-3 text-left">Hora</th>
                    <th class="p-3 text-left">Tiempo</th>
                    <th class="p-3 text-left">Acciones</th>
                </tr>
            </thead>

            <tbody class="divide-y divide-gray-800">

                @forelse ($pedidos as $pedido)

                    <tr class="hover:bg-gray-800 transition">

                        <td class="p-3 font-bold text-gray-300">
                            #{{ $pedido->id }}
                        </td>

                        <td class="p-3 font-semibold text-white">
                            {{ $pedido->producto }}
                        </td>

                        <td class="p-3 text-gray-300">
                            {{ $pedido->nombre }}
                        </td>

                        <!-- TELÉFONO -->
                        <td class="p-3 text-blue-400 font-medium">
                            {{ $pedido->telefono ?? 'N/A' }}

                            @if($pedido->telefono)
                                <a href="{{ route('whatsapp.pedido', $pedido->id) }}"
                                   target="_blank"
                                   class="ml-2 text-green-400 hover:text-green-300 font-semibold">
                                    💬 WhatsApp
                                </a>
                            @endif
                        </td>

                        <td class="p-3 font-bold text-green-400">
                            ${{ number_format($pedido->total, 2) }}
                        </td>

                        <!-- ESTADO -->
                        <td class="p-3">

                            @if($pedido->status == 'pendiente')
                                <span class="px-3 py-1 bg-yellow-500 text-black rounded-full text-xs font-bold">
                                    Pendiente
                                </span>

                            @elseif($pedido->status == 'cocina')
                                <span class="px-3 py-1 bg-orange-500 text-black rounded-full text-xs font-bold">
                                    En cocina
                                </span>

                            @else
                                <span class="px-3 py-1 bg-green-500 text-black rounded-full text-xs font-bold">
                                    Listo
                                </span>
                            @endif

                        </td>

                        <!-- HORA -->
                        <td class="p-3 text-gray-300">
                            {{ $pedido->created_at->timezone('America/El_Salvador')->format('h:i A') }}
                        </td>

                        <!-- TIEMPO -->
                        <td class="p-3 font-mono font-bold text-yellow-400"
                            data-created="{{ $pedido->created_at->timestamp }}">

                            <span class="timer">00:00</span>

                            <span class="ml-2 hidden urgent text-red-500 font-bold animate-pulse">
                                🔥 URGENTE
                            </span>

                        </td>

                        <!-- ACCIONES -->
                        <td class="p-3 flex gap-2">

                            <form method="POST" action="{{ route('admin.pedidos.status', $pedido->id) }}">
                                @csrf

                                <select name="status"
                                        class="text-xs bg-gray-800 border border-gray-600 text-white rounded px-2 py-1">

                                    <option value="pendiente">Pendiente</option>
                                    <option value="cocina">En cocina</option>
                                    <option value="listo">Listo</option>
                                </select>

                                <button class="bg-blue-600 hover:bg-blue-700 text-white px-3 py-1 text-xs rounded">
                                    OK
                                </button>
                            </form>

                            <form method="POST" action="{{ route('admin.pedidos.destroy', $pedido->id) }}">
                                @csrf
                                @method('DELETE')

                                <button class="bg-red-600 hover:bg-red-700 text-white px-3 py-1 text-xs rounded">
                                    X
                                </button>
                            </form>

                        </td>

                    </tr>

                @empty

                    <tr>
                        <td colspan="9" class="text-center p-6 text-gray-400">
                            No hay pedidos aún
                        </td>
                    </tr>

                @endforelse

            </tbody>

        </table>

        </div>

    </div>

</div>

<!-- JS TIEMPO -->
<script>
function updateTimers() {
    const now = Math.floor(Date.now() / 1000);

    document.querySelectorAll('[data-created]').forEach(el => {

        const created = parseInt(el.dataset.created);
        const diff = now - created;

        const min = Math.floor(diff / 60);
        const sec = diff % 60;

        const timer = el.querySelector('.timer');
        const urgent = el.querySelector('.urgent');

        timer.textContent =
            String(min).padStart(2, '0') + ':' + String(sec).padStart(2, '0');

        if (diff >= 1200) {
            urgent.classList.remove('hidden');
        }
    });
}

setInterval(updateTimers, 1000);
updateTimers();
</script>

</x-app-layout>