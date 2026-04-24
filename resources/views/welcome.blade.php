<x-app-layout>

    <!-- HERO PRO PREMIUM -->
    <section class="relative h-screen flex items-center overflow-hidden">

        <!-- Imagen + overlay con gradiente -->
        <div class="absolute inset-0">
            <img src="/img/portadapw1.jpeg"
                 class="w-full h-full object-cover scale-105 animate-[zoom_20s_ease-in-out_infinite]"
                 alt="Restaurante">

            <!-- Gradiente elegante -->
            <div class="absolute inset-0 bg-gradient-to-r from-black/60 via-black/40 to-transparent"></div>
        </div>

        <!-- Contenido -->
        <div class="relative z-10 w-full max-w-7xl mx-auto px-6 flex justify-start">
            <div class="max-w-xl text-left animate-fade-in-up">

                <!-- Etiqueta -->
                <span class="bg-yellow-500 text-black px-4 py-1 rounded-full text-sm font-semibold shadow-lg">
                    Parrilla • Sabor • Tradición
                </span>

                <!-- Título -->
<h1 class="text-4xl md:text-5xl lg:text-6xl font-bold text-white mt-6 leading-snug tracking-tight">
    Carnes que conquistan <br>
    <span class="text-yellow-400">desde el primer bocado</span>
</h1>

                <!-- Línea decorativa -->
                <div class="w-20 h-1 bg-yellow-500 mt-6 mb-6"></div>

                <!-- Texto -->
                <p class="text-gray-200 text-lg leading-relaxed">
                    En The Alazan Griller elevamos tu experiencia parrillera con
                    ingredientes frescos, cortes premium y un ambiente exclusivo.
                </p>

                <!-- Botones -->
                <div class="mt-10 flex gap-4">

                    <a href="{{ route('menu') }}"
                       class="bg-yellow-500 text-black px-8 py-3 font-bold rounded shadow-lg hover:bg-yellow-400 hover:scale-105 transition duration-300">
                        VER MENÚ
                    </a>

<a href="javascript:void(0)"
   class="border border-white text-white px-8 py-3 rounded hover:bg-white hover:text-black hover:scale-105 transition duration-300">
    RESERVAR
</a>

                </div>

            </div>
        </div>

    </section>


<!-- 🎥 EXPERIENCIA EN VIDEO -->
<section class="bg-black py-20 px-6 md:px-16">

    <div class="max-w-7xl mx-auto grid md:grid-cols-2 gap-12 items-center">

        <!-- TEXTO -->
        <div class="text-white">

            <span class="text-yellow-400 tracking-widest text-sm uppercase">
                Experiencia Real
            </span>

            <h2 class="text-3xl md:text-5xl font-extrabold mt-4 leading-tight">
                Platos que hablan <br>
                <span class="text-yellow-400">por sí solos</span>
            </h2>

            <div class="w-20 h-1 bg-yellow-500 mt-6 mb-6"></div>

            <p class="text-white/70 text-lg leading-relaxed">
                Carnes seleccionadas, técnica parrillera y sabores auténticos
                que convierten cada visita en una experiencia inolvidable.
            </p>

        </div>

        <!-- VIDEO -->
        <div class="relative group">

            <!-- Glow -->
            <div class="absolute -inset-2 bg-yellow-500/20 blur-xl opacity-0 group-hover:opacity-100 transition"></div>

            <div class="relative rounded-3xl overflow-hidden border border-white/10 shadow-2xl">

                <video
                    id="video1"
                    autoplay
                    muted
                    loop
                    playsinline
                    class="w-full h-[500px] object-cover"
                    poster="/img/video-instalaciones-poster.jpg"
                >
                    <source src="/img/video4.mp4" type="video/mp4">
                </video>

                <!-- BOTÓN SONIDO -->
                <button onclick="toggleSound('video1', this)"
                        class="absolute bottom-4 right-4 bg-black/70 text-white px-4 py-2 rounded-full text-sm backdrop-blur hover:bg-black transition">

                    🔊 Activar sonido
                </button>

            </div>

        </div>

    </div>

</section>


