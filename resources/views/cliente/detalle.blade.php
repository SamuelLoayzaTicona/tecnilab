@extends('layout.app')

@section('content')
<div class="bg-gray-50 min-h-screen py-12">
    <div class="max-w-7xl mx-auto px-4">
        <div class="mb-6">
            <a href="{{ route('buscar') }}" class="text-purple-600 hover:text-purple-700">
                <i class="fas fa-arrow-left mr-2"></i>Volver a productos
            </a>
        </div>

        <!-- Información del producto (RF4) -->
        <div class="bg-white rounded-xl shadow-md p-6 mb-8">
            <div class="flex items-center gap-4 mb-4">
                @if($producto->foto)
                    <img src="{{ asset($producto->foto) }}" class="w-32 h-32 object-cover rounded-lg shadow-md">
                @else
                    <div class="text-6xl">
                        @php
                            $iconos = ['📱', '💻', '🎧', '🖥️', '⌨️', '🖱️', '🔋', '📀'];
                            $icono = $iconos[array_rand($iconos)];
                        @endphp
                        {{ $icono }}
                    </div>
                @endif
                <div>
                    <h1 class="text-3xl font-bold">{{ $producto->nombre }}</h1>
                    <p class="text-gray-500">{{ $producto->marca }} - {{ $producto->nombre_categoria }}</p>
                </div>
            </div>
            <p class="text-gray-700">{{ $producto->descripcion }}</p>
            <div class="mt-4 p-4 bg-purple-50 rounded-lg">
                <p class="text-sm text-purple-600">💡 Precio más bajo encontrado: <strong>Bs. {{ number_format($precioMinimo, 2) }}</strong></p>
            </div>
        </div>

        <!-- Comparación de precios por tienda (RF2, RF5, RF8) -->
        <h2 class="text-2xl font-bold mb-4">📊 Comparación de precios</h2>
        <div class="grid gap-4">
            @forelse($tiendas as $tienda)
            <div class="bg-white rounded-xl shadow-md p-6 hover:shadow-lg transition">
                <div class="flex flex-wrap justify-between items-center">
                    <div class="flex-1">
                        <h3 class="text-xl font-bold">{{ $tienda->nombre }}</h3>
                        <p class="text-gray-500 text-sm">{{ $tienda->zona }} - 
                            <a href="https://www.google.com/maps/search/?api=1&query={{ urlencode($tienda->direccion) }}"
                               target="_blank" class="text-purple-600 hover:underline">
                                <i class="fas fa-map-marker-alt"></i> {{ $tienda->direccion }}
                            </a>
                        </p>
                        <p class="text-gray-500 text-sm">📞 {{ $tienda->telefono }}</p>
                        <p class="text-gray-500 text-sm">🕒 {{ $tienda->horario_atencion }}</p>
                        <div class="flex items-center mt-2">
                            @for($i = 1; $i <= 5; $i++)
                                @if($i <= $tienda->calificacion_promedio)
                                    <i class="fas fa-star text-yellow-400"></i>
                                @elseif($i - 0.5 <= $tienda->calificacion_promedio)
                                    <i class="fas fa-star-half-alt text-yellow-400"></i>
                                @else
                                    <i class="far fa-star text-yellow-400"></i>
                                @endif
                            @endfor
                            <span class="text-gray-500 text-sm ml-2">({{ $tienda->total_opiniones }} opiniones)</span>
                        </div>
                    </div>
                    <div class="text-right">
                        @if($tienda->descuento)
                            <p class="text-gray-400 line-through text-sm">Bs. {{ number_format($tienda->precio, 2) }}</p>
                            <p class="text-3xl font-bold text-red-600">Bs. {{ number_format($tienda->precio_final, 2) }}</p>
                            <p class="text-green-600 text-sm">🔥 -{{ $tienda->descuento }}% descuento</p>
                            @php $precioFinal = $tienda->precio_final; @endphp
                        @else
                            <p class="text-3xl font-bold text-purple-600">Bs. {{ number_format($tienda->precio, 2) }}</p>
                            @php $precioFinal = $tienda->precio; @endphp
                        @endif
                        
                        <p class="text-sm mt-2">
                            @if($tienda->disponibilidad == 'Disponible')
                                <span class="text-green-600"><i class="fas fa-check-circle"></i> {{ $tienda->stock }} unidades disponibles</span>
                            @else
                                <span class="text-red-600"><i class="fas fa-times-circle"></i> Agotado</span>
                            @endif
                        </p>
                        
                        <!-- BOTÓN COMPRAR AHORA + CALIFICAR TIENDA -->
                        @auth
                            @if(auth()->user()->rol === 'cliente')
                                <form method="POST" action="{{ route('comprar') }}" class="mt-3">
                                    @csrf
                                    <input type="hidden" name="id_inventario" value="{{ $tienda->id_inventario }}">
                                    <input type="hidden" name="id_negocio" value="{{ $tienda->id_negocio }}">
                                    <input type="hidden" name="precio" value="{{ $precioFinal }}">
                                    <input type="hidden" name="cantidad" value="1">
                                    <button type="submit" class="w-full bg-green-600 text-white py-2 rounded-lg font-semibold hover:bg-green-700 transition">
                                        <i class="fas fa-shopping-cart mr-2"></i>Comprar ahora
                                    </button>
                                </form>
                                
                                <!-- 🔥 BOTÓN CALIFICAR TIENDA -->
                                <button onclick="mostrarFormularioOpinion({{ $tienda->id_negocio }}, '{{ $tienda->nombre }}')" 
                                        class="w-full mt-2 bg-yellow-500 text-white py-2 rounded-lg font-semibold hover:bg-yellow-600 transition">
                                    <i class="fas fa-star mr-2"></i>Calificar tienda
                                </button>
                            @endif
                        @else
                            <a href="{{ route('login') }}" class="block w-full bg-gray-400 text-white py-2 rounded-lg font-semibold text-center mt-3">
                                Inicia sesión para comprar
                            </a>
                        @endauth
                    </div>
                </div>
            </div>
            @empty
                <p class="text-center text-gray-500">No hay tiendas que vendan este producto</p>
            @endforelse
        </div>
    </div>
