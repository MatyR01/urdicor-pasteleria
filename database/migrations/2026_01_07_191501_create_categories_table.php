<?php

/**
 * Migración para la tabla 'categories'
 * 
 * En Laravel, las migraciones son como un "control de versiones" para tu base de datos.
 * Te permiten definir el esquema de las tablas usando código PHP en lugar de SQL puro.
 */

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Método up(): Define qué hacer cuando ejecutamos la migración.
     * Aquí es donde creamos la tabla y sus columnas.
     */
    public function up(): void
    {
        // Schema::create('nombre_tabla', ...) crea una nueva tabla en la base de datos.
        Schema::create('categories', function (Blueprint $table) {
            // $table->id() crea una columna 'id' que es clave primaria y auto-incremental.
            $table->id();

            // $table->string('nombre') crea una columna de texto corto (VARCHAR en SQL).
            $table->string('nombre');

            // $table->text('descripcion') crea una columna de texto largo.
            // ->nullable() significa que este campo puede quedar vacío.
            $table->text('descripcion')->nullable();

            // $table->string('slug') crea la columna para la URL amigable.
            // ->unique() asegura que no haya dos slugs iguales (ej: no dos categorías 'tortas').
            $table->string('slug')->unique();

            // $table->timestamps() crea automáticamente dos columnas:
            // 'created_at' (fecha de creación) y 'updated_at' (fecha de última edición).
            $table->timestamps();
        });
    }

    /**
     * Método down(): Define qué hacer si queremos "deshacer" la migración.
     * Generalmente es borrar la tabla que creamos en up().
     */
    public function down(): void
    {
        Schema::dropIfExists('categories');
    }
};
