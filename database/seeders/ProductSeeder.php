<?php

/**
 * ProductSeeder
 * 
 * Este seeder carga todos los productos iniciales de la pastelería.
 * Observar cómo usamos el 'category_id' para asociar cada producto
 * con la categoría que le corresponde.
 */

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    /**
     * Método para cargar los productos
     */
    public function run(): void
    {
        /**
         * Lista de productos de ejemplo.
         * En un proyecto real, estas imágenes deben existir en public/images/
         */
        $products = [
            /**
             * TORTAS (category_id = 1)
             */
            [
                'nombre' => 'Torta de Chocolate', 
                'descripcion' => 'Exquisita torta de chocolate con relleno de dulce de leche y cobertura de ganache', 
                'precio' => 8500, 
                'category_id' => 1, 
                'imagen' => 'torta-chocolate.jpg'
            ],
            [
                'nombre' => 'Torta Red Velvet', 
                'descripcion' => 'Suave torta red velvet con frosting de queso crema', 
                'precio' => 9000, 
                'category_id' => 1, 
                'imagen' => 'torta-red-velvet.jpg'
            ],
            [
                'nombre' => 'Torta de Limón', 
                'descripcion' => 'Refrescante torta de limón con merengue italiano', 
                'precio' => 7500, 
                'category_id' => 1, 
                'imagen' => 'torta-limon.jpg'
            ],
            [
                'nombre' => 'Torta Selva Negra', 
                'descripcion' => 'Clásica torta de chocolate con cerezas y crema', 
                'precio' => 9500, 
                'category_id' => 1, 
                'imagen' => 'torta-selva-negra.jpg'
            ],
            
            /**
             * CUPCAKES (category_id = 2)
             */
            [
                'nombre' => 'Cupcakes de Vainilla', 
                'descripcion' => 'Set de 6 cupcakes de vainilla con buttercream de colores', 
                'precio' => 3500, 
                'category_id' => 2, 
                'imagen' => 'cupcakes-vainilla.jpg'
            ],
            [
                'nombre' => 'Cupcakes de Chocolate', 
                'descripcion' => 'Set de 6 cupcakes de chocolate con chips de chocolate', 
                'precio' => 3800, 
                'category_id' => 2, 
                'imagen' => 'cupcakes-chocolate.jpg'
            ],
            [
                'nombre' => 'Cupcakes Red Velvet', 
                'descripcion' => 'Set de 6 cupcakes red velvet con frosting de queso', 
                'precio' => 4000, 
                'category_id' => 2, 
                'imagen' => 'cupcakes-red-velvet.jpg'
            ],
            
            /**
             * COOKIES (category_id = 3)
             */
            [
                'nombre' => 'Cookies con Chips de Chocolate', 
                'descripcion' => 'Docena de cookies clásicas con chips de chocolate', 
                'precio' => 2500, 
                'category_id' => 3, 
                'imagen' => 'cookies-chocolate.jpg'
            ],
            [
                'nombre' => 'Cookies de Avena y Pasas', 
                'descripcion' => 'Docena de cookies saludables de avena con pasas', 
                'precio' => 2300, 
                'category_id' => 3, 
                'imagen' => 'cookies-avena.jpg'
            ],
            [
                'nombre' => 'Cookies de Mantequilla', 
                'descripcion' => 'Docena de cookies danesas de mantequilla', 
                'precio' => 2800, 
                'category_id' => 3, 
                'imagen' => 'cookies-mantequilla.jpg'
            ],
            
            /**
             * ALFAJORES (category_id = 4)
             */
            [
                'nombre' => 'Alfajores de Maicena', 
                'descripcion' => 'Caja de 6 alfajores de maicena con dulce de leche', 
                'precio' => 2000, 
                'category_id' => 4, 
                'imagen' => 'alfajores-maicena.jpg'
            ],
            [
                'nombre' => 'Alfajores de Chocolate', 
                'descripcion' => 'Caja de 6 alfajores de chocolate bañados', 
                'precio' => 2500, 
                'category_id' => 4, 
                'imagen' => 'alfajores-chocolate.jpg'
            ],
            [
                'nombre' => 'Alfajores Cordobeses', 
                'descripcion' => 'Caja de 6 alfajores cordobeses tradicionales', 
                'precio' => 2200, 
                'category_id' => 4, 
                'imagen' => 'alfajores-cordobeses.jpg'
            ],
            
            /**
             * TARTAS (category_id = 5)
             */
            [
                'nombre' => 'Tarta de Frutillas', 
                'descripcion' => 'Tarta de crema pastelera con frutillas frescas', 
                'precio' => 6500, 
                'category_id' => 5, 
                'imagen' => 'tarta-frutillas.jpg'
            ],
            [
                'nombre' => 'Tarta de Manzana', 
                'descripcion' => 'Tarta de manzana con canela y masa crocante', 
                'precio' => 5500, 
                'category_id' => 5, 
                'imagen' => 'tarta-manzana.jpg'
            ],
            [
                'nombre' => 'Tarta Lemon Pie', 
                'descripcion' => 'Tarta de limón con merengue italiano', 
                'precio' => 6000, 
                'category_id' => 5, 
                'imagen' => 'tarta-lemon-pie.jpg'
            ],
        ];

        // Insertamos cada producto en la tabla products
        foreach ($products as $product) {
            Product::create($product);
        }
    }
}
