<x-app-layout>

<div class="min-h-screen bg-gray-50 flex items-center justify-center p-6">

    <div class="w-full max-w-2xl bg-white shadow-xl rounded-2xl p-8 border border-gray-100">

        <!-- HEADER -->
        <div class="mb-6 text-center">
            <h1 class="text-3xl font-bold text-gray-900">
                ➕ Nuevo Producto
            </h1>
            <p class="text-gray-500 text-sm mt-1">
                Agrega un nuevo platillo al menú
            </p>
        </div>

        <!-- FORM -->
        <form method="POST"
              action="{{ route('productos.store') }}"
              enctype="multipart/form-data"
              class="space-y-5">

            @csrf

            <!-- NOMBRE -->
            <div>
                <label class="text-sm font-semibold text-gray-700">Nombre del producto</label>
                <input type="text" name="nombre"
                    class="w-full mt-1 border-gray-300 rounded-xl shadow-sm focus:ring-2 focus:ring-black focus:border-black p-3"
                    placeholder="Ej: Hamburguesa especial">
            </div>

            <!-- DESCRIPCIÓN -->
            <div>
                <label class="text-sm font-semibold text-gray-700">Descripción</label>
                <textarea name="descripcion" rows="3"
                    class="w-full mt-1 border-gray-300 rounded-xl shadow-sm focus:ring-2 focus:ring-black focus:border-black p-3"
                    placeholder="Describe el producto..."></textarea>
            </div>

            <!-- PRECIO -->
            <div>
                <label class="text-sm font-semibold text-gray-700">Precio ($)</label>
                <input type="number" step="0.01" name="precio"
                    class="w-full mt-1 border-gray-300 rounded-xl shadow-sm focus:ring-2 focus:ring-black focus:border-black p-3"
                    placeholder="0.00">
            </div>

            <!-- IMAGEN -->
            <div>
                <label class="text-sm font-semibold text-gray-700">Imagen del producto</label>

                <input type="file" name="imagen"
                    class="w-full mt-1 border border-gray-300 rounded-xl p-3 bg-gray-50 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:bg-black file:text-white hover:file:bg-gray-800">

                <p class="text-xs text-gray-400 mt-1">
                    JPG, PNG recomendados (máx 2MB)
                </p>
            </div>

            <!-- BOTÓN -->
            <button type="submit"
                class="w-full bg-black text-white py-3 rounded-xl font-semibold hover:bg-gray-800 active:scale-95 transition">

                💾 Guardar Producto
            </button>

        </form>

    </div>

</div>

</x-app-layout>