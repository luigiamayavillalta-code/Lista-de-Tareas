<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Tarea;

class TareaController extends Controller
{
    //
     public function index()
    {
        $tareas = Tarea::latest()->get();
        return view('tareas.index', compact('tareas'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'descripcion' => 'required|string|max:255',
        ]);

        Tarea::create([
            'descripcion' => $request->descripcion,
            'completada' => false, // siempre inicia como pendiente
        ]);

        return redirect()->route('tareas.index')->with('success', 'Tarea agregada correctamente.');
    }
}