<!-- ================= MENÚ PRO ================= -->
<section id="menu" class="bg-gray-100 py-24 px-6 md:px-16 overflow-hidden">

    <div class="max-w-7xl mx-auto">

        <!-- HEADER -->
        <div class="text-center max-w-3xl mx-auto reveal">

            <span class="text-yellow-500 tracking-widest text-sm uppercase font-semibold">
                Nuestro menú
            </span>

            <h2 class="text-3xl md:text-5xl font-extrabold mt-4 text-gray-900 leading-tight">
                Sabores para <span class="text-yellow-500">cada momento</span>
            </h2>

            <div class="w-20 h-1 bg-yellow-500 mx-auto mt-6 mb-6"></div>

            <p class="text-gray-600 text-lg leading-relaxed">
                Una propuesta gastronómica que reúne desayunos, almuerzos y cenas,
                con postres y bebidas pensados para completar la experiencia.
            </p>

        </div>

        <!-- GRID IMÁGENES -->
        <div class="grid md:grid-cols-2 lg:grid-cols-4 gap-6 mt-16">

            <!-- CARD 1 -->
            <div class="group relative overflow-hidden rounded-2xl shadow-xl reveal cursor-pointer"
                 onclick="openModal('/img/menudesayuno1.jpeg')">

                <img src="/img/menudesayuno1.jpeg"
                     class="w-full h-72 object-cover transform group-hover:scale-110 transition duration-700">

                <div class="absolute inset-0 bg-black/40 opacity-0 group-hover:opacity-100 transition"></div>

                <div class="absolute bottom-4 left-4 text-white opacity-0 group-hover:opacity-100 transition">
                    <h3 class="font-bold text-lg">Desayunos</h3>
                </div>
            </div>

            <!-- CARD 2 -->
            <div class="group relative overflow-hidden rounded-2xl shadow-xl reveal cursor-pointer"
                 onclick="openModal('/img/menudesayuno2.jpeg')">

                <img src="/img/menudesayuno2.jpeg"
                     class="w-full h-72 object-cover transform group-hover:scale-110 transition duration-700">

                <div class="absolute inset-0 bg-black/40 opacity-0 group-hover:opacity-100 transition"></div>

                <div class="absolute bottom-4 left-4 text-white opacity-0 group-hover:opacity-100 transition">
                    <h3 class="font-bold text-lg">Almuerzos</h3>
                </div>
            </div>

            <!-- CARD 3 -->
            <div class="group relative overflow-hidden rounded-2xl shadow-xl reveal cursor-pointer"
                 onclick="openModal('/img/menudesayuno3.jpeg')">

                <img src="/img/menudesayuno3.jpeg"
                     class="w-full h-72 object-cover transform group-hover:scale-110 transition duration-700">

                <div class="absolute inset-0 bg-black/40 opacity-0 group-hover:opacity-100 transition"></div>

                <div class="absolute bottom-4 left-4 text-white opacity-0 group-hover:opacity-100 transition">
                    <h3 class="font-bold text-lg">Cenas</h3>
                </div>
            </div>

            <!-- CARD 4 -->
            <div class="group relative overflow-hidden rounded-2xl shadow-xl reveal cursor-pointer"
                 onclick="openModal('/img/menudesayuno4.jpeg')">

                <img src="/img/menudesayuno4.jpeg"
                     class="w-full h-72 object-cover transform group-hover:scale-110 transition duration-700">

                <div class="absolute inset-0 bg-black/40 opacity-0 group-hover:opacity-100 transition"></div>

                <div class="absolute bottom-4 left-4 text-white opacity-0 group-hover:opacity-100 transition">
                    <h3 class="font-bold text-lg">Postres & Bebidas</h3>
                </div>
            </div>

        </div>

        <!-- CTA -->
        <div class="text-center mt-16 reveal">
            <a href="{{ route('menu') }}"
               class="bg-yellow-500 text-black px-10 py-3 font-bold rounded shadow-lg hover:bg-yellow-400 hover:scale-105 transition duration-300">
                Ver Menú Completo
            </a>
        </div>

    </div>

</section>

<!-- ================= MODAL IMAGEN ================= -->
<div id="imageModal"
     class="fixed inset-0 bg-black/90 flex items-center justify-center z-50 hidden">

    <img id="modalImage"
         class="max-w-5xl w-full max-h-[90vh] object-contain rounded-xl shadow-2xl transition duration-300">

    <button onclick="closeModal()"
            class="absolute top-6 right-6 text-white text-3xl font-bold hover:text-yellow-400">
        ✕
    </button>

</div>



