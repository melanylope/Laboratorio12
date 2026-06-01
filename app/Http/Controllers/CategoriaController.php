<?php

namespace App\Http\Controllers;

use App\Models\Categoria;
use Illuminate\Http\Request;

class CategoriaController extends Controller
{
    // 1. LISTAR CATEGORÍAS
    public function index()
    {
        $categorias = Categoria::all();
        return view('admin.categorias.index', compact('categorias'));
    }

    // 2. FORMULARIO DE CREACIÓN
    public function create()
    {
        return view('admin.categorias.create');
    }

    // 3. GUARDAR NUEVA CATEGORÍA (Validaciones en Español)
    public function store(Request $request)
    {
        $request->validate([
            'nombre' => 'required|string|max:255|unique:categorias,nombre',
            'descripcion' => 'nullable|string',
        ], [
            'nombre.required' => 'El nombre de la categoría es totalmente obligatorio.',
            'nombre.unique' => 'Esta categoría ya se encuentra registrada en el menú.',
        ]);

        Categoria::create($request->all());

        return redirect()->route('admin.categorias.index')->with('success', 'Categoría registrada correctamente.');
    }

    // 4. MOSTRAR UN ELEMENTO (No se usa en este CRUD)
    public function show(Categoria $categoria)
    {
        return redirect()->route('admin.categorias.index');
    }

    // 5. FORMULARIO DE EDICIÓN
    public function edit($id)
    {
        $categoria = Categoria::findOrFail($id);
        return view('admin.categorias.edit', compact('categoria'));
    }

    // 6. ACTUALIZAR EN LA BASE DE DATOS
    public function update(Request $request, $id)
    {
        $categoria = Categoria::findOrFail($id);

        $request->validate([
            'nombre' => 'required|string|max:255|unique:categorias,nombre,' . $id,
            'descripcion' => 'nullable|string',
        ], [
            'nombre.required' => 'El nombre de la categoría no puede quedar vacío.',
            'nombre.unique' => 'Ese nombre de categoría ya está en uso.',
        ]);

        $categoria->update($request->all());

        return redirect()->route('admin.categorias.index')->with('success', 'Categoría actualizada con éxito.');
    }

    // 7. ELIMINAR CATEGORÍA
    public function destroy($id)
    {
        $categoria = Categoria::findOrFail($id);
        $categoria->delete();

        return redirect()->route('admin.categorias.index')->with('success', 'Categoría eliminada de forma segura.');
    }
}