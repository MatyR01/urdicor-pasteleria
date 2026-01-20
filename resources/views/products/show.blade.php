@extends('layouts.app')

@section('title', $product->nombre . ' - Urdicor')

@section('content')
<section class="section">
    <div class="container">
        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 3rem; margin-bottom: 3rem;">
            <!-- Imagen del producto -->
            <div>
                <img src="{{ asset('images/' . $product->imagen) }}" 
                     alt="{{ $product->nombre }}" 
                     style="width: 100%; border-radius: var(--radius-lg); box-shadow: var(--shadow-lg);"
                     onerror="this.src='{{ asset('images/placeholder.jpg') }}'">
            </div>

            <!-- Información del producto -->
            <div>
                <div class="product-category" style="font-size: 1rem; margin-bottom: 0.5rem;">
                    {{ $product->category->nombre }}
                </div>
                <h1 style="margin-bottom: 1rem;">{{ $product->nombre }}</h1>
                <div class="product-price" style="font-size: 2.5rem; margin-bottom: 1.5rem;">
                    ${{ number_format($product->precio, 0, ',', '.') }}
                </div>
                <p style="font-size: 1.1rem; line-height: 1.8; color: var(--color-gray); margin-bottom: 2rem;">
                    {{ $product->descripcion }}
                </p>

                @if($product->disponible)
                    <div style="background: var(--color-cream); padding: 1.5rem; border-radius: var(--radius-md); margin-bottom: 1.5rem; border-left: 4px solid var(--color-primary);">
                        <p style="margin: 0; color: var(--color-chocolate); font-weight: 600;">
                            ✅ Producto disponible para pedidos
                        </p>
                    </div>
                @else
                    <div style="background: #FFE5E5; padding: 1.5rem; border-radius: var(--radius-md); margin-bottom: 1.5rem; border-left: 4px solid #DC3545;">
                        <p style="margin: 0; color: #721C24; font-weight: 600;">
                            ⚠️ Producto temporalmente no disponible
                        </p>
                    </div>
                @endif

                <div class="flex gap-2">
                    <a href="{{ route('agenda.index') }}" class="btn btn-primary">Hacer un Pedido</a>
                    <a href="{{ route('products.index') }}" class="btn btn-outline">Volver a Productos</a>
                </div>
            </div>
        </div>

        <!-- Productos relacionados -->
        @if($relatedProducts->count() > 0)
            <div style="margin-top: 4rem;">
                <h2 class="section-title">Productos Relacionados</h2>
                <div class="product-grid">
                    @foreach($relatedProducts as $related)
                        <div class="product-card" onclick="window.location='{{ route('products.show', $related->id) }}'">
                            <div class="product-image-container">
                                <img src="{{ asset('images/' . $related->imagen) }}" 
                                     alt="{{ $related->nombre }}" 
                                     class="product-image"
                                     onerror="this.src='{{ asset('images/placeholder.jpg') }}'">
                            </div>
                            <div class="product-content">
                                <div class="product-category">{{ $related->category->nombre }}</div>
                                <h3 class="product-title">{{ $related->nombre }}</h3>
                                <p class="product-description">{{ Str::limit($related->descripcion, 60) }}</p>
                                <div class="product-price">${{ number_format($related->precio, 0, ',', '.') }}</div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif
    </div>
</section>
@endsection