<!-- ================= GALERÍA PRO ================= -->
<section class="bg-black py-24 px-6 md:px-16 overflow-hidden">

    <div class="max-w-7xl mx-auto">

        <!-- HEADER -->
        <div class="text-center max-w-3xl mx-auto reveal">

            <span class="text-yellow-400 tracking-widest text-sm uppercase font-semibold">
                Instalaciones
            </span>

            <h2 class="text-3xl md:text-5xl font-extrabold mt-4 text-white leading-tight">
                Un espacio diseñado para <span class="text-yellow-400">disfrutar</span>
            </h2>

            <div class="w-20 h-1 bg-yellow-500 mx-auto mt-6 mb-6"></div>

            <p class="text-white/70 text-lg leading-relaxed">
                Cada espacio está diseñado para brindar comodidad, estilo
                y una experiencia acogedora en cada visita.
            </p>

        </div>

        <!-- GRID GALERÍA -->
        <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6 mt-16">

            <!-- IMG 1 -->
            <div class="group relative overflow-hidden rounded-2xl shadow-xl cursor-pointer reveal"
                 onclick="openModal('/img/restaurante1.jpeg')">

                <img src="/img/restaurante1.jpeg"
                     class="w-full h-80 object-cover transform group-hover:scale-110 transition duration-700">

                <div class="absolute inset-0 bg-black/40 opacity-0 group-hover:opacity-100 transition"></div>
            </div>

            <!-- IMG 2 -->
            <div class="group relative overflow-hidden rounded-2xl shadow-xl cursor-pointer reveal"
                 onclick="openModal('/img/restaurante2.jpeg')">

                <img src="/img/restaurante2.jpeg"
                     class="w-full h-80 object-cover transform group-hover:scale-110 transition duration-700">

                <div class="absolute inset-0 bg-black/40 opacity-0 group-hover:opacity-100 transition"></div>
            </div>

            <!-- IMG 3 -->
            <div class="group relative overflow-hidden rounded-2xl shadow-xl cursor-pointer reveal"
                 onclick="openModal('/img/restaurante3.jpeg')">

                <img src="/img/restaurante3.jpeg"
                     class="w-full h-80 object-cover transform group-hover:scale-110 transition duration-700">

                <div class="absolute inset-0 bg-black/40 opacity-0 group-hover:opacity-100 transition"></div>
            </div>

            <!-- IMG 4 -->
            <div class="group relative overflow-hidden rounded-2xl shadow-xl cursor-pointer reveal"
                 onclick="openModal('/img/restaurante4.jpeg')">

                <img src="/img/restaurante4.jpeg"
                     class="w-full h-80 object-cover transform group-hover:scale-110 transition duration-700">

                <div class="absolute inset-0 bg-black/40 opacity-0 group-hover:opacity-100 transition"></div>
            </div>

            <!-- IMG 5 -->
            <div class="group relative overflow-hidden rounded-2xl shadow-xl cursor-pointer reveal"
                 onclick="openModal('/img/restaurante5.jpeg')">

                <img src="/img/restaurante5.jpeg"
                     class="w-full h-80 object-cover transform group-hover:scale-110 transition duration-700">

                <div class="absolute inset-0 bg-black/40 opacity-0 group-hover:opacity-100 transition"></div>
            </div>

            <!-- IMG 6 -->
            <div class="group relative overflow-hidden rounded-2xl shadow-xl cursor-pointer reveal"
                 onclick="openModal('/img/restaurante6.jpeg')">

                <img src="/img/restaurante6.jpeg"
                     class="w-full h-80 object-cover transform group-hover:scale-110 transition duration-700">

                <div class="absolute inset-0 bg-black/40 opacity-0 group-hover:opacity-100 transition"></div>
            </div>

        </div>

    </div>

</section>




<!-- ================= EVENTOS ================= -->
<section class="bg-black py-24 px-6 md:px-16 overflow-hidden">

    <div class="max-w-7xl mx-auto">

        <!-- HEADER -->
        <div class="text-center max-w-3xl mx-auto reveal">

            <span class="text-yellow-400 tracking-widest text-sm uppercase font-semibold">
                Eventos especiales
            </span>

            <h2 class="text-3xl md:text-5xl font-extrabold mt-4 text-white leading-tight">
                Celebraciones que se viven <span class="text-yellow-400">a lo grande</span>
            </h2>

            <div class="w-20 h-1 bg-yellow-500 mx-auto mt-6 mb-6"></div>

            <p class="text-white/70 text-lg leading-relaxed">
                Cumpleaños, eventos corporativos y reuniones familiares en un ambiente pensado
                para disfrutar, compartir y celebrar alrededor de la mejor parrilla.
            </p>

        </div>

        <!-- EVENTO -->
        <div class="mt-16 grid md:grid-cols-2 gap-12 items-center">

            <!-- TEXTO -->
            <div class="text-center md:text-left reveal">

                <span class="text-yellow-400 tracking-widest text-sm uppercase">
                    Celebra con nosotros
                </span>

                <h3 class="text-3xl md:text-4xl font-bold text-white mt-4">
                    Momentos inolvidables
                </h3>

                <p class="text-white/70 mt-6 leading-relaxed text-lg">
                    Creamos experiencias únicas para cada ocasión especial, con atención personalizada,
                    ambiente elegante y la mejor parrilla de la casa.
                </p>

            </div>

            <!-- VIDEO -->
            <div class="relative group reveal">

                <!-- Glow -->
                <div class="absolute -inset-2 bg-yellow-500/20 blur-2xl opacity-0 group-hover:opacity-100 transition"></div>

                <div class="relative rounded-3xl overflow-hidden border border-white/10 shadow-2xl">

 <video
    id="video-evento"
    autoplay
    muted
    loop
    playsinline
    preload="auto"
    class="w-full h-[520px] object-contain bg-black"
    poster="/img/eve/cumpleanos-poster.jpg"
