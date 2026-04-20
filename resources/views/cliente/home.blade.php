@extends('layout.app')

@section('content')
<!-- Hero Section -->
<section class="gradient-bg text-white py-20">
    <div class="max-w-7xl mx-auto px-4 text-center">
        <h1 class="text-5xl md:text-6xl font-bold mb-6">Encuentra productos <span class="text-yellow-300">tecnológicos</span> al mejor precio en La Paz</h1>
        <p class="text-xl mb-10 opacity-90">Compara precios, verifica disponibilidad y encuentra tiendas cercanas</p>
        <div class="flex justify-center gap-4 flex-wrap">
            <a href="{{ route('buscar') }}" class="bg-white text-purple-600 px-8 py-3 rounded-lg font-semibold hover:shadow-lg transition">
                Buscar productos <i class="fas fa-search ml-2"></i>
            </a>
            <a href="{{ route('mapa') }}" class="border-2 border-white px-8 py-3 rounded-lg font-semibold hover:bg-white hover:text-purple-600 transition">
                Ver mapa de tiendas <i class="fas fa-map-marked-alt ml-2"></i>
            </a>
        </div>
    </div>
</section>

<!-- Estadísticas -->
<section class="py-16 bg-white">
    <div class="max-w-7xl mx-auto px-4">
        <div class="grid grid-cols-1 md:grid-cols-4 gap-8 text-center">
            <div>
                <i class="fas fa-boxes text-5xl text-purple-600 mb-4"></i>
                <h3 class="text-3xl font-bold">{{ $stats['productos'] }}</h3>
                <p class="text-gray-600">Productos disponibles</p>
            </div>
            <div>
                <i class="fas fa-store text-5xl text-purple-600 mb-4"></i>
                <h3 class="text-3xl font-bold">{{ $stats['tiendas'] }}</h3>
                <p class="text-gray-600">Tiendas asociadas</p>
            </div>
            <div>
                <i class="fas fa-users text-5xl text-purple-600 mb-4"></i>
                <h3 class="text-3xl font-bold">{{ $stats['usuarios'] }}</h3>
                <p class="text-gray-600">Usuarios activos</p>
            </div>
            <div>
                <i class="fas fa-star text-5xl text-purple-600 mb-4"></i>
                <h3 class="text-3xl font-bold">{{ $stats['opiniones'] }}</h3>
                <p class="text-gray-600">Opiniones de clientes</p>
            </div>
        </div>
    </div>
</section>

<!-- Productos destacados -->
<section class="py-16 bg-gray-50">
    <div class="max-w-7xl mx-auto px-4">
        <h2 class="text-3xl font-bold text-center mb-12">Productos <span class="text-purple-600">destacados</span></h2>
        <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
            @forelse($destacados as $producto)
            <div class="bg-white rounded-xl shadow-md p-6 card-hover text-center">
                <div class="text-6xl mb-4">
                    @php
                        $iconos = ['📱', '💻', '🎧', '🖥️', '⌨️', '🖱️', '🔋', '📀'];
                        $icono = $iconos[array_rand($iconos)];
                    @endphp
                    {{ $icono }}
                </div>
                <h3 class="font-bold text-xl">{{ $producto->nombre }}</h3>
                <p class="text-gray-500">{{ $producto->marca ?? 'Marca' }}</p>
                <p class="text-purple-600 font-bold text-2xl mt-2">Bs. {{ number_format($producto->precio_min ?? $producto->precio, 2) }}</p>
                <p class="text-gray-500 text-sm mt-1">
                    <i class="fas fa-store mr-1"></i> {{ $producto->tiendas }} tiendas
                </p>
                <a href="{{ route('producto.detalle', $producto->id_producto) }}" class="mt-4 inline-block w-full gradient-bg text-white py-2 rounded-lg font-semibold text-center hover:opacity-90 transition">
                    Ver ofertas
                </a>
            </div>
            @empty
                <p class="text-center col-span-4">No hay productos destacados</p>
            @endforelse
        </div>
    </div>
</section>
@endsection