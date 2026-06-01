<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CategoriaController; // Importación para el CRUD de Categorías
use App\Http\Controllers\PlatoController;     // Importación para el CRUD de Platos con Subida de Imágenes
use App\Http\Controllers\CatalogoController;  // Importación para el Catálogo, Carrito y Perfil del Cliente

// Redirigir la raíz del proyecto automáticamente al Login
Route::get('/', function () {
    return redirect()->route('login');
});

// ==========================================
// RUTAS DE AUTENTICACIÓN MANUAL (FASE 2)
// ==========================================
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.proceder');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');


// ==========================================
// RUTAS PROTEGIDAS PARA EL ADMINISTRADOR (RF-29) - FASE 3
// ==========================================
Route::middleware(['auth', 'role:Administrador'])->prefix('admin')->group(function () {
    
    // CRUD Profesional de Categorías
    Route::resource('categorias', CategoriaController::class)->names('admin.categorias');
    
    // CRUD Profesional de Platos (Permite crear, subir fotos, editar y eliminar)
    Route::resource('platos', PlatoController::class)->names('admin.platos');

});


// ==========================================
// RUTAS PROTEGIDAS PARA EL CLIENTE REGISTRADO - FASES 4 Y 5
// ==========================================
Route::middleware(['auth'])->group(function () {
    
    // 1. Vista Principal del Catálogo Dinámico
    Route::get('/catalogo', [CatalogoController::class, 'index'])->name('cliente.catalogo');
    
    // 2. Acciones del Carrito de Compras (Fase 4)
    Route::get('/carrito', [CatalogoController::class, 'verCarrito'])->name('carrito.ver');
    Route::post('/carrito/agregar/{id}', [CatalogoController::class, 'agregarCarrito'])->name('carrito.agregar');
    Route::post('/carrito/actualizar/{id}', [CatalogoController::class, 'actualizarCarrito'])->name('carrito.actualizar');
    Route::post('/carrito/eliminar/{id}', [CatalogoController::class, 'eliminarCarrito'])->name('carrito.eliminar');
    
    // 3. Gestión de Datos de Perfil (Fase 5)
    Route::get('/perfil', [CatalogoController::class, 'verPerfil'])->name('perfil.ver');
    Route::put('/perfil/actualizar', [CatalogoController::class, 'actualizarPerfil'])->name('perfil.actualizar');

});