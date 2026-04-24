<nav x-data="{ open: false }"
     class="bg-white border-b shadow-sm sticky top-0 z-50">

    <div class="w-full px-6 md:px-12 py-3 flex justify-between items-center">

        <!-- ================= LOGO ================= -->
        <a href="{{ route('home') }}" class="flex items-center gap-2">

            <img src="{{ asset('img/logo.jpeg') }}"
                 alt="The Alazan Griller"
                 class="h-12 w-auto object-contain">

            <div class="leading-tight">
                <span class="block text-orange-600 font-bold text-xs tracking-widest">
                    The
                </span>

                <span class="block text-gray-900 font-extrabold text-lg md:text-xl">
                    Alazan Griller
                </span>
            </div>

        </a>

        <!-- ================= MENÚ DESKTOP ================= -->
        <div class="flex flex-wrap md:flex space-x-6 text-sm font-medium">

            @php
                $link = "text-gray-800 hover:text-orange-500 transition";
                $active = "text-orange-500 font-bold";
            @endphp

            <a href="{{ route('home') }}"
               class="{{ request()->routeIs('home') ? $active : $link }}">
                Inicio
            </a>

            <a href="{{ route('menu') }}"
               class="{{ request()->routeIs('menu') ? $active : $link }}">
                Menú
            </a>

            <a href="{{ route('eventos.index') }}"
               class="{{ request()->routeIs('eventos*') ? $active : $link }}">
                Eventos
            </a>

            <a href="{{ route('nosotros') }}"
               class="{{ request()->routeIs('nosotros') ? $active : $link }}">
                ¿Quiénes somos?
            </a>

            <a href="{{ route('contacto') }}"
               class="{{ request()->routeIs('contacto') ? $active : $link }}">
                Contacto
            </a>

            <a href="{{ route('corporativos') }}"
               class="{{ request()->routeIs('corporativos') ? $active : $link }}">
                Corporativos
            </a>

            <!-- ADMIN -->
@auth
    @if(Auth::user()->role === 'admin')

        <a href="/admin/pedidos" class="text-red-500 font-bold">
            Pedidos
        </a>

        <a href="{{ route('dashboard') }}" class="text-orange-600 font-bold">
            Dashboard
        </a>

<a href="{{ route('reservas.index') }}" class="text-green-700 hover:text-green-500 font-semibold transition">
    Reservas
</a>

    @endif
@endauth

        </div>

        <!-- ================= USER ================= -->
        <div class="hidden md:flex items-center relative" x-data="{ userOpen: false }">

            @auth
                <button @click="userOpen = !userOpen"
                        class="text-sm font-semibold text-gray-800 hover:text-orange-500 flex items-center gap-1">
                    {{ Auth::user()->name }} ⌄
                </button>

                <div x-show="userOpen"
                     x-transition
                     @click.outside="userOpen = false"
                     class="absolute right-0 mt-10 w-44 bg-white shadow-xl rounded-xl border p-2 z-50">

                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit"
                                class="w-full text-left px-3 py-2 rounded-lg hover:bg-red-100 text-red-600">
                            🚪 Cerrar sesión
                        </button>
                    </form>

                </div>

            @else
                <a href="{{ route('login') }}"
                   class="text-sm text-gray-700 hover:text-orange-500 mr-3">
                    Login
                </a>

                <a href="{{ route('register') }}"
                   class="bg-orange-500 text-white px-4 py-2 rounded-full text-sm hover:bg-orange-600 transition">
                    Registrarse
                </a>
            @endauth

        </div>

        <!-- ================= MOBILE BUTTON ================= -->
        <div class="md:hidden">
            <button @click="open = true" class="text-2xl text-gray-800">☰</button>
        </div>

    </div>

    <!-- ================= OVERLAY ================= -->
    <div x-show="open"
         x-transition.opacity
         class="fixed inset-0 bg-black/40 z-40"
         @click="open = false">
    </div>

<!-- ================= MOBILE MENU ================= -->
<div x-show="open"
     x-transition:enter="transition transform duration-300"
     x-transition:enter-start="translate-x-full"
     x-transition:enter-end="translate-x-0"
     x-transition:leave="transition transform duration-300"
     x-transition:leave-start="translate-x-0"
     x-transition:leave-end="translate-x-full"
     class="fixed top-0 right-0 w-[85%] max-w-sm h-full bg-white z-50 shadow-xl p-6 overflow-y-auto">

    <!-- HEADER -->
    <div class="flex justify-between items-center mb-6">
        <h2 class="font-bold text-lg">Menú</h2>
        <button @click="open = false" class="text-2xl">✕</button>
    </div>

    <!-- LINKS -->
    <div class="space-y-4 text-base font-medium text-gray-800">

        <a href="{{ route('home') }}" @click="open=false"
           class="block py-3 border-b border-gray-200">
            Inicio
        </a>

        <a href="{{ route('menu') }}" @click="open=false"
           class="block py-3 border-b border-gray-200">
            Menú
        </a>

        <a href="{{ route('eventos.index') }}" @click="open=false"
           class="block py-3 border-b border-gray-200">
            Eventos
        </a>

        <a href="{{ route('nosotros') }}" @click="open=false"
           class="block py-3 border-b border-gray-200">
            ¿Quiénes somos?
        </a>

        <a href="{{ route('contacto') }}" @click="open=false"
           class="block py-3 border-b border-gray-200">
            Contacto
        </a>

        <a href="{{ route('corporativos') }}" @click="open=false"
           class="block py-3 border-b border-gray-200">
            Corporativos
        </a>

        <hr class="my-4">

        <!-- ADMIN -->
@auth
    @if(Auth::user()->role === 'admin')

        <a href="/admin/pedidos" class="block text-red-500 font-bold py-2">
            Pedidos
        </a>

        <a href="{{ route('dashboard') }}" class="block text-orange-600 font-bold py-2">
            Dashboard
        </a>

        <a href="{{ route('reservas.index') }}" class="block text-green-500 font-bold py-2">
            Reservas
        </a>

    @endif
@endauth

        <hr class="my-4">

        <!-- USER -->
        @auth
            <div class="font-semibold">
                {{ Auth::user()->name }}
            </div>

            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button class="text-red-500 mt-2">
                    Cerrar sesión
                </button>
            </form>
        @else
            <a href="{{ route('login') }}" class="block text-orange-500 font-semibold">
                Login
            </a>

            <a href="{{ route('register') }}"
               class="block bg-orange-500 text-white px-4 py-3 rounded-full text-center mt-2">
                Registrarse
            </a>
        @endauth

    </div>

</div>
</nav>