>
    <source src="/img/videocumpleaños.mp4" type="video/mp4">
</video>

                    <!-- BOTÓN SONIDO -->
                    <button onclick="toggleSound('video-evento', this)"
                            class="absolute bottom-4 right-4 bg-black/70 text-white px-4 py-2 rounded-full text-sm backdrop-blur hover:bg-black transition">

                        🔊 Activar sonido
                    </button>

                </div>

            </div>

        </div>

    </div>

</section>



<!-- ================= EVENTOS PRO ================= -->
<section class="bg-gray-100 py-24 px-6 md:px-16 overflow-hidden">

    <div class="max-w-7xl mx-auto">

        <!-- HEADER -->
        <div class="text-center max-w-3xl mx-auto reveal">

            <span class="text-yellow-500 tracking-widest text-sm uppercase font-semibold">
                Nuestros eventos
            </span>

            <h2 class="text-3xl md:text-5xl font-extrabold mt-4 text-gray-900 leading-tight">
                El lugar ideal para <span class="text-yellow-500">celebrar</span>
            </h2>

            <div class="w-20 h-1 bg-yellow-500 mx-auto mt-6 mb-6"></div>

            <p class="text-gray-600 text-lg leading-relaxed">
                El lugar ideal para celebrar ocasiones especiales,
                rodeado de buena comida, excelente atención
                y un ambiente que lo hace único.
            </p>

        </div>

        <!-- GRID EVENTOS -->
        <div class="grid md:grid-cols-3 gap-8 mt-16">

            <!-- CORPORATIVOS -->
            <div class="group relative overflow-hidden rounded-2xl shadow-xl cursor-pointer reveal">

                <img src="/img/corporativos1.jpeg"
                     class="w-full h-96 object-cover transform group-hover:scale-110 transition duration-700">

                <div class="absolute inset-0 bg-black/40 group-hover:bg-black/60 transition"></div>

                <div class="absolute bottom-6 left-6 text-white">
                    <h3 class="text-xl font-bold">Eventos Corporativos</h3>
                    <p class="text-white/80 text-sm mt-1">
                        Espacios elegantes para reuniones y equipos
                    </p>
                </div>

            </div>

            <!-- FAMILIARES -->
            <div class="group relative overflow-hidden rounded-2xl shadow-xl cursor-pointer reveal">

                <img src="/img/familiar.jpeg"
                     class="w-full h-96 object-cover transform group-hover:scale-110 transition duration-700">

                <div class="absolute inset-0 bg-black/40 group-hover:bg-black/60 transition"></div>

                <div class="absolute bottom-6 left-6 text-white">
                    <h3 class="text-xl font-bold">Reuniones Familiares</h3>
                    <p class="text-white/80 text-sm mt-1">
                        Momentos únicos alrededor de la parrilla
                    </p>
                </div>

            </div>

            <!-- POOL PARTIES -->
            <div class="group relative overflow-hidden rounded-2xl shadow-xl cursor-pointer reveal">

                <img src="/img/piscina.jpeg"
                     class="w-full h-96 object-cover transform group-hover:scale-110 transition duration-700">

                <div class="absolute inset-0 bg-black/40 group-hover:bg-black/60 transition"></div>

                <div class="absolute bottom-6 left-6 text-white">
                    <h3 class="text-xl font-bold">Pool Parties</h3>
                    <p class="text-white/80 text-sm mt-1">
                        Música, piscina y parrilla en un solo lugar
                    </p>
                </div>

            </div>

        </div>

    </div>

</section>




<script>
function toggleSound(videoId, btn) {
    const video = document.getElementById(videoId);

    video.muted = !video.muted;

    if (video.muted) {
        btn.innerText = "🔊 Activar sonido";
    } else {
        btn.innerText = "🔇 Quitar sonido";
    }
}


function openModal(src) {
    const modal = document.getElementById('imageModal');
    const img = document.getElementById('modalImage');

    img.src = src;
    modal.classList.remove('hidden');
}

function closeModal() {
    document.getElementById('imageModal').classList.add('hidden');
}

// cerrar al hacer click fuera
document.getElementById('imageModal').addEventListener('click', function(e) {
    if (e.target.id === 'imageModal') {
        closeModal();
    }
});


</script>

</x-app-layout>