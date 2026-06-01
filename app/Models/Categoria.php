<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Categoria extends Model
{
    use HasFactory;

    // Campos que se pueden rellenar de forma masiva en formularios
    protected $fillable = ['nombre', 'descripcion'];

    /**
     * Relación: Una categoría tiene muchos platos (1 a N)
     */
    public function platos()
    {
        return $this->hasMany(Plato::class, 'categoria_id');
    }
}
