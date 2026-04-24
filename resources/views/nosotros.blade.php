<x-app-layout>

<div class="bg-[#0b0b0b] min-h-screen text-white">

    <!-- 🔥 HERO QUIÉNES SOMOS -->
    <section class="relative h-[90vh] flex items-center overflow-hidden">

        <img src="/img/quienes somos2.jpeg"
             class="absolute inset-0 w-full h-full object-cover scale-105"
             alt="Quiénes Somos">

        <div class="absolute inset-0 bg-gradient-to-r from-black/80 via-black/60 to-black/40"></div>

        <div class="relative z-10 px-6 md:px-20 max-w-3xl">

            <span class="inline-block bg-yellow-500 text-black text-xs px-4 py-1 rounded-full tracking-widest font-bold">
                ¿QUIÉNES SOMOS?
            </span>

            <h1 class="text-4xl md:text-6xl font-extrabold leading-tight mt-5">
                Pasión por la parrilla<br>
                <span class="text-yellow-400">y el sabor auténtico</span>
            </h1>

            <p class="mt-6 text-white/70 text-lg">
                Creamos experiencias gastronómicas que combinan tradición, calidad
                y el verdadero espíritu del grill.
            </p>

            <div class="mt-8 flex gap-4">
                <a href="#about"
                   class="bg-yellow-500 hover:bg-yellow-600 text-black px-6 py-3 rounded-full font-semibold transition">
                    Conócenos
                </a>

                <a href="{{ route('menu') }}"
                   class="border border-white/30 px-6 py-3 rounded-full hover:bg-white/10 transition">
                    Ver Menú
                </a>
            </div>

        </div>
    </section>

<!-- 🔥 HISTORIA -->
<section id="about" class="px-6 md:px-20 py-24 relative">

    <!-- FONDO SUTIL -->
    <div class="absolute inset-0 bg-gradient-to-b from-transparent via-white/5 to-transparent pointer-events-none"></div>

    <div class="relative max-w-6xl mx-auto grid md:grid-cols-2 gap-12 items-center">

        <!-- TEXTO -->
        <div>

            <span class="text-yellow-400 text-sm tracking-[0.3em] uppercase">
                Nuestra Historia
            </span>

            <h2 class="text-3xl md:text-5xl font-extrabold mt-4 leading-tight">
                Un sueño que se convirtió<br>
                <span class="text-yellow-400">en sabor</span>
            </h2>

            <div class="w-16 h-[2px] bg-yellow-400 mt-6 mb-6"></div>

            <p class="text-white/70 leading-relaxed text-lg">
                The Alazan Griller nació para personas de buen gusto que desean compartir
                momentos especiales en un ambiente de confort y calidez.
            </p>

            <p class="text-white/60 leading-relaxed mt-4">
                Creamos experiencias gastronómicas únicas con platillos cuidadosamente
                preparados que deleitan el paladar con el auténtico sabor del grill.
            </p>

        </div>

        <!-- IMAGEN -->
        <div class="relative group">

            <img src="/img/portadapw.jpeg"
                 alt="Nuestra Historia"
                 class="rounded-3xl w-full h-[400px] object-cover transition duration-700 group-hover:scale-105">

            <!-- OVERLAY -->
            <div class="absolute inset-0 rounded-3xl bg-gradient-to-t from-black/60 via-transparent to-transparent"></div>

            <!-- BORDE SUTIL -->
            <div class="absolute inset-0 rounded-3xl border border-white/10"></div>

        </div>

    </div>

</section>



<!-- 🔥 CARDS -->
<div class="grid md:grid-cols-3 gap-8">

    <!-- MISIÓN -->
    <div class="group relative bg-white/5 backdrop-blur-xl border border-white/10 p-8 rounded-3xl overflow-hidden transition duration-500 hover:-translate-y-2 hover:shadow-2xl hover:border-yellow-400/30">

        <!-- LÍNEA SUPERIOR -->
        <div class="absolute top-0 left-0 w-0 h-[3px] bg-yellow-400 transition-all duration-500 group-hover:w-full"></div>

        <h3 class="text-2xl font-bold text-yellow-400 mb-4">
            Misión
        </h3>

        <p class="text-white/70 leading-relaxed text-sm">
            Brindar experiencias gastronómicas de alto nivel, combinando el auténtico
            sabor del grill con un servicio cálido y personalizado.
        </p>

    </div>

    <!-- VISIÓN -->
    <div class="group relative bg-white/5 backdrop-blur-xl border border-white/10 p-8 rounded-3xl overflow-hidden transition duration-500 hover:-translate-y-2 hover:shadow-2xl hover:border-yellow-400/30">

        <div class="absolute top-0 left-0 w-0 h-[3px] bg-yellow-400 transition-all duration-500 group-hover:w-full"></div>

        <h3 class="text-2xl font-bold text-yellow-400 mb-4">
            Visión
        </h3>

        <p class="text-white/70 leading-relaxed text-sm">
            Ser el restaurante de parrilla de referencia en El Salvador,
            reconocido por su excelencia culinaria, ambiente y atención.
        </p>

    </div>

    <!-- VALORES -->
    <div class="group relative bg-white/5 backdrop-blur-xl border border-white/10 p-8 rounded-3xl overflow-hidden transition duration-500 hover:-translate-y-2 hover:shadow-2xl hover:border-yellow-400/30">

        <div class="absolute top-0 left-0 w-0 h-[3px] bg-yellow-400 transition-all duration-500 group-hover:w-full"></div>

        <h3 class="text-2xl font-bold text-yellow-400 mb-4">
            Valores
        </h3>

        <p class="text-white/70 leading-relaxed text-sm">
            Fe como guía, respeto como base, responsabilidad como compromiso.
            Trabajamos con honestidad, perseverancia y pasión.
        </p>

    </div>

</div>





</x-app-layout>