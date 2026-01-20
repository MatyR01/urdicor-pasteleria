<!-- 
    extends('layouts.app') 
    Le dice a Blade que esta página "hereda" toda la estructura del archivo app.blade.php
-->
@extends('layouts.app')

<!-- Llenamos el espacio 'title' con este texto -->
@section('title', 'Dulzuras Urdicor')

<!-- Llenamos el espacio 'content' con todo lo que sigue -->
@section('content')
<!-- Hero Section (Encabezado principal) -->
<section class="hero">
    <div class="container hero-content">
        <h1 class="hero-title">Dulzuras Urdicor</h1>
        <p class="hero-subtitle">Creamos momentos dulces con nuestro ingrediente secreto: el amor.</p>
        <p class="hero-tagline">Pastelería casera artesanal en Córdoba</p>
        <div class="flex gap-2 justify-center">
            <a href="{{ route('products.index') }}" class="btn btn-primary">Ver Productos</a>
            <a href="{{ route('agenda.index') }}" class="btn btn-secondary">Hacer un Pedido</a>
        </div>
    </div>
</section>

<!-- Categorías y Galería -->
<section class="section" style="background: linear-gradient(180deg, var(--color-background) 0%, #FFF5F7 100%); padding-bottom: 5rem;">
    <div class="container">
        <h2 class="section-title">Nuestras Especialidades</h2>
        <div class="categories">
            <!-- 
                Bucle foreach 
                Recorremos la lista de categorías que el controlador nos envió ($categories).
            -->
            @foreach($categories as $category)
                <a href="{{ route('products.index', ['category' => $category->slug]) }}" class="category-badge">
                    {{ $category->nombre }} ({{ $category->products_count }})
                </a>
            @endforeach
        </div>

        <!-- Carousel de Inspiración -->
        <div class="carousel-container">
            <div class="carousel-track">
                <div class="carousel-item"><img src="{{ asset('images/featured_cake_1.png') }}" alt="Torta Urdicor" class="carousel-image" loading="lazy"></div>
                <div class="carousel-item"><img src="{{ asset('images/featured_cupcakes_1.png') }}" alt="Cupcakes Urdicor" class="carousel-image" loading="lazy"></div>
                <div class="carousel-item"><img src="{{ asset('images/featured_cookies_1.png') }}" alt="Cookies Urdicor" class="carousel-image" loading="lazy"></div>
                <div class="carousel-item"><img src="{{ asset('images/featured_tarts_1.png') }}" alt="Tarta Urdicor" class="carousel-image" loading="lazy"></div>
                <div class="carousel-item"><img src="{{ asset('images/featured_cake_2.png') }}" alt="Torta de Chocolate Urdicor" class="carousel-image" loading="lazy"></div>
                <div class="carousel-item"><img src="{{ asset('images/gallery_pink_cake.png') }}" alt="Torta Rosa Urdicor" class="carousel-image" loading="lazy"></div>
                <div class="carousel-item"><img src="{{ asset('images/gallery_heart_cookies.jpg') }}" alt="Cookies Corazón Urdicor" class="carousel-image" loading="lazy"></div>
                <div class="carousel-item"><img src="{{ asset('images/gallery_rogel_cake.jpg') }}" alt="Torta Rogel Urdicor" class="carousel-image" loading="lazy"></div>
                <div class="carousel-item"><img src="{{ asset('images/gallery_berry_cheesecake.jpg') }}" alt="Cheesecake de Frutos Rojos Urdicor" class="carousel-image" loading="lazy"></div>
                
                <!-- Set B (Centro) -->
                <div class="carousel-item"><img src="{{ asset('images/featured_cake_1.png') }}" alt="Torta Urdicor" class="carousel-image" loading="lazy"></div>
                <div class="carousel-item"><img src="{{ asset('images/featured_cupcakes_1.png') }}" alt="Cupcakes Urdicor" class="carousel-image" loading="lazy"></div>
                <div class="carousel-item"><img src="{{ asset('images/featured_cookies_1.png') }}" alt="Cookies Urdicor" class="carousel-image" loading="lazy"></div>
                <div class="carousel-item"><img src="{{ asset('images/featured_tarts_1.png') }}" alt="Tarta Urdicor" class="carousel-image" loading="lazy"></div>
                <div class="carousel-item"><img src="{{ asset('images/featured_cake_2.png') }}" alt="Torta de Chocolate Urdicor" class="carousel-image" loading="lazy"></div>
                <div class="carousel-item"><img src="{{ asset('images/gallery_pink_cake.png') }}" alt="Torta Rosa Urdicor" class="carousel-image" loading="lazy"></div>
                <div class="carousel-item"><img src="{{ asset('images/gallery_heart_cookies.jpg') }}" alt="Cookies Corazón Urdicor" class="carousel-image" loading="lazy"></div>
                <div class="carousel-item"><img src="{{ asset('images/gallery_rogel_cake.jpg') }}" alt="Torta Rogel Urdicor" class="carousel-image" loading="lazy"></div>
                <div class="carousel-item"><img src="{{ asset('images/gallery_berry_cheesecake.jpg') }}" alt="Cheesecake de Frutos Rojos Urdicor" class="carousel-image" loading="lazy"></div>

                <!-- Set C (Derecha) -->
                <div class="carousel-item"><img src="{{ asset('images/featured_cake_1.png') }}" alt="Torta Urdicor" class="carousel-image" loading="lazy"></div>
                <div class="carousel-item"><img src="{{ asset('images/featured_cupcakes_1.png') }}" alt="Cupcakes Urdicor" class="carousel-image" loading="lazy"></div>
                <div class="carousel-item"><img src="{{ asset('images/featured_cookies_1.png') }}" alt="Cookies Urdicor" class="carousel-image" loading="lazy"></div>
                <div class="carousel-item"><img src="{{ asset('images/featured_tarts_1.png') }}" alt="Tarta Urdicor" class="carousel-image" loading="lazy"></div>
                <div class="carousel-item"><img src="{{ asset('images/featured_cake_2.png') }}" alt="Torta de Chocolate Urdicor" class="carousel-image" loading="lazy"></div>
                <div class="carousel-item"><img src="{{ asset('images/gallery_pink_cake.png') }}" alt="Torta Rosa Urdicor" class="carousel-image" loading="lazy"></div>
                <div class="carousel-item"><img src="{{ asset('images/gallery_heart_cookies.jpg') }}" alt="Cookies Corazón Urdicor" class="carousel-image" loading="lazy"></div>
                <div class="carousel-item"><img src="{{ asset('images/gallery_rogel_cake.jpg') }}" alt="Torta Rogel Urdicor" class="carousel-image" loading="lazy"></div>
                <div class="carousel-item"><img src="{{ asset('images/gallery_berry_cheesecake.jpg') }}" alt="Cheesecake de Frutos Rojos Urdicor" class="carousel-image" loading="lazy"></div>
            </div>
        </div>
    </div>
