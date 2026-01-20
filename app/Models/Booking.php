<?php

/**
 * Modelo Booking (Reserva/Pedido)
 * 
 * Este modelo representa las reservas o pedidos que hacen los clientes
 * a través del formulario de agenda en el sitio web.
 */

namespace App\Models;

// Importamos la clase Model de Laravel
use Illuminate\Database\Eloquent\Model;

/**
 * Clase Booking
 * 
 * Maneja toda la información de las reservas de productos
 */
class Booking extends Model
{
    /**
     * $fillable - Campos asignables masivamente
     * 
     * Define todos los campos que pueden ser llenados cuando un cliente
     * hace una reserva a través del formulario.
     * 
     * @var array
     */
    protected $fillable = [
        'fecha',           // Fecha deseada para el pedido
        'product_id',      // ID del producto que se quiere reservar (clave foránea)
        'cliente_nombre',  // Nombre completo del cliente
        'cliente_email',   // Email del cliente para contactarlo
        'cliente_telefono',// Teléfono del cliente
        'notas',          // Notas adicionales del cliente (sabores, decoración, etc.)
        'estado'          // Estado de la reserva: 'pendiente', 'confirmada', 'cancelada'
    ];

    /**
     * $casts - Conversión automática de tipos de datos
     * 
     * Convierte automáticamente el campo 'fecha' a un objeto de tipo Date
     * cuando lo leemos de la base de datos.
     * 
     * Esto nos permite trabajar con fechas de forma más fácil en PHP,
     * usando métodos como ->format(), ->addDays(), etc.
     * 
     * @var array
     */
    protected $casts = [
        // 'fecha' se convierte a un objeto Carbon (manejo de fechas en Laravel)
        // Ejemplo: podemos hacer $booking->fecha->format('d/m/Y')
        'fecha' => 'date',
    ];

    /**
     * Relación: Una reserva pertenece a un producto
     * 
     * Esta función define una relación "muchos a uno" (belongsTo).
     * Significa que cada reserva está asociada a UN producto específico.
     * 
     * Por ejemplo: Una reserva puede ser para "Torta de Chocolate"
     * 
     * Esto nos permite hacer cosas como:
     * $booking->product->nombre  // Obtener el nombre del producto reservado
     * $booking->product->precio  // Obtener el precio del producto
     * 
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function product()
    {
        // belongsTo() crea la relación con el modelo Product
        // Laravel busca automáticamente el campo 'product_id' en esta tabla
        // para conectar con el 'id' de la tabla products
        return $this->belongsTo(Product::class);
    }
}
