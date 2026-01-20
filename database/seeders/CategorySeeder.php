<?php

/**
 * CategorySeeder
 * 
 * Los "Seeders" (Sembradores) se usan para poblar la base de datos con datos de prueba.
 * Es mucho más rápido que cargar todo a mano desde la web o SQL.
 */

namespace Database\Seeders;

// Importamos el modelo Category para poder crear los registros
use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    /**
     * El método run() es el que se ejecuta cuando lanzamos el comando:
     * php artisan db:seed
     */
    public function run(): void
    {
        // Definimos un array (lista) con las categorías que queremos crear
        $categories = [
            [
                'nombre' => 'Tortas',
                'descripcion' => 'Deliciosas tortas caseras para toda ocasión',
                'slug' => 'tortas'
            ],
            [
                'nombre' => 'Cupcakes',
                'descripcion' => 'Cupcakes decorados con los mejores ingredientes',
                'slug' => 'cupcakes'
            ],
            [
                'nombre' => 'Cookies',
                'descripcion' => 'Cookies artesanales crujientes y deliciosas',
                'slug' => 'cookies'
            ],
            [
                'nombre' => 'Alfajores',
                'descripcion' => 'Alfajores cordobeses tradicionales',
                'slug' => 'alfajores'
            ],
            [
                'nombre' => 'Tartas',
                'descripcion' => 'Tartas dulces y saladas para compartir',
                'slug' => 'tartas'
            ],
        ];

        /**
         * Recorremos la lista y creamos cada categoría en la base de datos.
         * Category::create($category) usa Eloquent para insertar la fila.
         */
        foreach ($categories as $category) {
            Category::create($category);
        }
    }
}
