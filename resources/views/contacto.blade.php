<x-app-layout>

<div class="bg-[#0b0b0b] min-h-screen text-white">

<!-- 🔥 HERO CONTACTO -->
<section class="relative h-[90vh] flex items-center overflow-hidden">

    <img src="/img/eventos2.jpeg"
         class="absolute inset-0 w-full h-full object-cover scale-105"
         alt="Contacto">

    <div class="absolute inset-0 bg-gradient-to-r from-black/80 via-black/60 to-black/40"></div>

    <div class="relative z-10 px-6 md:px-20 max-w-3xl">

        <span class="inline-block bg-yellow-500 text-black text-xs px-4 py-1 rounded-full tracking-widest font-bold">
            CONTACTO & RESERVAS
        </span>

        <h1 class="text-4xl md:text-6xl font-extrabold leading-tight mt-5">
            Reserva tu experiencia<br>
            <span class="text-yellow-400">en The Alazán Griller</span>
        </h1>

        <p class="mt-6 text-white/70 text-lg">
            Completa el formulario y se guardará en el sistema.
        </p>

    </div>
</section>

<!-- 🔥 SECCIÓN CONTACTO -->
<section class="px-6 md:px-20 py-20">

    <div class="grid md:grid-cols-2 gap-10">

        <!-- 📍 INFO -->
        <div class="space-y-6">

            <div class="bg-white/5 border border-white/10 p-6 rounded-2xl">
                <h2 class="text-yellow-400 font-bold text-xl mb-4">Información</h2>

                <ul class="space-y-2 text-white/70">
                    <li>📍 La Libertad Oeste, El Salvador</li>
                    <li>📞 +503 6957-8713</li>
                    <li>✉️ amayafuturorestaurante@gmail.com</li>
                </ul>
            </div>

            <!-- MAPA -->
            <div class="bg-white/5 border border-white/10 p-4 rounded-2xl">

                <iframe
                    src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3875.123456789!2d-89.223456!3d13.6923456"
                    class="w-full h-64 rounded-xl"
                    style="border:0;"
                    loading="lazy">
                </iframe>

                <a href="https://maps.google.com/?daddr=13.6923456,-89.223456"
                   target="_blank"
                   class="block mt-4 bg-yellow-500 text-black text-center py-3 rounded-lg font-bold hover:bg-yellow-400">
                    📍 Cómo llegar
                </a>

            </div>

        </div>

        <!-- 📲 FORMULARIO -->
        <div class="bg-white/5 border border-white/10 p-6 rounded-2xl">

            <h2 class="text-xl font-bold text-yellow-400 mb-2">
                Reserva o contáctanos
            </h2>

            <p class="text-white/60 text-sm mb-6">
                Completa el formulario y se guardará en la base de datos
            </p>

            <!-- 🔥 MENSAJES -->
            @if(session('success'))
                <div class="bg-green-500 text-black font-bold p-3 rounded-lg mb-4">
                    {{ session('success') }}
                </div>
            @endif

            @if(session('error'))
                <div class="bg-red-500 text-white font-bold p-3 rounded-lg mb-4">
                    {{ session('error') }}
                </div>
            @endif

            <!-- 🔥 FORMULARIO -->
            <form method="POST" action="{{ route('reservas.store') }}" class="space-y-4">
                @csrf

                <input type="text" name="nombre" placeholder="Nombre completo"
                    class="w-full p-3 bg-black/40 border border-white/10 rounded-lg text-white" required>

                <input type="text" name="dui" placeholder="DUI"
                    class="w-full p-3 bg-black/40 border border-white/10 rounded-lg text-white">

                <input type="tel" name="telefono" placeholder="Teléfono"
                    class="w-full p-3 bg-black/40 border border-white/10 rounded-lg text-white" required>

                <input type="email" name="email" placeholder="Correo"
                    class="w-full p-3 bg-black/40 border border-white/10 rounded-lg text-white">

                <div class="grid grid-cols-3 gap-2">

                    <input type="date" name="fecha"
                        class="p-3 bg-black/40 border border-white/10 rounded-lg text-white" required>

                    <input type="time" name="hora_inicio"
                        class="p-3 bg-black/40 border border-white/10 rounded-lg text-white" required>

                    <input type="time" name="hora_fin"
                        class="p-3 bg-black/40 border border-white/10 rounded-lg text-white" required>

                </div>

                <textarea name="comentario" rows="4" placeholder="Comentario"
                    class="w-full p-3 bg-black/40 border border-white/10 rounded-lg text-white"></textarea>

                <!-- BOTÓN -->
                <button type="submit"
                    class="w-full bg-yellow-500 hover:bg-yellow-600 text-black font-bold py-3 rounded-lg">
                    📅 Realizar reservación
                </button>

            </form>

        </div>

    </div>

</section>

</div>

</x-app-layout>