</section>

<!-- Productos Destacados -->
<section class="section" style="background: var(--color-white); margin-top: -2rem; padding-top: 3rem;">
    <div class="container">
        <h2 class="section-title">Productos Destacados</h2>
        <div class="product-grid">
            @foreach($featuredProducts as $product)
                <!-- JavaScript inline para hacer que toda la tarjeta sea clickable -->
                <div class="product-card" onclick="window.location='{{ route('products.show', $product->id) }}'">
                    <div class="product-image-container">
                        <img src="{{ asset('images/' . $product->imagen) }}" 
                             alt="{{ $product->nombre }}" 
                             class="product-image"
                             onerror="this.src='{{ asset('images/placeholder.jpg') }}'">
                        
                        <!-- if condicional de Blade -->
                        @if($product->disponible)
                            <span class="product-badge">Disponible</span>
                        @endif
                    </div>
                    <div class="product-content">
                        <!-- Accedemos a la relación: nombre de la categoría del producto -->
                        <div class="product-category">{{ $product->category->nombre }}</div>
                        <h3 class="product-title">{{ $product->nombre }}</h3>
                        
                        <!-- 
                            Str::limit(...)
                            Es un helper de Laravel que corta el texto si es muy largo y pone '...'
                        -->
                        <p class="product-description">{{ Str::limit($product->descripcion, 80) }}</p>
                        
                        <!-- 
                            number_format
                            Función de PHP para poner separador de miles (.) y decimales (,)
                        -->
                        <div class="product-price">${{ number_format($product->precio, 0, ',', '.') }}</div>
                    </div>
                </div>
            @endforeach
        </div>
        <div class="text-center mt-3">
            <a href="{{ route('products.index') }}" class="btn btn-outline">Ver Todos los Productos</a>
        </div>
    </div>
