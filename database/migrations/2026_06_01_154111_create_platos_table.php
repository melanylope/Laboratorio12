<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('platos', function (Blueprint $table) {
            $table->id();
            $table->string('nombre'); // Nombre del plato (ej: Ceviche, Lomo Saltado)
            $table->text('descripcion')->nullable(); // Descripción detallada
            $table->decimal('precio', 8, 2); // Precio numérico decimal
            $table->boolean('disponible')->default(true); // Estado en el menú
            $table->string('foto'); // Campo obligatorio para la imagen del plato
            
            // Relación foránea estricta vinculada a la tabla padre 'categorias' con borrado en cascada
            $table->foreignId('categoria_id')->constrained('categorias')->onDelete('cascade');
            
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('platos');
    }
};
