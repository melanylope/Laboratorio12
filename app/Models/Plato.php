<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Plato extends Model
{
    use HasFactory;

    // Nombre de la tabla explícito
    protected $table = 'platos';

    // Campos obligatorios requeridos por tu examen
    protected $fillable = ['nombre', 'descripcion', 'precio', 'disponible', 'foto', 'categoria_id'];

    /**
     * Relación: Un plato pertenece a una categoría (N a 1)
     */
    public function categoria()
    {
        return $this->belongsTo(Categoria::class, 'categoria_id');
    }
}