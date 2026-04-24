<x-app-layout>

<div class="bg-[#0b0b0b] min-h-screen text-white">

<!-- ================= HERO EVENTOS ================= -->
<section class="relative h-[90vh] flex items-center overflow-hidden">

    <img src="/img/eventos1.jpeg"
         class="absolute inset-0 w-full h-full object-cover scale-105"
         alt="Eventos">

    <div class="absolute inset-0 bg-gradient-to-r from-black/80 via-black/60 to-black/40"></div>

    <div class="relative z-10 px-6 md:px-20 max-w-3xl">

        <span class="inline-block bg-yellow-500 text-black text-xs px-4 py-1 rounded-full tracking-widest font-bold">
            EVENTOS & CELEBRACIONES
        </span>

        <h1 class="text-4xl md:text-6xl font-extrabold leading-tight mt-5">
            Momentos que merecen ser<br>
            <span class="text-yellow-400">inolvidables</span>
        </h1>

        <p class="mt-6 text-white/70 text-lg">
            Cumpleaños, eventos empresariales y celebraciones privadas en un ambiente exclusivo.
        </p>

    </div>

</section>




<!-- 🎥 EXPERIENCIA EN VIDEO (EVENTOS / INSTALACIONES) -->
<section class="bg-[#0b0b0b] py-20 px-6 md:px-20">

    <div class="max-w-7xl mx-auto grid md:grid-cols-2 gap-12 items-center">

        <!-- TEXTO -->
        <div class="text-white text-center md:text-left">

            <span class="text-yellow-400 tracking-widest text-sm uppercase">
                Conoce nuestras instalaciones
            </span>

            <h2 class="text-3xl md:text-5xl font-extrabold mt-4 leading-tight">
                Espacios que elevan <br>
                <span class="text-yellow-400">tu experiencia</span>
            </h2>

            <div class="w-20 h-1 bg-yellow-500 mt-6 mb-6 mx-auto md:mx-0"></div>

            <p class="text-white/70 text-lg leading-relaxed">
                Ambientes pensados para disfrutar con comodidad,
                buena compañía y el mejor sabor a la parrilla.
            </p>

        </div>

        <!-- VIDEO -->
        <div class="relative group">

            <!-- Glow -->
            <div class="absolute -inset-2 bg-yellow-500/20 blur-xl opacity-0 group-hover:opacity-100 transition"></div>

            <div class="relative rounded-3xl overflow-hidden border border-white/10 shadow-2xl">

                <video
                    id="videoInstalaciones"
                    autoplay
                    muted
                    loop
                    playsinline
                    preload="auto"
                    class="w-full h-[500px] object-cover"
                    poster="/img/video-instalaciones-poster.jpg"
                >
                    <source src="/img/video2.mp4" type="video/mp4">
                </video>

                <!-- BOTÓN SONIDO -->
                <button onclick="toggleSound('videoInstalaciones', this)"
                        class="absolute bottom-4 right-4 bg-black/70 text-white px-4 py-2 rounded-full text-sm backdrop-blur hover:bg-black transition">

                    🔊 Activar sonido
                </button>

            </div>

        </div>

    </div>

</section>








<!-- 🔥 BOTÓN ADMIN SOLO VISIBLE PARA ADMIN -->
@auth
@if(Auth::user()->email === 'admin@thealazangriller.com')

<div class="px-6 md:px-20 mt-8 flex justify-end">

    <a href="{{ route('eventos.create') }}"
       class="bg-green-500 hover:bg-green-600 text-black font-bold px-6 py-3 rounded-full shadow-lg transition flex items-center gap-2">

        ➕ Agregar eventos

    </a>

</div>

@endif
@endauth


<!-- ================= SECCIONES DINÁMICAS ================= -->
@php
$categorias = [
    'salones' => 'Salones',
    'aire_libre' => 'Aire libre',
    'pool_party' => 'Pool Party',
    'celebraciones' => 'Celebraciones',
];
@endphp

@foreach($categorias as $key => $titulo)

@php
    $path = public_path("img/eve/$key");
    $imagenes = File::exists($path) ? File::files($path) : [];
@endphp

<section class="px-6 md:px-20 py-16">

    <!-- TITULO -->
    <div class="mb-10 text-center md:text-left">
        <span class="text-yellow-400 font-bold uppercase text-sm">
            {{ $titulo }}
        </span>

        <h2 class="text-3xl font-bold mt-2">
            {{ $titulo }}
        </h2>

        <p class="text-white/60 mt-2">
            Experiencias diseñadas para cada tipo de evento.
        </p>
    </div>

    <!-- GALERÍA -->
    <div class="grid grid-cols-2 md:grid-cols-4 gap-4">

        @foreach($imagenes as $img)

            <img src="{{ asset('img/eve/'.$key.'/'.basename($img)) }}"
                 class="rounded-xl h-40 w-full object-cover hover:scale-105 transition duration-300 shadow-lg">

        @endforeach

    </div>

</section>

@endforeach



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
</script>

</x-app-layout>