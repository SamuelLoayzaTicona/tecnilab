@extends('layout.app')

@section('content')
<div class="bg-gray-50 min-h-screen py-12">
    <div class="max-w-7xl mx-auto px-4">
        <div class="text-center mb-12">
            <h1 class="text-4xl font-bold mb-4">Comparar <span class="text-purple-600">Precios</span></h1>
            <p class="text-gray-600 text-lg">Selecciona hasta 3 productos para comparar precios entre tiendas</p>
        </div>

        <!-- Formulario de selección -->
        <div class="bg-white rounded-xl shadow-md p-6 mb-8">
            <form method="GET" action="{{ route('comparar') }}" class="flex flex-wrap gap-4 items-end">
                <div class="flex-1 min-w-[200px]">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Producto 1</label>
                    <select name="productos[]" class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-purple-500">
                        <option value="">Seleccionar producto...</option>
                        @foreach($productosLista as $p)
                            <option value="{{ $p->id_producto }}" {{ in_array($p->id_producto, request('productos', [])) ? 'selected' : '' }}>
                                {{ $p->nombre }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="flex-1 min-w-[200px]">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Producto 2</label>
                    <select name="productos[]" class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-purple-500">
                        <option value="">Seleccionar producto...</option>
                        @foreach($productosLista as $p)
                            <option value="{{ $p->id_producto }}" {{ is_array(request('productos')) && count(request('productos')) > 1 && request('productos')[1] == $p->id_producto ? 'selected' : '' }}>
                                {{ $p->nombre }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="flex-1 min-w-[200px]">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Producto 3</label>
                    <select name="productos[]" class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-purple-500">
                        <option value="">Seleccionar producto...</option>
                        @foreach($productosLista as $p)
                            <option value="{{ $p->id_producto }}" {{ is_array(request('productos')) && count(request('productos')) > 2 && request('productos')[2] == $p->id_producto ? 'selected' : '' }}>
                                {{ $p->nombre }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <button type="submit" class="gradient-bg text-white px-6 py-2 rounded-lg font-semibold">
                        <i class="fas fa-chart-line mr-2"></i>Comparar
                    </button>
                </div>
            </form>
        </div>

        <!-- Resultados de comparación -->
        @if($comparacion && count($comparacion) > 0)
            <div class="bg-white rounded-xl shadow-md overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="w-full">
                        <thead class="bg-gray-100">
                            <tr>
                                <th class="px-6 py-4 text-left text-sm font-semibold text-gray-600">Producto</th>
                                <th class="px-6 py-4 text-left text-sm font-semibold text-gray-600">Marca</th>
                                <th class="px-6 py-4 text-left text-sm font-semibold text-gray-600">Tienda</th>
                                <th class="px-6 py-4 text-left text-sm font-semibold text-gray-600">Precio</th>
                                <th class="px-6 py-4 text-left text-sm font-semibold text-gray-600">Stock</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200">
                            @foreach($comparacion as $c)
                            <tr class="hover:bg-gray-50 transition">
                                <td class="px-6 py-4">
                                    <div class="flex items-center gap-3">
                                        <div class="text-3xl">
                                            @php
                                                $iconos = ['📱', '💻', '🎧', '🖥️', '⌨️', '🖱️', '🔋', '📀'];
                                                $icono = $iconos[array_rand($iconos)];
                                            @endphp
                                            {{ $icono }}
                                        </div>
                                        <div>
                                            <p class="font-semibold text-gray-800">{{ $c->producto_nombre }}</p>
                                            <p class="text-sm text-gray-500">{{ $c->marca ?? 'Marca' }}</p>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-4 text-gray-600">{{ $c->marca ?? 'Marca' }}</td>
                                <td class="px-6 py-4">
                                    <p class="font-medium text-gray-800">{{ $c->negocio_nombre }}</p>
                                    <p class="text-sm text-gray-500">{{ $c->zona ?? '' }}</p>
                                </td>
                                <td class="px-6 py-4">
                                    <p class="text-2xl font-bold text-purple-600">Bs. {{ number_format($c->precio, 2) }}</p>
                                </td>
                                <td class="px-6 py-4">
                                    @if($c->stock > 0)
                                        <span class="text-green-600 text-sm"><i class="fas fa-check-circle"></i> {{ $c->stock }} disponibles</span>
                                    @else
                                        <span class="text-red-600 text-sm"><i class="fas fa-times-circle"></i> Agotado</span>
                                    @endif
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Mejor precio encontrado -->
            <div class="mt-6 p-4 bg-green-50 rounded-lg border border-green-200">
                @php
                    $mejorPrecio = $comparacion->min('precio');
                    $mejorProducto = $comparacion->where('precio', $mejorPrecio)->first();
                @endphp
                <p class="text-green-800">
                    <i class="fas fa-trophy mr-2"></i> 
                    <strong>¡Mejor oferta!</strong> El precio más bajo es <strong>Bs. {{ number_format($mejorPrecio, 2) }}</strong> 
                    en <strong>{{ $mejorProducto->negocio_nombre }}</strong> para el producto <strong>{{ $mejorProducto->producto_nombre }}</strong>
                </p>
            </div>
        @elseif(request('productos') && count(request('productos')) > 0 && empty($comparacion))
            <div class="text-center py-12 bg-white rounded-xl shadow-md">
                <i class="fas fa-store-slash text-6xl text-gray-300 mb-4"></i>
                <p class="text-gray-500 text-lg">No se encontraron tiendas que vendan los productos seleccionados</p>
                <p class="text-gray-400">Intenta con otros productos o más tarde habrá más disponibilidad</p>
            </div>
        @else
            <div class="text-center py-12 bg-white rounded-xl shadow-md">
                <i class="fas fa-chart-line text-6xl text-gray-300 mb-4"></i>
                <p class="text-gray-500 text-lg">Selecciona productos para comparar precios</p>
                <p class="text-gray-400">Elige hasta 3 productos y te mostraremos las mejores ofertas</p>
            </div>
        @endif

        <!-- Productos populares sugeridos -->
        @if(!$comparacion || count($comparacion) == 0)
        <div class="mt-12">
            <h3 class="text-xl font-bold mb-4">📱 Productos populares para comparar</h3>
            <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                @foreach($productosLista->take(8) as $p)
                <a href="{{ route('comparar', ['productos[]' => $p->id_producto]) }}" class="bg-white rounded-lg p-4 text-center card-hover block">
                    <div class="text-4xl mb-2">📱</div>
                    <p class="font-medium text-gray-800">{{ $p->nombre }}</p>
                    <p class="text-sm text-purple-600">Comparar →</p>
                </a>
                @endforeach
            </div>
        </div>
        @endif
    </div>
</div>
@endsection