<x-app-layout>

<div class="p-6">

    <h1 class="text-3xl font-bold mb-6 text-center">
        👨‍🍳 Pantalla de Cocina
    </h1>

    <div id="orders" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">

        @foreach($orders as $order)

        <div class="bg-white shadow rounded-xl p-4 border-l-4 border-yellow-500">

            <h2 class="font-bold text-lg">
                {{ $order->producto }}
            </h2>

            <p class="text-sm text-gray-600">
                Cliente: {{ $order->nombre }}
            </p>

            <p class="text-sm text-gray-600">
                Tel: {{ $order->telefono }}
            </p>

            <p class="mt-2 font-bold text-green-600">
                ${{ $order->total }}
            </p>

            <!-- BOTÓN LISTO -->
            <form method="POST" action="/admin/pedidos/{{ $order->id }}/status">
                @csrf
                <input type="hidden" name="status" value="listo">

                <button class="mt-3 w-full bg-black text-white py-2 rounded">
                    Marcar como LISTO
                </button>
            </form>

        </div>

        @endforeach

    </div>
</div>

<script>
setInterval(() => {
    fetch(window.location.href)
        .then(res => res.text())
        .then(html => {
            let parser = new DOMParser();
            let doc = parser.parseFromString(html, 'text/html');
            document.getElementById('orders').innerHTML =
                doc.getElementById('orders').innerHTML;
        });
}, 5000); // 🔥 cada 5 segundos
</script>

</x-app-layout>