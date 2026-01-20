<?php

/**
 * Archivo de Rutas Web (web.php)
 * 
 * Aquí es donde definimos las URLs de nuestra página y qué controlador
 * se encarga de cada una. Es como el "mapa" del sitio.
 */

// Importamos los controladores que vamos a usar
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\ContactController;
use Illuminate\Support\Facades\Route;

/**
 * Estructura: Route::metodo('/url', [Controlador::class, 'metodo'])->name('nombre');
 */

// Página de Inicio
Route::get('/', [HomeController::class, 'index'])->name('home');

/**
 * Productos y Catálogo
 */
// Lista todos los productos
Route::get('/productos', [ProductController::class, 'index'])->name('products.index');

// Ver un producto específico -> {id} es un parámetro variable
// Ejemplo: /productos/5 enviará el número 5 al controlador
Route::get('/productos/{id}', [ProductController::class, 'show'])->name('products.show');

/**
 * Agenda y Reservas
 */
// Muestra el formulario de agenda (GET)
Route::get('/agenda', [BookingController::class, 'index'])->name('agenda.index');

// Procesa la verificación de disponibilidad (POST)
// Usamos POST porque es una acción que envía datos "hacia" el servidor
Route::post('/agenda/verificar', [BookingController::class, 'checkAvailability'])->name('agenda.check');

// Procesa el guardado de la reserva (POST)
Route::post('/agenda/reservar', [BookingController::class, 'store'])->name('agenda.store');

/**
 * Contacto
 */
Route::get('/contacto', [ContactController::class, 'index'])->name('contact');
