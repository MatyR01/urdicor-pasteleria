<?php

/**
 * Modelo Product (Producto)
 * 
 * Este modelo representa los productos de la pastelería en la base de datos.
 * Cada producto tiene información como nombre, precio, descripción, imagen, etc.
 */

namespace App\Models;

// Importamos la clase Model de Laravel
use Illuminate\Database\Eloquent\Model;

/**
 * Clase Product
 * 
 * Maneja toda la lógica relacionada con los productos de la pastelería
 */
class Product extends Model
{
    /**
     * $fillable - Campos asignables masivamente
     * 
     * Define qué campos pueden ser llenados cuando creamos o actualizamos productos.
     * Esto protege contra asignaciones masivas no deseadas.
     * 
     * @var array
     */
    protected $fillable = [
        'nombre',      // Nombre del producto (ej: "Torta de Chocolate")
        'descripcion', // Descripción detallada del producto
        'precio',      // Precio en pesos argentinos
        'imagen',      // Nombre del archivo de imagen
        'category_id', // ID de la categoría a la que pertenece (clave foránea)
        'disponible'   // Si el producto está disponible (true/false)
    ];

    /**
     * $casts - Conversión automática de tipos de datos
     * 
     * Laravel automáticamente convierte estos campos al tipo especificado
     * cuando los leemos o escribimos en la base de datos.
     * 
     * Esto es útil porque la base de datos guarda todo como texto,
     * pero nosotros queremos trabajar con tipos específicos en PHP.
     * 
     * @var array
     */
    protected $casts = [
        // 'precio' se convierte a decimal con 2 decimales (ej: 8500.00)
        'precio' => 'decimal:2',
        
        // 'disponible' se convierte a booleano (true o false)
        // En la BD se guarda como 0 o 1, pero en PHP lo usamos como true/false
        'disponible' => 'boolean',
    ];

    /**
     * Relación: Un producto pertenece a una categoría
     * 
     * Esta función define una relación "muchos a uno" (belongsTo).
     * Significa que cada producto pertenece a UNA categoría.
     * 
     * Por ejemplo: "Torta de Chocolate" pertenece a la categoría "Tortas"
     * 
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function category()
    {
        // belongsTo() crea la relación con el modelo Category
        // Laravel busca automáticamente el campo 'category_id' en esta tabla
        // para conectar con el 'id' de la tabla categories
        return $this->belongsTo(Category::class);
    }

    /**
     * Relación: Un producto puede tener muchas reservas
     * 
     * Esta función define una relación "uno a muchos" (hasMany).
     * Significa que un producto puede tener múltiples reservas/pedidos.
     * 
     * Por ejemplo: "Torta de Chocolate" puede tener reservas para:
     * - 15 de enero
     * - 20 de enero
     * - 25 de enero
     * 
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function bookings()
    {
        // hasMany() crea la relación con el modelo Booking
        // Laravel busca automáticamente el campo 'product_id' en la tabla bookings
        return $this->hasMany(Booking::class);
    }
}
