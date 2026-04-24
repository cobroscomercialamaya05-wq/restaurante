<x-app-layout>

<div x-data="{ categoria: 1, openModal: false, imagenZoom: null }" class="bg-[#0b0b0b] min-h-screen text-white">

<!-- 🔥 HERO PREMIUM -->
<section class="relative h-[90vh] flex items-center overflow-hidden">

    <img src="/img/portada del menu.png"
         class="absolute inset-0 w-full h-full object-cover scale-100 object-[center_60%]"
         alt="Portada">

    <div class="absolute inset-0 bg-gradient-to-r from-black/80 via-black/60 to-black/40"></div>

    <div class="relative z-10 px-6 md:px-20 max-w-3xl">

        <span class="inline-block bg-yellow-500 text-black text-xs px-4 py-1 rounded-full tracking-widest font-bold">
            RESTAURANTE PREMIUM
        </span>

        <h1 class="text-4xl md:text-6xl font-extrabold leading-tight mt-5">
            Experiencia gastronómica de
            <span class="text-yellow-400">alto nivel</span>
        </h1>

        <p class="mt-6 text-white/70 text-lg">
            Carnes premium, mariscos frescos y recetas exclusivas creadas para los paladares más exigentes.
        </p>

        <div class="mt-8 flex gap-4">
            <a href="#menu"
               class="bg-yellow-500 hover:bg-yellow-600 text-black px-6 py-3 rounded-full font-semibold transition">
                Ver Menú
            </a>

            <a href="#contacto"
               class="border border-white/30 px-6 py-3 rounded-full hover:bg-white/10 transition">
                Reservar
            </a>
        </div>

    </div>
</section>




<!-- 🎥 EXPERIENCIA EN VIDEO (MENÚ) -->
<section class="bg-[#0b0b0b] py-20 px-6 md:px-20">

    <div class="max-w-7xl mx-auto grid md:grid-cols-2 gap-12 items-center">

        <!-- TEXTO -->
        <div class="text-white text-center md:text-left">

            <span class="text-yellow-400 tracking-widest text-sm uppercase">
                Platos que hablan por sí solos
            </span>

            <h2 class="text-3xl md:text-5xl font-extrabold mt-4 leading-tight">
                Experiencia real <br>
                <span class="text-yellow-400">en cada bocado</span>
            </h2>

            <div class="w-20 h-1 bg-yellow-500 mt-6 mb-6 mx-auto md:mx-0"></div>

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
                    id="videoMenu"
                    autoplay
                    muted
                    loop
                    playsinline
                    preload="auto"
                    class="w-full h-[500px] object-cover"
                    poster="/img/video-instalaciones-poster.jpg"
                >
                    <source src="/img/videomenu.mp4" type="video/mp4">
                </video>

                <!-- BOTÓN SONIDO -->
                <button onclick="toggleSound('videoMenu', this)"
                        class="absolute bottom-4 right-4 bg-black/70 text-white px-4 py-2 rounded-full text-sm backdrop-blur hover:bg-black transition">

                    🔊 Activar sonido
                </button>

            </div>

        </div>

    </div>

</section>




