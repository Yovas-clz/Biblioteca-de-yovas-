<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Libro;

class LibroController extends Controller
{
    // MOSTRAR LISTA
    public function index()
    {
        $libros = Libro::all();
        return view('libros.index', compact('libros'));
    }

    // MOSTRAR FORMULARIO CREAR
    public function create()
    {
        return view('libros.create');
    }

    // GUARDAR LIBRO
    public function store(Request $request)
    {
        $request->validate([
            'titulo' => 'required',
            'autor' => 'required',
            'editorial' => 'required',
            'año' => 'required|numeric'
        ]);

        Libro::create($request->all());

        return redirect()->route('libros.index')
            ->with('success', 'Libro agregado correctamente');
    }

    // MOSTRAR FORMULARIO EDITAR
    public function edit($id)
    {
        $libro = Libro::findOrFail($id);
        return view('libros.edit', compact('libro'));
    }

    // ACTUALIZAR
    public function update(Request $request, $id)
    {
        $libro = Libro::findOrFail($id);

        $request->validate([
            'titulo' => 'required',
            'autor' => 'required',
            'editorial' => 'required',
            'año' => 'required|numeric'
        ]);

        $libro->update($request->all());

        return redirect()->route('libros.index')
            ->with('success', 'Libro actualizado');
    }

    // ELIMINAR
    public function destroy($id)
    {
        $libro = Libro::findOrFail($id);
        $libro->delete();

        return redirect()->route('libros.index')
            ->with('success', 'Libro eliminado');
    }
}