<?php

/**
 * Migración para la tabla 'bookings' (Reservas)
 * 
 * Esta tabla guarda todos los pedidos que los clientes envían
 * desde el sitio web.
 */

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Método up(): Crea la tabla de reservas
     */
    public function up(): void
    {
        Schema::create('bookings', function (Blueprint $table) {
            $table->id();

            // $table->date('fecha') guarda solo la fecha (día-mes-año), sin la hora.
            $table->date('fecha');

            // Relación con el producto reservado
            $table->foreignId('product_id')->constrained()->onDelete('cascade');

            // Información del cliente
            $table->string('cliente_nombre');
            $table->string('cliente_email');
            $table->string('cliente_telefono');

            // El texto largo para que el cliente especifique detalles
            $table->text('notas')->nullable();

            /**
             * $table->enum('nombre', ['opcion1', 'opcion2', ...])
             * Un campo de tipo enumeración solo permite elegir entre las opciones dadas.
             * Es ideal para "estados" de un pedido.
             */
            $table->enum('estado', ['pendiente', 'confirmada', 'cancelada'])->default('pendiente');

            $table->timestamps();
        });
    }

    /**
     * Método down(): Borra la tabla si revertimos
     */
    public function down(): void
    {
        Schema::dropIfExists('bookings');
    }
};
