<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Reserva;

class ReservaController extends Controller
{
    public function index()
    {
        if (!auth()->check() || auth()->user()->email !== 'admin@thealazangriller.com') {
            abort(403, 'No autorizado');
        }

        $reservas = Reserva::latest()->get();

        return view('admin.reservas.index', compact('reservas'));
    }

public function store(Request $request)
{
    $request->validate([
        'nombre' => 'required',
        'telefono' => 'required',
        'fecha' => 'required|date',
        'hora_inicio' => 'required',
        'hora_fin' => 'required',
    ]);

    // 🔥 VALIDAR HORARIO INVÁLIDO
    if ($request->hora_inicio >= $request->hora_fin) {
        return back()->with('error', '❌ La hora de inicio debe ser menor a la hora de fin');
    }

    // 🔥 VALIDAR CHOQUE DE RESERVAS
    $existe = \App\Models\Reserva::where('fecha', $request->fecha)
        ->where(function ($q) use ($request) {
            $q->where('hora_inicio', '<', $request->hora_fin)
              ->where('hora_fin', '>', $request->hora_inicio);
        })
        ->exists();

    if ($existe) {
        return back()->with('error', '❌ Esa fecha y hora ya están reservadas');
    }

    // 🔥 GUARDAR
    \App\Models\Reserva::create([
        'nombre' => $request->nombre,
        'dui' => $request->dui,
        'telefono' => $request->telefono,
        'email' => $request->email,
        'fecha' => $request->fecha,
        'hora_inicio' => $request->hora_inicio,
        'hora_fin' => $request->hora_fin,
        'comentario' => $request->comentario,
        'estado' => 'pendiente',
    ]);

    return back()->with('success', '✅ Reserva realizada exitosamente');
}



    public function updateStatus(Request $request, $id)
    {
        if (!auth()->check() || auth()->user()->email !== 'admin@thealazangriller.com') {
            abort(403, 'No autorizado');
        }

        $reserva = Reserva::findOrFail($id);

        $reserva->update([
            'estado' => $request->estado
        ]);

        return back()->with('success', 'Estado actualizado correctamente');
    }

    public function destroy($id)
    {
        if (!auth()->check() || auth()->user()->email !== 'admin@thealazangriller.com') {
            abort(403, 'No autorizado');
        }

        Reserva::findOrFail($id)->delete();

        return back()->with('success', 'Reserva eliminada correctamente');
    }
}