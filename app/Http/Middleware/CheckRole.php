<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class CheckRole
{
    /**
     * Maneja una solicitud entrante.
     */
    public function handle(Request $request, Closure $next, string $role): Response
    {
        // 1. Si ni siquiera ha iniciado sesión, va para afuera
        if (!Auth::check()) {
            return redirect()->route('login')->with('error', 'Debes iniciar sesión para acceder.');
        }

        $user = Auth::user();

        // 2. Intentamos leer la columna dinámica (sea 'role' o 'rol') para evitar que se rompa
        $userRole = $user->role ?? $user->rol ?? null;

        // 3. Verificamos si el rol coincide limpiando espacios en blanco e ignorando mayúsculas/minúsculas
        if (!$userRole || strtolower(trim($userRole)) !== strtolower(trim($role))) {
            
            // Si es un cliente intentando entrar a zona admin, lo mandamos a su catálogo
            if ($userRole && strtolower(trim($userRole)) !== 'administrador') {
                return redirect()->route('cliente.catalogo')->with('error', 'No tienes permisos de Administrador.');
            }
            
            // Si falla cualquier otra validación, lanzamos el error 403 exigido por el profesor
            abort(403, 'Acceso denegado. Tu rol actual (' . ($userRole ?? 'Ninguno') . ') no tiene permisos para esta sección.');
        }

        return $next($request);
    }
}