<section x-data="slider()" x-init="start()" class="bg-[#0b0b0b] py-24 px-6 md:px-20 text-white">

    <div class="max-w-7xl mx-auto grid md:grid-cols-2 gap-12 items-center">

        <!-- 🖼️ IZQUIERDA (SLIDER) -->
        <div class="relative overflow-hidden rounded-3xl shadow-2xl h-[500px]">

            <template x-for="(slide, index) in slides" :key="index">
                <div x-show="current === index"
                     x-transition:enter="transition ease-out duration-700"
                     x-transition:enter-start="opacity-0 scale-105"
                     x-transition:enter-end="opacity-100 scale-100"
                     x-transition:leave="transition ease-in duration-500"
                     x-transition:leave-start="opacity-100"
                     x-transition:leave-end="opacity-0"
                     class="absolute inset-0 flex items-center justify-center bg-black">

                    <!-- Imagen completa -->
                    <img :src="slide.img"
                         class="h-full object-contain">

                </div>
            </template>

            <!-- BOTONES -->
            <button @click="prev()"
                    class="absolute left-4 top-1/2 -translate-y-1/2 bg-black/60 px-4 py-2 rounded-full hover:bg-black">
                ◀
            </button>

            <button @click="next()"
                    class="absolute right-4 top-1/2 -translate-y-1/2 bg-black/60 px-4 py-2 rounded-full hover:bg-black">
                ▶
            </button>

        </div>

        <!-- 📝 DERECHA (INFO) -->
        <div class="flex flex-col justify-center h-full text-center md:text-left">

            <span class="text-yellow-400 tracking-widest text-sm uppercase">
                Nuestro menú
            </span>

            <h2 class="text-3xl md:text-5xl font-extrabold mt-4 leading-tight">
                Sabores que <span class="text-yellow-400">enamoran</span>
            </h2>

            <div class="w-20 h-1 bg-yellow-500 mt-6 mb-6 mx-auto md:mx-0"></div>

            <p class="text-white/60 text-lg leading-relaxed">
                Descubre nuestros platos más destacados en una experiencia visual dinámica.
            </p>

            <!-- TEXTO DINÁMICO DEL SLIDE -->
            <div class="mt-8">
                <h3 class="text-xl font-bold" x-text="slides[current].title"></h3>
                <p class="text-white/70 mt-2" x-text="slides[current].desc"></p>
            </div>

            <!-- DOTS -->
            <div class="flex gap-2 mt-6 justify-center md:justify-start">
                <template x-for="(slide, index) in slides" :key="index">
                    <div @click="go(index)"
                         :class="current === index ? 'bg-yellow-400 w-6' : 'bg-white/30 w-3'"
                         class="h-3 rounded-full cursor-pointer transition-all">
                    </div>
                </template>
            </div>

        </div>

    </div>

</section>



<!-- 🔥 ADMIN -->
@auth
@if(Auth::user()->email === 'admin@thealazangriller.com')

<div class="px-6 md:px-20 mt-10 flex justify-end">
    <button @click="openModal = true"
        class="bg-green-500 hover:bg-green-600 text-white px-6 py-2 rounded-full font-semibold shadow-lg">
        + Nuevo producto
    </button>
</div>

@endif
@endauth



<!-- 🔥 CATEGORÍAS PREMIUM -->
<section id="menu" class="px-6 md:px-20 mt-10">

    <div class="flex gap-3 overflow-x-auto pb-4">

        @php
        $cats = [
            ['id'=>1,'icon'=>'🍳','name'=>'Desayunos'],
            ['id'=>2,'icon'=>'🍗','name'=>'Almuerzos'],
            ['id'=>3,'icon'=>'🍰','name'=>'Postres'],
            ['id'=>4,'icon'=>'🥤','name'=>'Bebidas'],
            ['id'=>5,'icon'=>'🦐','name'=>'Mariscos'],
        ];
        @endphp

        @foreach($cats as $c)

        <button
            @click="categoria={{$c['id']}}"
            :class="categoria=={{$c['id']}} 
                ? 'bg-yellow-500 text-black shadow-lg' 
                : 'bg-white/10 text-white hover:bg-white/20'"
            class="px-6 py-2 rounded-full font-semibold transition whitespace-nowrap backdrop-blur-md">

            {{ $c['icon'] }} {{ $c['name'] }}

        </button>

        @endforeach

    </div>
</section>



<!-- 🔥 PRODUCTOS PREMIUM -->
<section class="px-6 md:px-20 mt-10 pb-20">

    <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-8">

        @foreach($productos as $producto)

        <div
            x-show="categoria == {{ $producto->categoria_id }}"
            x-transition
            class="bg-white/5 backdrop-blur-xl border border-white/10 rounded-2xl overflow-hidden hover:scale-[1.03] transition shadow-xl">

            <!-- Imagen -->
            <div class="h-44 overflow-hidden relative">

<img 
    @click="imagenZoom = '{{ asset($producto->imagen ?? 'img/portadapw.jpeg') }}'"
    src="{{ asset($producto->imagen ?? 'img/portadapw.jpeg') }}"
    class="w-full h-full object-cover hover:scale-110 transition duration-500 cursor-zoom-in">


                <div class="absolute top-3 right-3 bg-black/70 text-yellow-400 text-xs px-3 py-1 rounded-full">
                    ${{ $producto->precio }}
                </div>

            </div>

            <!-- Info -->
            <div class="p-4">

                <h3 class="font-bold text-lg text-white">
                    {{ $producto->nombre }}
                </h3>

                <p class="text-xs text-white/60 mt-1">
                    {{ $producto->descripcion }}
                </p>

