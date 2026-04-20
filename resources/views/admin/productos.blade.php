@extends('layout.app')

@section('content')
<div class="bg-gray-50 min-h-screen py-12">
    <div class="max-w-7xl mx-auto px-4">
        <!-- Header -->
        <div class="text-center mb-12">
            <h1 class="text-4xl font-bold mb-4">Catálogo de <span class="text-purple-600">Productos</span></h1>
            <p class="text-gray-600 text-lg">Encuentra los mejores productos tecnológicos al mejor precio</p>
        </div>
        
        <!-- Filters -->
        <div class="bg-white rounded-xl shadow-sm p-6 mb-8">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                <input type="text" placeholder="Buscar producto..." class="px-4 py-2 border rounded-lg focus:ring-2 focus:ring-purple-500">
                <select class="px-4 py-2 border rounded-lg focus:ring-2 focus:ring-purple-500">
                    <option>Todas las categorías</option>
                    <option>Tecnología</option>
                    <option>Accesorios</option>
                    <option>Electrodomésticos</option>
                </select>
                <select class="px-4 py-2 border rounded-lg focus:ring-2 focus:ring-purple-500">
                    <option>Cualquier zona</option>
                    <option>Centro</option>
                    <option>Zona Sur</option>
                    <option>Miraflores</option>
                </select>
                <button class="gradient-bg text-white py-2 rounded-lg font-semibold">
                    <i class="fas fa-search mr-2"></i>Filtrar
                </button>
            </div>
        </div>
        
        <!-- Products Grid -->
        <div class="grid grid-cols-1 md:grid-cols-3 lg:grid-cols-4 gap-6">
            @php
                $productos = [
                    ['id' => 1, 'nombre' => 'Laptop Gamer', 'marca' => 'HP', 'precio' => 5500, 'tiendas' => 3, 'img' => '💻'],
                    ['id' => 2, 'nombre' => 'Smartphone', 'marca' => 'Samsung', 'precio' => 2800, 'tiendas' => 5, 'img' => '📱'],
                    ['id' => 3, 'nombre' => 'Audífonos', 'marca' => 'JBL', 'precio' => 450, 'tiendas' => 8, 'img' => '🎧'],
                    ['id' => 4, 'nombre' => 'Monitor 4K', 'marca' => 'LG', 'precio' => 1800, 'tiendas' => 2, 'img' => '🖥️'],
                    ['id' => 5, 'nombre' => 'Teclado Mecánico', 'marca' => 'Redragon', 'precio' => 350, 'tiendas' => 6, 'img' => '⌨️'],
                    ['id' => 6, 'nombre' => 'Mouse Gamer', 'marca' => 'Logitech', 'precio' => 180, 'tiendas' => 10, 'img' => '🖱️'],
                    ['id' => 7, 'nombre' => 'Tablet', 'marca' => 'Lenovo', 'precio' => 2000, 'tiendas' => 4, 'img' => '📟'],
                    ['id' => 8, 'nombre' => 'Smart TV', 'marca' => 'Sony', 'precio' => 4200, 'tiendas' => 3, 'img' => '📺'],
                ];
            @endphp
            @foreach($productos as $producto)
            <div class="bg-white rounded-xl shadow-md overflow-hidden card-hover">
                <div class="p-6 text-center">
                    <div class="text-6xl mb-4">{{ $producto['img'] }}</div>
                    <h3 class="font-bold text-lg">{{ $producto['nombre'] }}</h3>
                    <p class="text-gray-500 text-sm">{{ $producto['marca'] }}</p>
                    <p class="text-purple-600 font-bold text-2xl mt-2">Bs. {{ number_format($producto['precio'], 0) }}</p>
                    <p class="text-gray-500 text-sm mt-1">
                        <i class="fas fa-store mr-1"></i> {{ $producto['tiendas'] }} tiendas
                    </p>
                    <a href="{{ route('producto.detalle', $producto['id']) }}" class="mt-4 inline-block w-full gradient-bg text-white py-2 rounded-lg font-semibold hover:opacity-90 transition">
                        Ver ofertas
                    </a>
                </div>
            </div>
            @endforeach
        </div>
        
        <!-- Paginación -->
        <div class="mt-8 flex justify-center">
            <nav class="flex space-x-2">
                <button class="px-4 py-2 border rounded-lg hover:bg-gray-100">Anterior</button>
                <button class="px-4 py-2 bg-purple-600 text-white rounded-lg">1</button>
                <button class="px-4 py-2 border rounded-lg hover:bg-gray-100">2</button>
                <button class="px-4 py-2 border rounded-lg hover:bg-gray-100">3</button>
                <button class="px-4 py-2 border rounded-lg hover:bg-gray-100">Siguiente</button>
            </nav>
        </div>
    </div>
</div>
@endsection