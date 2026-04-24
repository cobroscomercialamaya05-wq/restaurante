<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'The Alazan Griller') }}</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        /* 🔥 MICRO ANIMACIONES PREMIUM */
        .fade-in {
            animation: fadeIn .8s ease-out;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .glass {
            background: rgba(0,0,0,.6);
            backdrop-filter: blur(14px);
        }
    </style>
</head>

<body class="bg-black text-white overflow-x-hidden">

@include('layouts.navigation')

<!-- 🔥 CONTENIDO -->
<main class="min-h-screen fade-in">
    @hasSection('content')
        @yield('content')
    @else
        {{ $slot ?? '' }}
    @endif
</main>

<!-- 🛒 FLOAT BUTTON (DERECHA) -->
<div class="fixed bottom-6 right-4 md:right-6 z-[999]">

    <a href="{{ route('cart.index') }}"
       class="relative flex items-center gap-2 px-6 py-3 rounded-full
              bg-gradient-to-r from-yellow-400 via-orange-500 to-red-500
              text-black font-bold shadow-2xl
              hover:scale-110 hover:shadow-yellow-500/40
              transition-all duration-300">

        🛒 Pedido

        @if(session('cart'))
            <span class="absolute -top-2 -right-2 bg-black text-white text-xs px-2 py-1 rounded-full border border-yellow-400">
                {{ count(session('cart')) }}
            </span>
        @endif

    </a>

</div>

<!-- 📲 REDES SOCIALES FLOAT (IZQUIERDA) -->
<div class="fixed bottom-6 left-4 md:left-6 z-[999] flex flex-col gap-3 items-center">

    <!-- WHATSAPP -->
<a href="https://api.whatsapp.com/send?phone=50369578713&text=Hola%2C%20me%20interesa%20información"
   target="_blank"
   rel="noopener noreferrer"
   class="hover:scale-110 transition duration-300">

    <img src="/img/whatsapp1.png"
         class="w-14 h-14 drop-shadow-2xl"
         alt="WhatsApp">

</a>

<!-- FACEBOOK -->
<a href="https://www.facebook.com/TheAlazanGriller"
   target="_blank"
   rel="noopener noreferrer"
   class="hover:scale-110 transition duration-300">

    <img src="/img/facebook.png"
         class="w-14 h-14 object-cover drop-shadow-xl"
         alt="Facebook">

</a>

    <!-- INSTAGRAM -->
    <a href="https://www.instagram.com/alazan_griller" target="_blank"
       class="hover:scale-110 transition duration-300">
        <img src="/img/instagram.png"
             class="w-14 h-14 object-cover drop-shadow-xl"
             alt="Instagram">
    </a>

</div>

<!-- 📜 SCRIPT WHATSAPP -->


<!-- ================= FOOTER ================= -->
<footer class="mt-28 border-t border-white/10 bg-gradient-to-b from-black via-[#0b0b0b] to-black">

    <div class="max-w-7xl mx-auto px-6 md:px-10 py-16 grid md:grid-cols-4 gap-12">

        <!-- BRAND -->
        <div>
            <h3 class="text-2xl font-bold tracking-wider">
                The <span class="text-yellow-400">Alazan</span> Griller
            </h3>

            <p class="text-white/50 mt-4 text-sm leading-relaxed">
                Experiencia gastronómica premium con carnes seleccionadas,
                fuego auténtico y sabor inolvidable.
            </p>
        </div>

        <!-- HORARIOS -->
        <div>
            <h4 class="text-yellow-400 font-semibold mb-4">Horarios</h4>

            <div class="text-white/60 text-sm space-y-2">
                <p><span class="text-white">Lun - Jue</span><br>7:00 AM – 8:00 PM</p>
                <p><span class="text-white">Vie - Dom</span><br>7:00 AM – 9:00 PM</p>
            </div>
        </div>

        <!-- CONTACTO -->
        <div>
            <h4 class="text-yellow-400 font-semibold mb-4">Contacto</h4>

            <ul class="text-white/60 text-sm space-y-2">
                <li>📍 La Libertad Oeste, El Salvador</li>
                <li>📞 +503 6957-8713</li>
                <li>✉️ amayafuturorestaurante@gmail.com</li>
            </ul>
        </div>

        <!-- REDES -->
        <div>
            <h4 class="text-yellow-400 font-semibold mb-4">Síguenos</h4>

            <div class="flex gap-4 text-white/60">
                <a class="hover:text-yellow-400 transition">Facebook</a>
                <a class="hover:text-yellow-400 transition">Instagram</a>
                <a class="hover:text-yellow-400 transition">WhatsApp</a>
            </div>

            <div class="mt-6 text-xs text-white/30">
                Calidad · Experiencia · Sabor
            </div>
        </div>

    </div>

    <!-- COPYRIGHT -->
    <div class="border-t border-white/10 py-5 text-center text-white/30 text-xs">
        © 2026 The Alazan Griller — All Rights Reserved
    </div>

</footer>

</body>
</html>