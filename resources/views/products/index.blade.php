@extends('layouts.app')

@section('title', 'Productos - Urdicor')

@section('content')
<section class="section">
    <div class="container">
        <h1 class="section-title">Nuestros Productos</h1>
        
        <!-- Filtros de categoría -->
        <div class="categories">
            <a href="{{ route('products.index') }}" class="category-badge {{ !request('category') ? 'active' : '' }}">
                Todos
            </a>
            @foreach($categories as $category)
                <a href="{{ route('products.index', ['category' => $category->slug]) }}" 
                   class="category-badge {{ request('category') == $category->slug ? 'active' : '' }}">
                    {{ $category->nombre }}
                </a>
            @endforeach
        </div>

        <!-- Grid de productos -->
        @if($products->count() > 0)
            <div class="product-grid">
                @foreach($products as $product)
                    <div class="product-card" onclick="window.location='{{ route('products.show', $product->id) }}'">
                        <div class="product-image-container">
                            <img src="{{ asset('images/' . $product->imagen) }}" 
                                 alt="{{ $product->nombre }}" 
                                 class="product-image"
                                 onerror="this.src='{{ asset('images/placeholder.jpg') }}'">
                            @if($product->disponible)
                                <span class="product-badge">Disponible</span>
                            @endif
                        </div>
                        <div class="product-content">
                            <div class="product-category">{{ $product->category->nombre }}</div>
                            <h3 class="product-title">{{ $product->nombre }}</h3>
                            <p class="product-description">{{ Str::limit($product->descripcion, 80) }}</p>
                            <div class="product-price">${{ number_format($product->precio, 0, ',', '.') }}</div>
                        </div>
                    </div>
                @endforeach
            </div>

            <!-- Paginación -->
            <div class="mt-3">
                {{ $products->links('vendor.pagination.custom') }}
            </div>
        @else
            <div class="text-center" style="padding: 3rem;">
                <p style="font-size: 1.25rem; color: var(--color-gray);">No se encontraron productos en esta categoría.</p>
                <a href="{{ route('products.index') }}" class="btn btn-primary mt-2">Ver todos los productos</a>
            </div>
        @endif
    </div>
</section>
@endsection
