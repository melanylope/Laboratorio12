<?php

namespace App\Http\Controllers;

use App\Models\Plato;
use App\Models\Categoria;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PlatoController extends Controller
{
    // 1. LISTAR PLATOS CON FILTROS AVANZADOS
    public function index(Request $request)
    {
        $buscar = $request->input('buscar');
        $categoria_id = $request->input('categoria_id');

        $query = Plato::with('categoria');

        if (!empty($buscar)) {
            $query->where('nombre', 'LIKE', '%' . $buscar . '%');
        }

        if (!empty($categoria_id)) {
            $query->where('categoria_id', $categoria_id);
        }

        $platos = $query->latest()->get();
        $categorias = Categoria::all();

        return view('admin.platos.index', compact('platos', 'categorias'));
    }

    // 2. FORMULARIO DE CREACIÓN
    public function create()
    {
        $categorias = Categoria::all();
        return view('admin.platos.create', compact('categorias'));
    }

    // 3. GUARDAR PLATO E IMAGEN EN EL SERVIDOR (CORREGIDO)
    public function store(Request $request)
    {
        $request->validate([
            'nombre' => 'required|string|max:255',
            'descripcion' => 'required|string',
            'precio' => 'required|numeric|min:0',
            'categoria_id' => 'required|exists:categorias,id',
            'foto' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048', 
        ]);

        $input = $request->all();

        // Guardado forzado y directo en la carpeta pública física de Windows
        if ($request->hasFile('foto')) {
            $imageName = time() . '.' . $request->foto->extension();
            
            // Reemplazo de storeAs por move directo al storage público
            $request->file('foto')->move(storage_path('app/public/platos'), $imageName);
            
            $input['foto'] = $imageName;
        }

        $input['disponible'] = $request->has('disponible');

        Plato::create($input);

        return redirect()->route('admin.platos.index')->with('success', 'Plato creado con su imagen de forma exitosa.');
    }

    // 4. FORMULARIO DE EDICIÓN
    public function edit($id)
    {
        $plato = Plato::findOrFail($id);
        $categorias = Categoria::all();
        return view('admin.platos.edit', compact('plato', 'categorias'));
    }

    // 5. ACTUALIZAR PLATO E IMAGEN (CORREGIDO)
    public function update(Request $request, $id)
    {
        $plato = Plato::findOrFail($id);

        $request->validate([
            'nombre' => 'required|string|max:255',
            'descripcion' => 'required|string',
            'precio' => 'required|numeric|min:0',
            'categoria_id' => 'required|exists:categorias,id',
            'foto' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $input = $request->all();

        if ($request->hasFile('foto')) {
            // Eliminar foto anterior si existe físicamente
            if ($plato->foto) {
                if (file_exists(storage_path('app/public/platos/' . $plato->foto))) {
                    unlink(storage_path('app/public/platos/' . $plato->foto));
                }
            }
            
            $imageName = time() . '.' . $request->foto->extension();
            
            // Reemplazo de storeAs por move directo al storage público
            $request->file('foto')->move(storage_path('app/public/platos'), $imageName);
            
            $input['foto'] = $imageName;
        }

        $input['disponible'] = $request->has('disponible');

        $plato->update($input);

        return redirect()->route('admin.platos.index')->with('success', 'Plato actualizado correctamente.');
    }

    // 6. ELIMINAR PLATO Y SU IMAGEN ASOCIADA (CORREGIDO)
    public function destroy($id)
    {
        $plato = Plato::findOrFail($id);
        
        if ($plato->foto) {
            if (file_exists(storage_path('app/public/platos/' . $plato->foto))) {
                unlink(storage_path('app/public/platos/' . $plato->foto));
            }
        }
        
        $plato->delete();

        return redirect()->route('admin.platos.index')->with('success', 'Plato eliminado por completo.');
    }
}