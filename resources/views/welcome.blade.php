@extends('layout.app')

@section('content')
<!-- Hero Section -->
<section class="gradient-bg text-white py-20">
    <div class="max-w-7xl mx-auto px-4 text-center">
        <h1 class="text-5xl md:text-6xl font-bold mb-6">Encuentra productos al <span class="text-yellow-300">mejor precio</span> en La Paz</h1>
        <p class="text-xl mb-10 opacity-90">Compara precios, encuentra disponibilidad y ahorra tiempo en tus compras</p>
        <div class="flex justify-center gap-4 flex-wrap">
            <a href="{{ route('productos') }}" class="bg-white text-purple-600 px-8 py-3 rounded-lg font-semibold hover:shadow-lg transition">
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
                <h3 class="text-3xl font-bold">{{ $totalProductos ?? 15 }}</h3>
                <p class="text-gray-600">Productos disponibles</p>
            </div>
            <div>
                <i class="fas fa-store text-5xl text-purple-600 mb-4"></i>
                <h3 class="text-3xl font-bold">{{ $totalNegocios ?? 10 }}</h3>
                <p class="text-gray-600">Tiendas asociadas</p>
            </div>
            <div>
                <i class="fas fa-users text-5xl text-purple-600 mb-4"></i>
                <h3 class="text-3xl font-bold">{{ $totalUsuarios ?? 15 }}</h3>
                <p class="text-gray-600">Usuarios registrados</p>
            </div>
            <div>
                <i class="fas fa-star text-5xl text-purple-600 mb-4"></i>
                <h3 class="text-3xl font-bold">{{ $totalOpiniones ?? 15 }}</h3>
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
            @if(isset($destacados) && count($destacados) > 0)
                @foreach($destacados as $producto)
                <div class="bg-white rounded-xl shadow-md p-6 card-hover">
                    <div class="text-6xl mb-4">
                        @php
                            $iconos = ['💻', '📱', '🎧', '🖥️', '⌨️', '🖱️', '📟', '📺', '📷', '🖨️'];
                            $icono = $iconos[array_rand($iconos)];
                        @endphp
                        {{ $icono }}
                    </div>
                    <h3 class="font-bold text-xl">{{ $producto->nombre }}</h3>
                    <p class="text-gray-500">{{ $producto->marca ?? 'Marca' }}</p>
                    <p class="text-purple-600 font-bold text-2xl mt-2">Bs. {{ number_format($producto->precio_min ?? 0, 2) }}</p>
                    <a href="{{ route('producto.detalle', $producto->id_producto) }}" class="mt-4 inline-block w-full gradient-bg text-white py-2 rounded-lg font-semibold text-center hover:opacity-90 transition">
                        Ver ofertas
                    </a>
                </div>
                @endforeach
            @else
                @for($i = 0; $i < 4; $i++)
                <div class="bg-white rounded-xl shadow-md p-6 card-hover">
                    <div class="text-6xl mb-4">💻</div>
                    <h3 class="font-bold text-xl">Producto Ejemplo</h3>
                    <p class="text-gray-500">Marca</p>
                    <p class="text-purple-600 font-bold text-2xl mt-2">Bs. 0</p>
                    <a href="#" class="mt-4 inline-block w-full gradient-bg text-white py-2 rounded-lg font-semibold text-center hover:opacity-90 transition">
                        Ver ofertas
                    </a>
                </div>
                @endfor
            @endif
        </div>
    </div>
</section>

<!-- Testimonios -->
<section class="py-16 bg-white">
    <div class="max-w-7xl mx-auto px-4">
        <h2 class="text-3xl font-bold text-center mb-12">Lo que dicen <span class="text-purple-600">nuestros clientes</span></h2>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            @php
                $testimonios = [
                    ['nombre' => 'Carlos L.', 'opinion' => 'Excelente plataforma, encontré mi laptop al mejor precio', 'calif' => 5],
                    ['nombre' => 'María F.', 'opinion' => 'Muy útil para comparar precios antes de comprar', 'calif' => 5],
                    ['nombre' => 'Juan P.', 'opinion' => 'El mapa de tiendas me ayudó mucho a ubicarme', 'calif' => 4],
                ];
            @endphp
            @foreach($testimonios as $testimonio)
            <div class="bg-gray-50 rounded-xl p-6">
                <div class="flex text-yellow-400 mb-3">
                    @for($i = 0; $i < $testimonio['calif']; $i++)
                        <i class="fas fa-star"></i>
                    @endfor
                </div>
                <p class="text-gray-600 mb-4">"{{ $testimonio['opinion'] }}"</p>
                <p class="font-semibold">- {{ $testimonio['nombre'] }}</p>
            </div>
            @endforeach
        </div>
    </div>
</section>
@endsection