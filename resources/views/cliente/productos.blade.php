@extends('layout.app')

@section('content')
<div class="bg-gray-50 min-h-screen py-12">
    <div class="max-w-7xl mx-auto px-4">
        <div class="text-center mb-12">
            <h1 class="text-4xl font-bold mb-4">Catálogo de <span class="text-purple-600">Productos</span></h1>
            <p class="text-gray-600 text-lg">Encuentra los mejores productos tecnológicos al mejor precio</p>
        </div>

        <!-- 🔥 Mostrar tienda seleccionada -->
        @if(request('negocio'))
            @php
                $tienda = DB::table('negocio')->where('id_negocio', request('negocio'))->first();
            @endphp
            <div class="bg-purple-50 rounded-lg p-4 mb-6 border border-purple-200">
                <p class="text-purple-700">
                    <i class="fas fa-store"></i> Mostrando productos de: 
                    <strong>{{ $tienda->nombre ?? 'Tienda' }}</strong>
                    <a href="{{ route('buscar') }}" class="text-purple-600 underline ml-2 hover:text-purple-800">
                        <i class="fas fa-times-circle"></i> Ver todos los productos
                    </a>
                </p>
            </div>
        @endif
        
        <!-- Filtros (RF6) -->
        <div class="bg-white rounded-xl shadow-sm p-6 mb-8">
            <form method="GET" action="{{ route('buscar') }}" class="grid grid-cols-1 md:grid-cols-4 gap-4">
                <input type="text" name="q" placeholder="Buscar producto..." value="{{ request('q') }}" class="px-4 py-2 border rounded-lg focus:ring-2 focus:ring-purple-500">
                <select name="categoria" class="px-4 py-2 border rounded-lg focus:ring-2 focus:ring-purple-500">
                    <option value="">Todas las categorías</option>
                    @foreach($categorias as $cat)
                        <option value="{{ $cat->id_categoria }}" {{ request('categoria') == $cat->id_categoria ? 'selected' : '' }}>
                            {{ $cat->nombre_categoria }}
                        </option>
                    @endforeach
                </select>
                <button type="submit" class="gradient-bg text-white py-2 rounded-lg font-semibold">
                    <i class="fas fa-search mr-2"></i>Filtrar
                </button>
                @if(request('q') || request('categoria') || request('negocio'))
                    <a href="{{ route('buscar') }}" class="bg-gray-200 text-gray-700 py-2 rounded-lg font-semibold text-center hover:bg-gray-300">
                        <i class="fas fa-times mr-2"></i>Limpiar
                    </a>
                @endif
            </form>
        </div>
        
        <!-- Resultados -->
        <div class="grid grid-cols-1 md:grid-cols-3 lg:grid-cols-4 gap-6">
            @forelse($productos as $p)
            <div class="bg-white rounded-xl shadow-md overflow-hidden card-hover">
                <div class="p-6 text-center">
                    <div class="text-6xl mb-4">
                        @php
                            $iconos = ['📱', '💻', '🎧', '🖥️', '⌨️', '🖱️', '🔋', '📀', '🖨️', '📷'];
                            $icono = $iconos[array_rand($iconos)];
                        @endphp
                        {{ $icono }}
                    </div>
                    <h3 class="font-bold text-lg">{{ $p->nombre }}</h3>
                    <p class="text-gray-500 text-sm">{{ $p->marca ?? 'Marca' }}</p>
                    <p class="text-purple-600 font-bold text-2xl mt-2">Bs. {{ number_format($p->precio_min, 2) }}</p>
                    <p class="text-gray-500 text-sm mt-1">
                        <i class="fas fa-store mr-1"></i> {{ $p->tiendas }} tiendas
                    </p>
                    <a href="{{ route('producto.detalle', $p->id_producto) }}" class="mt-4 inline-block w-full gradient-bg text-white py-2 rounded-lg font-semibold text-center hover:opacity-90 transition">
                        Ver ofertas
                    </a>
                </div>
            </div>
            @empty
            <div class="col-span-full text-center py-12">
                <i class="fas fa-search text-6xl text-gray-300 mb-4"></i>
                <p class="text-gray-500 text-lg">No se encontraron productos</p>
                <a href="{{ route('buscar') }}" class="mt-4 inline-block text-purple-600">Ver todos los productos</a>
            </div>
            @endforelse
        </div>
        
        <!-- Paginación -->
        @if(method_exists($productos, 'links'))
        <div class="mt-8">
            {{ $productos->links() }}
        </div>
        @endif
    </div>
</div>
@endsection