</section>

<!-- Sección de Información (Cards decorativas) -->
<section class="section">
    <div class="container">
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 2rem; text-align: center;">
            <div style="padding: 2rem; background: var(--color-white); border-radius: var(--radius-lg); box-shadow: var(--shadow-sm);">
                <div style="font-size: 3rem; margin-bottom: 1rem;">🎂</div>
                <h3>Productos Artesanales</h3>
                <p style="color: var(--color-gray);">Elaborados con ingredientes de primera calidad y mucho amor</p>
            </div>
            <div style="padding: 2rem; background: var(--color-white); border-radius: var(--radius-lg); box-shadow: var(--shadow-sm);">
                <div style="font-size: 3rem; margin-bottom: 1rem;">📅</div>
                <h3>Pedidos Personalizados</h3>
                <p style="color: var(--color-gray);">Consulta disponibilidad y reserva tu fecha especial</p>
            </div>
            <div style="padding: 2rem; background: var(--color-white); border-radius: var(--radius-lg); box-shadow: var(--shadow-sm);">
                <div style="font-size: 3rem; margin-bottom: 1rem;">🚚</div>
                <h3>Entrega en Córdoba</h3>
                <p style="color: var(--color-gray);">Llevamos nuestros productos frescos a tu puerta</p>
            </div>
        </div>
    </div>
</section>
@endsection

@section('scripts')
<script>
    const carousel = document.querySelector('.carousel-container');
    const images = carousel.querySelectorAll('.carousel-image');
    let isDown = false;
    let startX;
    let scrollLeft;
    let marqueeActive = true;
    let halfTrack;

    // Calcular dimensiones precisas
    function updateDimensions() {
        const firstItem = document.querySelector('.carousel-item');
        if (!firstItem) return;
        const itemWidth = firstItem.offsetWidth + 16; // 16px es el gap (var--spacing-md)
        halfTrack = itemWidth * 9; // 9 items en cada tanda
    }

    // Inicializar posición en el medio para permitir scroll infinito hacia ambos lados
    updateDimensions();
    carousel.scrollLeft = halfTrack;

    images.forEach(img => {
        img.addEventListener('dragstart', (e) => e.preventDefault());
    });

    function step() {
        if (marqueeActive && !isDown) {
            carousel.scrollLeft += 1;
        }
        
        // Loop Infinito Bidireccional de Precisión
        if (halfTrack) {
            // Si entramos en la zona del Set C (derecha), saltamos al Set B (centro)
            if (carousel.scrollLeft >= halfTrack * 2) {
                carousel.scrollLeft -= halfTrack;
            } 
            // Si entramos en la zona del Set A (izquierda), saltamos al Set B (centro)
            else if (carousel.scrollLeft <= 0) {
                carousel.scrollLeft += halfTrack;
            }
        }

        window.requestAnimationFrame(step);
    }
    
    window.requestAnimationFrame(step);

    carousel.addEventListener('mousedown', (e) => {
        isDown = true;
        marqueeActive = false;
        carousel.classList.add('active');
        startX = e.pageX - carousel.offsetLeft;
        scrollLeft = carousel.scrollLeft;
    });

    window.addEventListener('mouseup', () => {
        if (!isDown) return;
        isDown = false;
        marqueeActive = true;
        carousel.classList.remove('active');
    });

    carousel.addEventListener('mouseleave', () => {
        isDown = false;
        marqueeActive = true;
    });

    carousel.addEventListener('mousemove', (e) => {
        if (!isDown) return;
        e.preventDefault();
        const x = e.pageX - carousel.offsetLeft;
        const walk = (x - startX) * 2;
        carousel.scrollLeft = scrollLeft - walk;
    });

    carousel.addEventListener('touchstart', (e) => {
        marqueeActive = false;
        startX = e.touches[0].pageX - carousel.offsetLeft;
        scrollLeft = carousel.scrollLeft;
    }, {passive: true});

    carousel.addEventListener('touchend', () => {
        setTimeout(() => marqueeActive = true, 2000);
    });

    carousel.addEventListener('touchmove', (e) => {
        marqueeActive = false;
        const x = e.touches[0].pageX - carousel.offsetLeft;
        const walk = (x - startX) * 2;
        carousel.scrollLeft = scrollLeft - walk;
    }, {passive: true});

    window.addEventListener('resize', updateDimensions);
</script>
@endsection
