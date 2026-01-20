<?php

/**
 * Migración para la tabla 'products'
 * 
 * Esta migración define cómo se guardan los datos de los productos
 * y cómo se relacionan con las categorías.
 */

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Método up(): Crea la tabla de productos
     */
    public function up(): void
    {
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->string('nombre');
            $table->text('descripcion');

            /**
             * $table->decimal('nombre', total_digitos, decimales)
             * Usamos decimal para precios porque es más preciso que float.
             * 10, 2 significa: hasta 10 números en total, con 2 decimales.
             */
            $table->decimal('precio', 10, 2);

            // Nombre del archivo de imagen (ej: "torta-chocolate.jpg")
            $table->string('imagen')->nullable();

            /**
             * $table->foreignId('category_id')
             * Crea la Clave Foránea (Foreign Key) para relacionar con la tabla categories.
             * - constrained(): le dice a la BD que este ID DEBE existir en la tabla categories.
             * - onDelete('cascade'): si borras una categoría, se borran sus productos automáticamente.
             */
            $table->foreignId('category_id')->constrained()->onDelete('cascade');

            /**
             * $table->boolean('disponible')
             * Un campo que solo puede ser 0 (falso) o 1 (verdadero).
             * ->default(true) hace que por defecto todos los productos nuevos estén disponibles.
             */
            $table->boolean('disponible')->default(true);

            $table->timestamps();
        });
    }

    /**
     * Método down(): Borra la tabla si revertimos la migración
     */
    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