</div>

<!-- Modal para opinión -->
<div id="modalOpinion" class="fixed inset-0 bg-black bg-opacity-50 hidden items-center justify-center z-50">
    <div class="bg-white rounded-xl p-6 max-w-md w-full">
        <h3 class="text-xl font-bold mb-4">Calificar tienda</h3>
        <form method="POST" action="{{ route('opinion.guardar') }}">
            @csrf
            <input type="hidden" name="id_negocio" id="negocio_id">
            <p class="mb-4" id="negocio_nombre"></p>
            <div class="mb-4">
                <label class="block text-sm font-medium mb-2">Calificación</label>
                <div class="flex gap-2 text-2xl" id="star-rating">
                    @for($i = 1; $i <= 5; $i++)
                        <i class="far fa-star cursor-pointer hover:text-yellow-400" data-value="{{ $i }}"></i>
                    @endfor
                </div>
                <input type="hidden" name="calificacion" id="calificacion" required>
            </div>
            <div class="mb-4">
                <label class="block text-sm font-medium mb-2">Comentario</label>
                <textarea name="comentario" rows="3" class="w-full px-3 py-2 border rounded-lg" required></textarea>
            </div>
            <div class="flex justify-end gap-2">
                <button type="button" onclick="cerrarModal()" class="px-4 py-2 bg-gray-200 rounded-lg">Cancelar</button>
                <button type="submit" class="px-4 py-2 gradient-bg text-white rounded-lg">Enviar</button>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
    let negocioId = null;
    
    function mostrarFormularioOpinion(id, nombre) {
        negocioId = id;
        document.getElementById('negocio_id').value = id;
        document.getElementById('negocio_nombre').innerHTML = `<strong>${nombre}</strong>`;
        document.getElementById('modalOpinion').classList.remove('hidden');
        document.getElementById('modalOpinion').classList.add('flex');
    }
    
    function cerrarModal() {
        document.getElementById('modalOpinion').classList.add('hidden');
        document.getElementById('modalOpinion').classList.remove('flex');
        document.getElementById('calificacion').value = '';
        document.querySelectorAll('#star-rating i').forEach(star => {
            star.classList.remove('fas');
            star.classList.add('far');
        });
    }
    
    document.querySelectorAll('#star-rating i').forEach(star => {
        star.addEventListener('click', function() {
            const value = this.dataset.value;
            document.getElementById('calificacion').value = value;
            document.querySelectorAll('#star-rating i').forEach((s, index) => {
                if (index < value) {
                    s.classList.remove('far');
                    s.classList.add('fas');
                } else {
                    s.classList.remove('fas');
                    s.classList.add('far');
                }
            });
        });
    });
</script>
@endpush
@endsection