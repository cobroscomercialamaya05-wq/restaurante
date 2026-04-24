<x-app-layout>

<div class="max-w-2xl mx-auto py-10">

    <div class="text-center mb-6">
        <h1 class="text-3xl font-bold">Finalizar Pedido</h1>
        <p class="text-gray-500 text-sm mt-1">Completa tus datos para confirmar la orden</p>
    </div>

    <form action="/menu" method="POST" class="bg-white p-6 rounded-2xl shadow-md border border-gray-100 space-y-4">

        @csrf

        <!-- PRODUCTO -->
        <div>
            <label class="text-sm font-medium">Producto</label>
            <input type="text" name="producto"
                   value="{{ request('producto') }}"
                   class="w-full mt-1 rounded-xl border-gray-200 focus:border-black focus:ring-black">
        </div>

        <!-- PRECIO -->
        <div>
            <label class="text-sm font-medium">Precio</label>
            <input type="text" name="precio"
                   value="{{ request('precio') }}"
                   class="w-full mt-1 rounded-xl border-gray-200 focus:border-black focus:ring-black">
        </div>

        <!-- NOMBRE -->
        <div>
            <label class="text-sm font-medium">Nombre</label>
            <input type="text" name="nombre" required
                   class="w-full mt-1 rounded-xl border-gray-200 focus:border-black focus:ring-black">
        </div>

        <!-- DUI -->
        <div>
            <label class="text-sm font-medium">DUI</label>
            <input type="text" name="dui" required
                   class="w-full mt-1 rounded-xl border-gray-200 focus:border-black focus:ring-black">
        </div>

        <!-- TELÉFONO -->
        <div>
            <label class="text-sm font-medium">Teléfono</label>
            <input type="text" name="telefono" required
                   class="w-full mt-1 rounded-xl border-gray-200 focus:border-black focus:ring-black">
        </div>

        <!-- BOTÓN -->
        <button type="submit"
                class="w-full bg-black text-white py-3 rounded-xl hover:bg-gray-800 transition">
            Confirmar Pedido
        </button>

    </form>

</div>

</x-app-layout>