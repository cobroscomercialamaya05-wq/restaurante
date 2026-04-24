<x-app-layout>

<div class="bg-[#0b0b0b] min-h-screen text-white px-6 md:px-20 py-10">

    <h1 class="text-3xl font-bold text-yellow-400 mb-6">
        Subir imágenes de eventos
    </h1>

    <form action="{{ route('eventos.store') }}" method="POST" enctype="multipart/form-data"
          class="bg-white/5 p-6 rounded-2xl border border-white/10">

        @csrf

        <!-- CATEGORÍA -->
        <label class="block mb-2 text-white/70">Categoría</label>
        <select name="categoria"
                class="w-full p-3 bg-black/40 border border-white/10 rounded-lg mb-4">

            <option value="salones">Salones</option>
            <option value="aire_libre">Aire libre</option>
            <option value="pool_party">Pool Party</option>
            <option value="celebraciones">Celebraciones</option>

        </select>

        <!-- IMÁGENES -->
        <label class="block mb-2 text-white/70">Imágenes</label>
        <input type="file" name="imagenes[]" multiple
               class="w-full p-3 bg-black/40 border border-white/10 rounded-lg mb-6">

        <button class="bg-yellow-500 hover:bg-yellow-600 text-black font-bold px-6 py-3 rounded-xl">
            Guardar imágenes
        </button>

    </form>

</div>

</x-app-layout>