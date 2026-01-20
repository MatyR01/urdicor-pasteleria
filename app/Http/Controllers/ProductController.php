<?php

/**
 * ProductController
 * 
 * Este controlador maneja todo lo relacionado con el listado de productos,
 * los filtros por categoría y la vista de detalle de cada producto.
 */

namespace App\Http\Controllers;

// Importamos los modelos y la clase Request
use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    /**
     * Listado general de productos (Catálogo)
     * 
     * @param Request $request - Contiene los datos que vienen por la URL (query params)
     */
    public function index(Request $request)
    {
        /**
         * Preparamos la consulta inicial (Query Builder)
         * Todavía no la ejecutamos con get() porque queremos poder agregar filtros.
         */
        $query = Product::where('disponible', true)->with('category');

        /**
         * Filtro por categoría
         * 
         * Si en la URL viene ?category=tortas
         * $request->has('category') será verdadero.
         */
        if ($request->has('category')) {
            // whereHas filtra los productos basándose en una relación
            $query->whereHas('category', function($q) use ($request) {
                // Filtramos por el 'slug' (ej: 'tortas') en la tabla categories
                $q->where('slug', $request->category);
            });
        }

        /**
         * Paginación
         * 
         * paginate(12): trae solo 12 productos y genera automáticamente
         * los datos para los botones de "Siguiente" y "Anterior".
         */
        $products = $query->paginate(12);

        // Traemos todas las categorías para mostrarlas en los botones de filtro
        $categories = Category::all();

        // Enviamos los datos a la vista del catálogo
        return view('products.index', compact('products', 'categories'));
    }

    /**
     * Vista de detalle de un producto
     * 
     * @param int $id - El ID del producto que viene de la URL (ej: /productos/5)
     */
    public function show($id)
    {
        /**
         * findOrFail($id): busca el producto por su ID.
         * Si no existe, devuelve automáticamente un error 404 (Página no encontrada).
         */
        $product = Product::with('category')->findOrFail($id);

        /**
         * Buscar productos relacionados
         * 
         * Traemos otros productos de la MISMA categoría, pero EXCLUIMOS al producto
         * que estamos viendo actualmente para que no se repita.
         */
        $relatedProducts = Product::where('category_id', $product->category_id)
            ->where('id', '!=', $product->id)
            ->where('disponible', true)
            ->take(4)
            ->get();

        return view('products.show', compact('product', 'relatedProducts'));
    }
}
