<?php

/**
 * BookingController
 * 
 * Este es uno de los controladores más importantes. Maneja la lógica
 * de la agenda, verificando la disponibilidad y guardando los pedidos.
 */

namespace App\Http\Controllers;

// Importamos modelos y clases de utilidad
use App\Models\Booking;
use App\Models\Product;
use Illuminate\Http\Request;
// Carbon es una librería poderosa de PHP para manejar fechas
use Carbon\Carbon;

class BookingController extends Controller
{
    /**
     * Muestra la página de la agenda
     */
    public function index()
    {
        // Traemos los productos para llenar el menú desplegable (select) del formulario
        $products = Product::where('disponible', true)->get();
        return view('agenda.index', compact('products'));
    }

    /**
     * Verifica disponibilidad mediante AJAX
     * 
     * Esta función se llama desde JavaScript sin recargar la página.
     */
    public function checkAvailability(Request $request)
    {
        /**
         * Validación: nos aseguramos de que los datos enviados sean correctos.
         * - required: el campo es obligatorio.
         * - date: debe ser una fecha válida.
         * - after:today: la fecha debe ser mañana o después (no aceptamos pedidos para hoy).
         * - exists: el product_id debe existir en la tabla products.
         */
        $request->validate([
            'fecha' => 'required|date|after:today',
            'product_id' => 'required|exists:products,id'
        ]);

        // Convertimos el texto de la fecha a un objeto Carbon para poder compararlo
        $fecha = Carbon::parse($request->fecha);
        
        /**
         * Verificamos el cupo diario
         * 
         * Regla de negocio: Máximo 3 pedidos por día en total.
         * Contamos cuántas reservas hay en esa fecha que NO estén canceladas.
         */
        $bookingsCount = Booking::where('fecha', $fecha)
            ->whereIn('estado', ['pendiente', 'confirmada'])
            ->count();

        // Si hay menos de 3, hay lugar
        $available = $bookingsCount < 3;

        /**
         * Devolvemos una respuesta JSON
         * JavaScript recibirá esto para mostrar un mensaje verde (OK) o rojo (Error).
         */
        return response()->json([
            'available' => $available,
            'message' => $available 
                ? 'Fecha disponible para tu pedido' 
                : 'Lo sentimos, esa fecha ya está completa. Por favor elige otra fecha.'
        ]);
    }

    /**
     * Guarda el pedido en la base de datos
     */
    public function store(Request $request)
    {
        /**
         * Volvemos a validar por seguridad al momento de guardar
         * Nunca hay que confiar solo en la validación del frontend.
         */
        $request->validate([
            'fecha' => 'required|date|after:today',
            'product_id' => 'required|exists:products,id',
            'cliente_nombre' => 'required|string|max:255',
            'cliente_email' => 'required|email',
            'cliente_telefono' => 'required|string|max:20',
            'notas' => 'nullable|string'
        ]);

        /**
         * Guardamos el registro
         * 
         * Booking::create($request->all()) toma todos los datos del formulario
         * y crea una nueva fila en la tabla 'bookings'.
         * Como pusimos $fillable en el modelo, solo se guardarán los campos permitidos.
         */
        Booking::create($request->all());

        /**
         * Redirigimos atrás y enviamos un "mensaje de éxito" (Flash Session)
         * El mensaje 'success' aparecerá una sola vez en la pantalla.
         */
        return redirect()->back()->with('success', '¡Consulta enviada! Te contactaremos pronto para confirmar tu pedido.');
    }
}
