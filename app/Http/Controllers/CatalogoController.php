<?php

namespace App\Http\Controllers;

use App\Models\Categoria;
use App\Models\Plato;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class CatalogoController extends Controller
{
    public function index()
    {
        $categorias = Categoria::with('platos')->get();
        return view('cliente.catalogo', compact('categorias'));
    }

    public function agregarCarrito($id)
    {
        $plato = Plato::findOrFail($id);
        $carrito = session()->get('carrito', []);

        if(isset($carrito[$id])) {
            $carrito[$id]['cantidad']++;
        } else {
            $carrito[$id] = [
                "nombre" => $plato->nombre,
                "cantidad" => 1,
                "precio" => $plato->precio,
                "descripcion" => $plato->descripcion
            ];
        }

        session()->put('carrito', $carrito);
        return redirect()->back()->with('success', 'Plato añadido al carrito con éxito.');
    }

    public function verCarrito()
    {
        return view('cliente.carrito');
    }

    public function actualizarCarrito(Request $request, $id)
    {
        $carrito = session()->get('carrito');
        if(isset($carrito[$id])) {
            $carrito[$id]['cantidad'] = $request->cantidad;
            if($carrito[$id]['cantidad'] <= 0) {
                unset($carrito[$id]);
            }
            session()->put('carrito', $carrito);
        }
        return redirect()->back()->with('success', 'Carrito actualizado.');
    }

    public function eliminarCarrito($id)
    {
        $carrito = session()->get('carrito');
        if(isset($carrito[$id])) {
            unset($carrito[$id]);
            session()->put('carrito', $carrito);
        }
        return redirect()->back()->with('success', 'Plato retirado del pedido.');
    }

    public function verPerfil()
    {
        return view('cliente.perfil');
    }

    public function actualizarPerfil(Request $request)
    {
        $user = Auth::user();
        
        $request->validate([
            'name' => 'required|string|max:255',
            'password_actual' => 'nullable|required_with:password',
            'password' => 'nullable|min:6|confirmed',
        ], [
            'password.confirmed' => 'La nueva contraseña no coincide con la confirmación.',
        ]);

        $user->name = $request->name;

        if ($request->filled('password')) {
            if (!Hash::check($request->password_actual, $user->password)) {
                return redirect()->back()->withErrors(['password_actual' => 'La contraseña actual no es correcta.']);
            }
            $user->password = Hash::make($request->password);
        }

        /** @var User $user */
        $user->save();

        return redirect()->back()->with('success', 'Perfil actualizado correctamente.');
    }
}