<div class="flex justify-between items-center mt-4">

    <span class="text-yellow-400 font-bold">
        ${{ $producto->precio }}
    </span>

    <div class="flex gap-2 items-center">

        <!-- AGREGAR -->
        <button
            class="bg-yellow-500 hover:bg-yellow-600 text-black px-4 py-1.5 rounded-full text-xs font-bold transition">
            + Agregar
        </button>

        <!-- 🧨 ELIMINAR (SOLO ADMIN) -->
        @auth
        @if(Auth::user()->email === 'admin@thealazangriller.com')

            <form method="POST"
                  action="{{ route('productos.destroy', $producto->id) }}"
                  onsubmit="return confirm('¿Eliminar este producto?')">

                @csrf
                @method('DELETE')

                <button type="submit"
                        class="bg-red-600 hover:bg-red-700 text-white px-3 py-1.5 rounded-full text-xs font-bold transition">
                    Eliminar
                </button>

            </form>

        @endif
        @endauth

    </div>

</div>

            </div>

        </div>

        @endforeach

    </div>

</section>

<!-- 🔥 MODAL PREMIUM -->
<div x-show="openModal"
     class="fixed inset-0 bg-black/70 flex items-center justify-center z-50">

    <div @click.away="openModal = false"
         class="bg-[#111] border border-white/10 w-full max-w-md p-6 rounded-2xl shadow-2xl text-white">

        <div class="flex justify-between items-center mb-5">
            <h2 class="text-xl font-bold">Nuevo producto</h2>
            <button @click="openModal = false" class="text-xl">✕</button>
        </div>

        <form method="POST" action="{{ route('productos.store') }}" enctype="multipart/form-data"
              class="space-y-4">

            @csrf

            <input type="text" name="nombre" placeholder="Nombre"
                   class="w-full bg-white/5 border border-white/10 p-3 rounded-lg text-white">

            <input type="text" name="precio" placeholder="Precio"
                   class="w-full bg-white/5 border border-white/10 p-3 rounded-lg text-white">

            <textarea name="descripcion" placeholder="Descripción"
                      class="w-full bg-white/5 border border-white/10 p-3 rounded-lg text-white"></textarea>

            <input type="file" name="imagen"
                   class="w-full bg-white/5 border border-white/10 p-3 rounded-lg">

            <select name="categoria_id"
                    class="w-full bg-white/5 border border-white/10 p-3 rounded-lg">

                <option value="1">🍳 Desayunos</option>
                <option value="2">🍗 Almuerzos</option>
                <option value="3">🍰 Postres</option>
                <option value="4">🥤 Bebidas</option>
                <option value="5">🦐 Mariscos</option>

            </select>


            
            <button type="submit"
                    class="w-full bg-yellow-500 hover:bg-yellow-600 text-black py-3 rounded-xl font-bold">
                Guardar producto
            </button>

        </form>

    </div>

</div>
<!-- 🔥 ZOOM IMAGEN FULLSCREEN -->
<div 
    x-show="imagenZoom"
    x-transition
    class="fixed inset-0 bg-black/90 flex items-center justify-center z-50"
>

    <!-- cerrar -->
    <button 
        @click="imagenZoom = null"
        class="absolute top-5 right-5 text-white text-3xl font-bold"
    >
        ✕
    </button>

    <!-- imagen -->
    <img 
        :src="imagenZoom"
        class="max-h-[90vh] max-w-[90vw] rounded-xl shadow-2xl"
    >

</div>
</div>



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



function slider() {
    return {
        current: 0,
        interval: null,

        slides: [

            {
                img: '/img/menuslider2.jpeg',
                title: 'Cenas',
                desc: 'Momentos únicos por la noche'
            },
            {
                img: '/img/menuslider3.jpeg',
                title: 'Postres & Bebidas',
                desc: 'El toque final perfecto'
            }, // 👈 ESTA COMA FALTABA

            {
                img: '/img/menuslider4.jpeg',
                title: 'Especialidades',
                desc: 'Sabores exclusivos'
            }, // 👈 ESTA TAMBIÉN

            {
                img: '/img/menuslider5.jpeg',
                title: 'Parrilla',
                desc: 'Cortes premium'
            }, // 👈 ESTA TAMBIÉN

            {
                img: '/img/menuslider6.jpeg',
                title: 'Bebidas',
                desc: 'Refrescantes opciones'
            }
        ],

        start() {
            this.interval = setInterval(() => this.next(), 4000);
        },

        next() {
            this.current = (this.current + 1) % this.slides.length;
        },

        prev() {
            this.current = (this.current - 1 + this.slides.length) % this.slides.length;
        },

        go(index) {
            this.current = index;
        }
    }
}


</script>


</x-app-layout>