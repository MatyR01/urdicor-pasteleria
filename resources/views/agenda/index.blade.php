@extends('layouts.app')

@section('title', 'Agenda tu Pedido - Urdicor')

@section('content')
<section class="section">
    <div class="container">
        <h1 class="section-title">Agenda tu Pedido</h1>
        <p class="text-center" style="max-width: 700px; margin: 0 auto 3rem; color: var(--color-gray); font-size: 1.1rem;">
            Consulta la disponibilidad para tu fecha especial y reserva tu pedido. Te contactaremos para confirmar los detalles.
        </p>

        <!-- 
            Manejo de Mensajes de Éxito 
            Si el controlador envió redireccionó con ->with('success', ...),
            esta caja se mostrará automáticamente una sola vez.
        -->
        @if(session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        <div style="max-width: 600px; margin: 0 auto; background: var(--color-white); padding: 2rem; border-radius: var(--radius-lg); box-shadow: var(--shadow-md);">
            <!-- Formulario de reserva -->
            <form action="{{ route('agenda.store') }}" method="POST" id="bookingForm">
                <!-- 
                    @csrf 
                    CRÍTICO: Laravel es muy seguro. Este comando genera un código oculto (token)
                    en el formulario. Si no lo pones, el servidor rechazará el envío del formulario.
                -->
                @csrf

                <div class="form-group">
                    <label class="form-label" for="product_id">Producto *</label>
                    <select name="product_id" id="product_id" class="form-control" required>
                        <option value="">Selecciona un producto</option>
                        @foreach($products as $product)
                            <option value="{{ $product->id }}">
                                {{ $product->nombre }} - ${{ number_format($product->precio, 0, ',', '.') }}
                            </option>
                        @endforeach
                    </select>
                    <!-- error muestra mensajes de error si la validación en el controlador falla -->
                    @error('product_id')
                        <span style="color: #DC3545; font-size: 0.875rem;">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label class="form-label" for="fecha">Fecha deseada *</label>
                    <!-- Atributo 'min': calculamos en PHP para que no elijan fechas pasadas -->
                    <input type="date" name="fecha" id="fecha" class="form-control" 
                           min="{{ date('Y-m-d', strtotime('+1 day')) }}" required>
                    @error('fecha')
                        <span style="color: #DC3545; font-size: 0.875rem;">{{ $message }}</span>
                    @enderror
                    <!-- Aquí el JavaScript escribirá si hay lugar o no -->
                    <div id="availabilityMessage" style="margin-top: 0.5rem; font-weight: 600;"></div>
                </div>

                <div class="form-group">
                    <label class="form-label" for="cliente_nombre">Tu nombre *</label>
                    <!-- old('cliente_nombre') recupera lo que el usuario ya escribió si hay un error -->
                    <input type="text" name="cliente_nombre" id="cliente_nombre" class="form-control" 
                           value="{{ old('cliente_nombre') }}" required>
                    @error('cliente_nombre')
                        <span style="color: #DC3545; font-size: 0.875rem;">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label class="form-label" for="cliente_email">Email *</label>
                    <input type="email" name="cliente_email" id="cliente_email" class="form-control" 
                           value="{{ old('cliente_email') }}" required>
                    @error('cliente_email')
                        <span style="color: #DC3545; font-size: 0.875rem;">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label class="form-label" for="cliente_telefono">Teléfono *</label>
                    <input type="tel" name="cliente_telefono" id="cliente_telefono" class="form-control" 
                           value="{{ old('cliente_telefono') }}" placeholder="{{ config('bakery.contact_phone') }}" required>
                    @error('cliente_telefono')
                        <span style="color: #DC3545; font-size: 0.875rem;">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label class="form-label" for="notas">Notas adicionales (opcional)</label>
                    <textarea name="notas" id="notas" class="form-control" 
                               placeholder="Detalles especiales, decoración, sabores, etc.">{{ old('notas') }}</textarea>
                    @error('notas')
                        <span style="color: #DC3545; font-size: 0.875rem;">{{ $message }}</span>
                    @enderror
                </div>

                <button type="submit" class="btn btn-primary" style="width: 100%;">
                    Enviar Consulta
                </button>
            </form>
        </div>

        <div style="margin-top: 3rem; text-align: center; color: var(--color-gray);">
            <p><strong>Nota:</strong> Este formulario es una consulta de disponibilidad. Te contactaremos para confirmar tu pedido y coordinar los detalles.</p>
        </div>
    </div>
</section>
@endsection

<!-- Scripts específicos para esta página -->
@section('scripts')
<script>
    /**
     * LÓGICA DE DISPONIBILIDAD (AJAX)
     * 
     * Este código permite hablar con el servidor sin recargar la página.
     */
    const fechaInput = document.getElementById('fecha');
    const productInput = document.getElementById('product_id');
    const messageDiv = document.getElementById('availabilityMessage');

    async function checkAvailability() {
        const fecha = fechaInput.value;
        const productId = productInput.value;

        // Si falta algún dato, no hacemos nada
        if (!fecha || !productId) {
            messageDiv.textContent = '';
            return;
        }

        try {
            /**
             * fetch()
             * Llama a la URL que definimos en web.php con nombre 'agenda.check'
             */
            const response = await fetch('{{ route("agenda.check") }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    // Enviamos el token CSRF para que Laravel acepte el pedido AJAX
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify({ fecha, product_id: productId })
            });

            // Convertimos la respuesta a un objeto JSON
            const data = await response.json();
            
            // Cambiamos el color y mensaje según la respuesta del servidor
            if (data.available) {
                messageDiv.style.color = '#28A745';
                messageDiv.textContent = '✅ ' + data.message;
            } else {
                messageDiv.style.color = '#DC3545';
                messageDiv.textContent = '⚠️ ' + data.message;
            }
        } catch (error) {
            console.error('Error checking availability:', error);
        }
    }

    // Escuchamos cuando el usuario cambia algo para chequear automáticamente
    fechaInput.addEventListener('change', checkAvailability);
    productInput.addEventListener('change', checkAvailability);

    // Alerta de confirmación al enviar
    const bookingForm = document.getElementById('bookingForm');
    bookingForm.addEventListener('submit', function(e) {
        const mensaje = "IMPORTANTE: Este formulario es una consulta de disponibilidad. Te contactaremos para confirmar tu pedido y coordinar los detalles.\n\n¿Estás seguro de que deseas enviar la consulta?";
        if (!confirm(mensaje)) {
            e.preventDefault();
        }
    });
</script>
@endsection
