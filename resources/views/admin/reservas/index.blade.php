<x-app-layout>

<div class="max-w-7xl mx-auto p-6 text-white">

    <h1 class="text-2xl font-bold mb-6 text-white">
        📅 Panel de Reservas - The Alazan Griller
    </h1>

    <!-- MENSAJES -->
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



    <!-- CONTENEDOR -->
    <div class="bg-gray-900 border border-gray-700 shadow-2xl rounded-xl overflow-hidden">

        <div class="overflow-x-auto">

        <table class="w-full text-sm text-gray-100">

            <!-- HEADER -->
            <thead class="bg-gray-800 text-gray-200 uppercase text-xs tracking-wider">
                <tr>
                    <th class="p-3 text-left">ID</th>
                    <th class="p-3 text-left">Nombre</th>
                    <th class="p-3 text-left">DUI</th>
                    <th class="p-3 text-left">Teléfono</th>
                    <th class="p-3 text-left">Email</th>
                    <th class="p-3 text-left">Fecha</th>
                    <th class="p-3 text-left">Hora</th>
                    <th class="p-3 text-left">Comentario</th>
                    <th class="p-3 text-left">Estado</th>
                    <th class="p-3 text-left">Creado</th>
                </tr>
            </thead>

            <tbody class="divide-y divide-gray-800">

            @forelse ($reservas as $reserva)

                <tr class="hover:bg-gray-800 transition">

                    <td class="p-3 font-bold text-gray-300">
                        #{{ $reserva->id }}
                    </td>

                    <td class="p-3 font-semibold text-white">
                        {{ $reserva->nombre }}
                    </td>

                    <td class="p-3 text-gray-300">
                        {{ $reserva->dui }}
                    </td>

<td class="p-3 text-blue-400 font-medium">
    <a href="https://wa.me/503{{ preg_replace('/[^0-9]/', '', $reserva->telefono) }}" 
       target="_blank"
       class="hover:underline text-green-400">
        {{ $reserva->telefono }}
    </a>
</td>

                    <td class="p-3 text-gray-300">
                        {{ $reserva->email }}
                    </td>

                    <td class="p-3 text-yellow-400 font-medium">
                        {{ \Carbon\Carbon::parse($reserva->fecha)->format('d/m/Y') }}
                    </td>

                    <td class="p-3 text-gray-300">
                        {{ \Carbon\Carbon::parse($reserva->hora_inicio)->format('h:i A') }}
                        -
                        {{ \Carbon\Carbon::parse($reserva->hora_fin)->format('h:i A') }}
                    </td>

                    <td class="p-3 text-gray-300 max-w-xs truncate">
                        {{ $reserva->comentario }}
                    </td>

                    <!-- ESTADO -->
                    <td class="p-3 space-y-2">

                        @if($reserva->estado == 'pendiente')
                            <span class="px-3 py-1 bg-yellow-500 text-black rounded-full text-xs font-bold">
                                Pendiente
                            </span>

                        @elseif($reserva->estado == 'confirmada')
                            <span class="px-3 py-1 bg-green-500 text-black rounded-full text-xs font-bold">
                                Confirmada
                            </span>

                        @else
                            <span class="px-3 py-1 bg-red-500 text-black rounded-full text-xs font-bold">
                                Cancelada
                            </span>
                        @endif

                        <!-- ACCIONES -->
                        <form method="POST" action="{{ route('reservas.status', $reserva->id) }}" class="flex gap-1 mt-2">
                            @csrf

                            <select name="estado"
                                class="text-xs bg-gray-800 border border-gray-600 text-white rounded px-2 py-1">

                                <option value="pendiente">Pendiente</option>
                                <option value="confirmada">Confirmada</option>
                                <option value="cancelada">Cancelada</option>

                            </select>

                            <button class="bg-blue-600 hover:bg-blue-700 text-white px-2 py-1 text-xs rounded">
                                OK
                            </button>
                        </form>

                        <form method="POST" action="{{ route('reservas.destroy', $reserva->id) }}">
                            @csrf
                            @method('DELETE')

                            <button class="bg-red-600 hover:bg-red-700 text-white px-2 py-1 text-xs rounded mt-1">
                                X
                            </button>
                        </form>

                    </td>

                    <td class="p-3 text-gray-400">
                        {{ $reserva->created_at->timezone('America/El_Salvador')->format('d/m h:i A') }}
                    </td>

                </tr>

            @empty

                <tr>
                    <td colspan="10" class="text-center p-6 text-gray-400">
                        No hay reservas aún
                    </td>
                </tr>

            @endforelse

            </tbody>

        </table>

        </div>

    </div>

</div>

</x-app-layout>