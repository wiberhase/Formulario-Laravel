<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Libro;
use Illuminate\Http\Request;

class LibroController extends Controller
{
    // 1. Ver la lista de libros
    public function index()
    {
        $libros = Libro::all();
        return view('index', compact('libros'));
    }

    // 2. Mostrar formulario de agregar
    public function create()
    {
        return view('admin.agregar');
    }

    // 3. Guardar el nuevo libro
    public function store(Request $request)
    {
        $request->validate([
            'titulo' => 'required|string|max:255',
            'autor' => 'required|string|max:255',
            'anio_publicacion' => 'nullable|integer',
            'isbn' => 'nullable|string|max:50',
            'editorial' => 'nullable|string|max:255',
            'categoria' => 'nullable|string|max:255',
            'descripcion' => 'nullable|string',
        ]);

        Libro::create($request->all());

        return redirect()->route('libros.index')->with('success', 'Libro creado con éxito.');
    }

    // 4. Mostrar pantalla de confirmación para eliminar (Usamos el archivo eliminar.blade.php)
    public function show(Libro $libro)
    {
        return view('admin.eliminar', compact('libro'));
    }

    // 5. Mostrar formulario de editar
    public function edit(Libro $libro)
    {
        return view('admin.editar', compact('libro'));
    }

    // 6. Actualizar el libro en la BD
    public function update(Request $request, Libro $libro)
    {
        $request->validate([
            'titulo' => 'required|string|max:255',
            'autor' => 'required|string|max:255',
            'anio_publicacion' => 'nullable|integer',
            'isbn' => 'nullable|string|max:50',
            'editorial' => 'nullable|string|max:255',
            'categoria' => 'nullable|string|max:255',
            'descripcion' => 'nullable|string',
        ]);

        $libro->update($request->all());

        return redirect()->route('libros.index')->with('success', 'Libro actualizado con éxito.');
    }

    // 7. Eliminar definitivamente de la BD
    public function destroy(Libro $libro)
    {
        $libro->delete();
        return redirect()->route('libros.index')->with('success', 'Libro eliminado correctamente.');
    }
}