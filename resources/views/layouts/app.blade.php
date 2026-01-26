<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Pastelería casera en Córdoba, Argentina. Tortas, cupcakes, cookies y más delicias artesanales.">
    
    <!-- Favicon -->
    <link rel="icon" type="image/jpg" href="{{ asset('images/logo-urdicor-circle.jpg') }}">
    
    <title>@yield('title', 'Urdicor - Pastelería Artesanal en Córdoba')</title>

    <!-- CSS -->
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
</head>
<body>
    <!-- Navegación -->
    <nav class="navbar">
        <div class="navbar-container">
            <a href="{{ route('home') }}" class="navbar-brand">
                <img src="{{ asset('images/logo-urdicor-circle.jpg') }}" alt="Logo Urdicor" class="navbar-logo">
            </a>
            <ul class="navbar-menu">
                <li><a href="{{ route('home') }}" class="navbar-link {{ request()->routeIs('home') ? 'active' : '' }}">Inicio</a></li>
                <li><a href="{{ route('products.index') }}" class="navbar-link {{ request()->routeIs('products.*') ? 'active' : '' }}">Productos</a></li>
                <li><a href="{{ route('agenda.index') }}" class="navbar-link {{ request()->routeIs('agenda.*') ? 'active' : '' }}">Agenda</a></li>
                <li><a href="{{ route('contact') }}" class="navbar-link {{ request()->routeIs('contact') ? 'active' : '' }}">Contacto</a></li>
            </ul>
        </div>
    </nav>

    <!-- Contenido principal -->
    <main>
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="footer">
        <div class="container">
            <div class="footer-content">
                <div class="footer-section brand">
                    <h3>Dulzuras Urdicor</h3>
                    <p>Pastelería artesanal en Córdoba, Argentina. Endulzando momentos especiales desde el corazón.</p>
                </div>
                <div class="footer-section">
                    <h3>Navegación</h3>
                    <p><a href="{{ route('home') }}">Inicio</a></p>
                    <p><a href="{{ route('products.index') }}">Productos</a></p>
                    <p><a href="{{ route('agenda.index') }}">Agenda tu pedido</a></p>
                    <p><a href="{{ route('contact') }}">Contacto</a></p>
                </div>
                <div class="footer-section">
                    <h3>Contacto</h3>
                    <p>📍 Córdoba, Argentina</p>
                    <p>📞 {{ config('bakery.contact_phone') }}</p>
                    <p>✉️ {{ config('bakery.contact_email') }}</p>
                    <p>🕐 Lun - Sáb: 9:00 - 19:00</p>
                </div>
                <div class="footer-section">
                    <h3>Síguenos</h3>
                    <a href="https://www.instagram.com/dulzurasurdicor/" target="_blank" class="social-item">
                        <i class="fa-brands fa-instagram"></i>
                        <span>Instagram</span>
                    </a>
                    <a href="https://www.facebook.com/UrdiCor/" target="_blank" class="social-item">
                        <i class="fa-brands fa-facebook"></i>
                        <span>Facebook</span>
                    </a>
                    <a href="https://wa.me/{{ config('bakery.whatsapp_number') }}?text=Hola!%20Quisiera%20realizar%20un%20pedido%20o%20consulta.%20Me%20podr%C3%ADas%20dar%20m%C3%A1s%20informaci%C3%B3n?" target="_blank" class="social-item">
                        <i class="fa-brands fa-whatsapp"></i>
                        <span>WhatsApp</span>
                    </a>
                </div>
            </div>
            <div class="footer-bottom">
                <p>&copy; {{ date('Y') }} Urdicor - Pastelería Artesanal. Todos los derechos reservados.</p>
            </div>
        </div>
    </footer>

    @yield('scripts')
</body>
</html>
