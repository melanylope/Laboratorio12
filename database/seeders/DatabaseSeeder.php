<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Categoria;
use App\Models\Plato;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. CREACIÓN DE USUARIOS CON ROLES (RF-03)
        User::create([
            'name' => 'Admin Restaurante',
            'email' => 'admin@restaurante.com',
            'password' => Hash::make('admin123'),
            'rol' => 'Administrador', // Rol con acceso total
        ]);

        User::create([
            'name' => 'Juan Perez',
            'email' => 'juan@correo.com',
            'password' => Hash::make('user123'),
            'rol' => 'usuario normal', // Rol asignado para clientes por defecto
        ]);

        // 2. CREACIÓN DE CATEGORÍAS (Tabla Padre)
        $entradas = Categoria::create([
            'nombre' => 'Entradas',
            'descripcion' => 'Platos ligeros ideales para comenzar'
        ]);

        $fondos = Categoria::create([
            'nombre' => 'Platos de Fondo',
            'descripcion' => 'Los platos fuertes y tradicionales de la casa'
        ]);

        $bebidas = Categoria::create([
            'nombre' => 'Bebidas',
            'descripcion' => 'Refrescos, jugos naturales y bebidas frías'
        ]);

        // 3. CREACIÓN DE PLATOS (Tabla Hija con campo obligatorio foto)
        Plato::create([
            'nombre' => 'Ceviche Clásico',
            'descripcion' => 'Pescado fresco marinado en limón con cebolla, camote y choclo',
            'precio' => 35.00,
            'disponible' => true,
            'foto' => 'ceviche.jpg', // Nombre de imagen simulada para el catálogo
            'categoria_id' => $entradas->id,
        ]);

        Plato::create([
            'nombre' => 'Tequeños de Queso',
            'descripcion' => '5 unidades crujientes acompañadas de salsa guacamole',
            'precio' => 18.50,
            'disponible' => true,
            'foto' => 'tequenos.jpg',
            'categoria_id' => $entradas->id,
        ]);

        Plato::create([
            'nombre' => 'Lomo Saltado',
            'descripcion' => 'Trozos de carne salteados al wok con cebolla, tomate, papas fritas y arroz',
            'precio' => 42.00,
            'disponible' => true,
            'foto' => 'lomo_saltado.jpg',
            'categoria_id' => $fondos->id,
        ]);

        Plato::create([
            'nombre' => 'Ají de Gallina',
            'descripcion' => 'Pecho de pollo deshilachado en crema de ají amarillo y leche',
            'precio' => 28.00,
            'disponible' => true,
            'foto' => 'aji_gallina.jpg',
            'categoria_id' => $fondos->id,
        ]);

        Plato::create([
            'nombre' => 'Chicha Morada',
            'descripcion' => 'Bebida helada artesanal a base de maíz morado, piña y un toque de limón',
            'precio' => 12.00,
            'disponible' => true,
            'foto' => 'chicha.jpg',
            'categoria_id' => $bebidas->id,
        ]);
    }
}
