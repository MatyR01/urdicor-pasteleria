<?php

/**
 * Modelo Category (Categoría)
 * 
 * Este archivo define el modelo Category que representa una categoría de productos
 * en la base de datos. En Laravel, los modelos son clases que representan tablas
 * de la base de datos y nos permiten interactuar con ellas de forma fácil.
 */

// Namespace: organiza el código en "carpetas lógicas"
// App\Models significa que este archivo está en app/Models/
namespace App\Models;

// Importamos la clase Model de Laravel, que es la clase base para todos los modelos
use Illuminate\Database\Eloquent\Model;

/**
 * Clase Category
 * 
 * Extiende (hereda de) Model, lo que significa que tiene todas las funcionalidades
 * de Eloquent ORM (Object-Relational Mapping) para trabajar con la base de datos
 */
class Category extends Model
{
    /**
     * $fillable - Campos que se pueden asignar masivamente
     * 
     * Esta propiedad protegida define qué campos de la tabla pueden ser llenados
     * cuando creamos o actualizamos registros usando métodos como create() o update().
     * Es una medida de seguridad para evitar que se modifiquen campos no deseados.
     * 
     * @var array
     */
    protected $fillable = [
        'nombre',      // Nombre de la categoría (ej: "Tortas", "Cupcakes")
        'descripcion', // Descripción de la categoría
        'slug'         // URL amigable (ej: "tortas" en vez de "Tortas")
    ];

    /**
     * Relación: Una categoría tiene muchos productos
     * 
     * Esta función define una relación "uno a muchos" (hasMany).
     * Significa que una categoría puede tener múltiples productos asociados.
     * 
     * Por ejemplo: La categoría "Tortas" puede tener:
     * - Torta de Chocolate
     * - Torta Red Velvet
     * - Torta de Limón
     * 
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function products()
    {
        // hasMany() crea la relación con el modelo Product
        // Laravel automáticamente busca el campo 'category_id' en la tabla products
        return $this->hasMany(Product::class);
    }
}
