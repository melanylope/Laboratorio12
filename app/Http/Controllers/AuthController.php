<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    /**
     * Muestra el formulario de inicio de sesión
     */
    public function showLogin()
    {
        // Si el usuario ya está autenticado, redirigir según su rol
        if (Auth::check()) {
            return Auth::user()->rol === 'Administrador' 
                ? redirect()->route('admin.categorias.index') 
                : redirect()->route('cliente.catalogo');
        }
        return view('auth.login');
    }

    /**
     * Procesa el intento de inicio de sesión manual
     */
    public function login(Request $request)
    {
        // Validamos que los campos no lleguen vacíos
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ], [
            'email.required' => 'El correo electrónico es obligatorio.',
            'email.email' => 'Por favor introduce un correo válido.',
            'password.required' => 'La contraseña es obligatoria.',
        ]);

        // Intentamos autenticar manualmente con las credenciales
        if (Auth::attempt($credentials)) {
            $request->session()->regenerate(); // Seguridad contra fijación de sesiones

            // Redirección inteligente basada en Roles (RF-03)
            if (Auth::user()->rol === 'Administrador') {
                return redirect()->route('admin.categorias.index');
            }
            return redirect()->route('cliente.catalogo');
        }

        // RF-27: Mensaje de error ambiguo y genérico por seguridad estricta
        return back()->withErrors([
            'failed' => 'Las credenciales proporcionadas no coinciden con nuestros registros.',
        ])->onlyInput('email');
    }

    /**
     * Procesa el cierre de sesión manual
     */
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')->with('success', 'Sesión cerrada correctamente.');
    }
}
