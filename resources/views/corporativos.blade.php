<x-app-layout>

<div class="bg-[#0b0b0b] text-white min-h-screen">

    <!-- 🔥 HERO CORPORATIVOS -->
    <section class="relative h-[90vh] flex items-center overflow-hidden">

        <img src="/img/coorporativo.jpeg"
             class="absolute inset-0 w-full h-full object-cover scale-105"
             alt="Corporativos">

        <div class="absolute inset-0 bg-gradient-to-r from-black/80 via-black/60 to-black/40"></div>

        <div class="relative z-10 px-6 md:px-20 max-w-3xl">

            <span class="inline-block bg-yellow-500 text-black text-xs px-4 py-1 rounded-full tracking-widest font-bold">
                EVENTOS CORPORATIVOS
            </span>

            <h1 class="text-4xl md:text-6xl font-extrabold leading-tight mt-5">
                Experiencias empresariales<br>
                <span class="text-yellow-400">con sabor premium</span>
            </h1>

            <p class="mt-6 text-white/70 text-lg">
                Espacios ideales, gastronomía premium y atención personalizada
                para reuniones, capacitaciones y eventos corporativos.
            </p>

            <div class="mt-8 flex gap-4">

<a href="{{ route('ver.propuesta') }}"
   target="_blank"
   class="bg-yellow-500 hover:bg-yellow-600 text-black px-6 py-3 rounded-full font-semibold transition">
    Ver propuesta
</a>

                <a href="{{ route('contacto') }}"
                   class="border border-white/30 px-6 py-3 rounded-full hover:bg-white/10 transition">
                    Cotizar evento
                </a>

            </div>

        </div>

    </section>

    <!-- 🔥 NUESTRA PROPUESTA -->
    <section id="propuesta" class="px-6 md:px-20 py-20 bg-gradient-to-b from-[#0b0b0b] to-black">

    <div class="text-center max-w-3xl mx-auto mb-16">

        <span class="text-yellow-400 text-sm tracking-[0.3em] uppercase">
            Nuestra Propuesta
        </span>

        <h2 class="text-3xl md:text-5xl font-extrabold mt-4 leading-tight">
            Eventos corporativos <br>
            <span class="text-yellow-400">a otro nivel</span>
        </h2>

        <p class="text-white/60 mt-6 text-lg">
            Creamos experiencias empresariales completas combinando
            gastronomía, espacios elegantes y servicio de alto nivel.
        </p>

    </div>

    <div class="grid md:grid-cols-3 gap-10">

<!-- Gastronomía -->
<div class="group relative bg-white/5 backdrop-blur-xl border border-white/10 rounded-3xl overflow-hidden transition duration-500 hover:-translate-y-2 hover:shadow-2xl hover:border-yellow-400/30">

    <!-- IMAGENES (FADE) -->
    <div class="relative h-56 w-full overflow-hidden">

        <!-- IMG 1 -->
        <img src="/img/gastronomia1.jpeg"
             class="absolute inset-0 w-full h-full object-cover object-center opacity-0 animate-fade1"
             alt="Gastronomía 1">

        <!-- IMG 2 -->
        <img src="/img/gastronomia2.jpeg"
             class="absolute inset-0 w-full h-full object-cover object-center opacity-0 animate-fade2"
             alt="Gastronomía 2">

        <!-- IMG 3 -->
        <img src="/img/gastronomia3.jpeg"
             class="absolute inset-0 w-full h-full object-cover object-center opacity-0 animate-fade3"
             alt="Gastronomía 3">

        <!-- OVERLAY -->
        <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/30 to-transparent"></div>

        <!-- TÍTULO -->
        <div class="absolute bottom-4 left-5 right-5">
            <h3 class="text-2xl font-bold text-white drop-shadow-lg">
                Gastronomía
            </h3>
        </div>

    </div>

    <!-- CONTENIDO -->
    <div class="p-6 pt-5">
        <p class="text-white/70 leading-relaxed text-sm">
            Menús diseñados con el auténtico sabor del grill,
            adaptados a cada tipo de evento para sorprender a tus invitados.
        </p>
    </div>

</div>



<!-- Espacios -->
<div class="group relative bg-white/5 backdrop-blur-xl border border-white/10 rounded-3xl overflow-hidden transition duration-500 hover:-translate-y-2 hover:shadow-2xl hover:border-yellow-400/30">

    <!-- IMAGEN -->
    <div class="relative h-64 w-full overflow-hidden">

        <img src="/img/espacios.jpeg"
             alt="Espacios"
             class="w-full h-full object-cover object-[center_30%] transition duration-700 ease-out group-hover:scale-105">

        <!-- OVERLAY OSCURO -->
        <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/30 to-transparent"></div>

        <!-- BRILLO SUTIL -->
        <div class="absolute inset-0 opacity-0 group-hover:opacity-100 transition duration-500 bg-white/10"></div>

        <!-- TÍTULO SOBRE IMAGEN -->
        <div class="absolute bottom-4 left-5 right-5">
            <h3 class="text-2xl font-bold text-white drop-shadow-lg">
                Espacios
            </h3>
        </div>

    </div>

    <!-- CONTENIDO -->
    <div class="p-6 pt-5">

        <p class="text-white/70 leading-relaxed text-sm">
            Salones climatizados con montaje personalizado ideales
            para reuniones, capacitaciones y presentaciones.
        </p>

    </div>

</div>


<!-- Servicio -->
<div class="group relative bg-white/5 backdrop-blur-xl border border-white/10 rounded-3xl overflow-hidden transition duration-500 hover:-translate-y-2 hover:shadow-2xl hover:border-yellow-400/30">

    <!-- IMAGEN -->
    <div class="relative h-64 w-full overflow-hidden">

        <img src="/img/atencion.jpeg"
             alt="Servicio"
             class="w-full h-full object-cover object-[center_30%] transition duration-700 ease-out group-hover:scale-105">

        <!-- OVERLAY OSCURO -->
        <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/30 to-transparent"></div>

        <!-- BRILLO SUTIL -->
        <div class="absolute inset-0 opacity-0 group-hover:opacity-100 transition duration-500 bg-white/10"></div>

        <!-- TÍTULO SOBRE IMAGEN -->
        <div class="absolute bottom-4 left-5 right-5">
            <h3 class="text-2xl font-bold text-white drop-shadow-lg">
                Servicio
            </h3>
        </div>

    </div>

    <!-- CONTENIDO -->
    <div class="p-6 pt-5">

        <p class="text-white/70 leading-relaxed text-sm">
            Atención profesional con planificación detallada
            y acompañamiento completo durante todo el evento.
        </p>

    </div>

</div>

</section>


<style>
@keyframes fade {
    0% { opacity: 0; }
    10% { opacity: 1; }
    30% { opacity: 1; }
    40% { opacity: 0; }
    100% { opacity: 0; }
}

/* Cada imagen entra en distinto tiempo */
.animate-fade1 {
    animation: fade 12s infinite;
}

.animate-fade2 {
    animation: fade 12s infinite;
    animation-delay: 4s;
}

.animate-fade3 {
    animation: fade 12s infinite;
    animation-delay: 8s;
}
</style>

</x-app-layout>