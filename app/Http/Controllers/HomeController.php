<?php

/**
 * HomeController
 * 
 * En Laravel, los controladores son el "cerebro" que decide qué hacer cuando
 * un usuario entra a una página. Este controlador maneja la página de inicio.
 */

namespace App\Http\Controllers;

// Importamos los modelos que vamos a usar
// Los modelos nos permiten "hablar" con la base de datos
use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    /**
     * Método index()
     * 
     * Esta función se ejecuta cuando entras a la raíz del sitio (/).
     * Su trabajo es buscar los datos necesarios para la pantalla de inicio.
     */
    public function index()
    {
        /**
         * Buscamos los productos destacados
         * 
         * Product::where(...) comienza una consulta a la base de datos.
         * - where('disponible', true): solo trae productos que están a la venta.
         * - with('category'): trae también la información de su categoría (Eager Loading).
         * - take(6): solo trae los primeros 6 resultados para que la página sea rápida.
         * - get(): ejecuta la consulta y nos devuelve la lista (colección) de productos.
         */
        $featuredProducts = Product::where('disponible', true)
            ->with('category')
            ->take(6)
            ->get();
        
        /**
         * Buscamos las categorías para el menú de inicio
         * 
         * Category::withCount('products'): trae las categorías y cuenta cuántos
         * productos hay en cada una automáticamente (nos devuelve un campo products_count).
         */
        $categories = Category::withCount('products')->get();

        /**
         * Retornamos la vista 'home'
         * 
         * - view('home'): busca el archivo resources/views/home.blade.php
         * - compact(...): envía las variables que creamos arriba a la vista
         *   para que podamos usarlas con HTML y Blade.
         */
        return view('home', compact('featuredProducts', 'categories'));
    }
}
