<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

class EventController extends Controller
{
    /**
     * 📌 Vista principal de eventos
     */
    public function index()
    {
        $basePath = public_path('img/eve');

        $categorias = [
            'salones' => 'Salones',
            'aire_libre' => 'Aire libre',
            'pool_party' => 'Pool Party',
            'celebraciones' => 'Celebraciones',
        ];

        $data = [];

        foreach ($categorias as $key => $titulo) {

            $path = $basePath . '/' . $key;

            // 🔥 EVITA ERROR si la carpeta no existe
            if (!File::exists($path)) {
                File::makeDirectory($path, 0755, true);
            }

            $imagenes = File::files($path);

            $data[] = [
                'key' => $key,
                'titulo' => $titulo,
                'imagenes' => $imagenes,
            ];
        }

        return view('eventos.index', compact('data'));
    }

    /**
     * 📌 Formulario crear evento
     */
    public function create()
    {
        return view('eventos.create');
    }

    /**
     * 📌 Guardar imágenes de eventos
     */
    public function store(Request $request)
    {
        $request->validate([
            'categoria' => 'required',
            'imagenes.*' => 'image|mimes:jpg,jpeg,png,webp|max:5120',
        ]);

        $path = public_path('img/eve/' . $request->categoria);

        // 🔥 crear carpeta si no existe
        if (!File::exists($path)) {
            File::makeDirectory($path, 0755, true);
        }

        if ($request->hasFile('imagenes')) {
            foreach ($request->file('imagenes') as $img) {

                $name = Str::random(10) . '.' . $img->getClientOriginalExtension();

                $img->move($path, $name);
            }
        }

        return redirect()->route('eventos.index')
            ->with('success', 'Imágenes subidas correctamente');
    }
}