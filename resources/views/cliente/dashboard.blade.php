@extends('layout.app')

@section('content')
<div class="bg-gray-50 min-h-screen py-12">
    <div class="max-w-7xl mx-auto px-4">
        <!-- Header -->
        <div class="mb-8">
            <h1 class="text-3xl font-bold text-gray-900">Mi Dashboard</h1>
            <p class="text-gray-600 mt-1">Bienvenido a tu panel de control, aquí puedes ver tu actividad</p>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <!-- Columna Izquierda - Perfil -->
            <div class="lg:col-span-1">
                <div class="bg-white rounded-xl shadow-md p-6 sticky top-24">
                    <div class="text-center">
                        <div class="gradient-bg w-24 h-24 rounded-full flex items-center justify-center mx-auto mb-4">
                            <i class="fas fa-user text-white text-4xl"></i>
                        </div>
                        <h2 class="text-xl font-bold">{{ auth()->user()->nombre }}</h2>
                        <p class="text-gray-500">{{ auth()->user()->correo }}</p>
                        <span class="inline-block mt-2 px-3 py-1 bg-purple-100 text-purple-600 rounded-full text-sm">
                            <i class="fas fa-user-check mr-1"></i> Cliente
                        </span>
                    </div>
                    
                    <div class="border-t mt-6 pt-6">
                        <div class="space-y-3">
                            <div class="flex items-center gap-3">
                                <i class="fas fa-phone text-purple-600 w-5"></i>
                                <span class="text-gray-600">{{ $cliente->telefono ?? 'No registrado' }}</span>
                            </div>
                            <div class="flex items-center gap-3">
                                <i class="fas fa-calendar-alt text-purple-600 w-5"></i>
                                <span class="text-gray-600">Edad: {{ $cliente->edad ?? 'No registrada' }} años</span>
                            </div>
                            <div class="flex items-center gap-3">
                                <i class="fas fa-venus-mars text-purple-600 w-5"></i>
                                <span class="text-gray-600">Género: {{ $cliente->genero ?? 'No registrado' }}</span>
                            </div>
                            <div class="flex items-center gap-3">
                                <i class="fas fa-calendar-check text-purple-600 w-5"></i>
                                <span class="text-gray-600">Miembro desde: {{ auth()->user()->fecha_registro ? date('d/m/Y', strtotime(auth()->user()->fecha_registro)) : 'Reciente' }}</span>
                            </div>
                        </div>
                    </div>

                    <div class="border-t mt-6 pt-6">
                        <a href="{{ route('buscar') }}" class="block w-full gradient-bg text-white text-center py-2 rounded-lg font-semibold hover:opacity-90 transition">
                            <i class="fas fa-search mr-2"></i>Buscar productos
                        </a>
                    </div>
                </div>
            </div>

            <!-- Columna Derecha - Actividad -->
            <div class="lg:col-span-2 space-y-6">
                <!-- Estadísticas rápidas -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div class="bg-white rounded-xl shadow-md p-4 flex items-center gap-4">
                        <div class="bg-purple-100 p-3 rounded-full">
                            <i class="fas fa-star text-purple-600 text-xl"></i>
                        </div>
                        <div>
                            <p class="text-gray-500 text-sm">Mis opiniones</p>
                            <p class="text-2xl font-bold">{{ $misOpiniones->count() }}</p>
                        </div>
                    </div>
                    <div class="bg-white rounded-xl shadow-md p-4 flex items-center gap-4">
                        <div class="bg-blue-100 p-3 rounded-full">
                            <i class="fas fa-search text-blue-600 text-xl"></i>
                        </div>
                        <div>
                            <p class="text-gray-500 text-sm">Búsquedas realizadas</p>
                            <p class="text-2xl font-bold">{{ $misConsultas->count() }}</p>
                        </div>
                    </div>
                </div>

                <!-- Mis Opiniones -->
                <div class="bg-white rounded-xl shadow-md overflow-hidden">
                    <div class="bg-gray-50 px-6 py-4 border-b">
                        <h3 class="font-bold text-lg">
                            <i class="fas fa-star text-yellow-400 mr-2"></i>Mis opiniones
                        </h3>
                    </div>
                    <div class="divide-y divide-gray-100">
                        @forelse($misOpiniones as $opinion)
                        <div class="p-4 hover:bg-gray-50 transition">
                            <div class="flex justify-between items-start">
                                <div>
                                    <p class="font-medium text-gray-800">{{ $opinion->negocio_nombre }}</p>
                                    <div class="flex text-yellow-400 my-1">
                                        @for($i = 1; $i <= 5; $i++)
                                            @if($i <= $opinion->calificacion)
                                                <i class="fas fa-star text-sm"></i>
                                            @else
                                                <i class="far fa-star text-sm"></i>
                                            @endif
                                        @endfor
                                    </div>
                                    <p class="text-gray-600 text-sm mt-1">{{ $opinion->comentario }}</p>
                                </div>
                                <span class="text-gray-400 text-xs">{{ date('d/m/Y', strtotime($opinion->fecha)) }}</span>
                            </div>
                        </div>
                        @empty
                        <div class="p-8 text-center">
                            <i class="fas fa-star text-4xl text-gray-300 mb-2"></i>
                            <p class="text-gray-500">Aún no has escrito ninguna opinión</p>
                            <a href="{{ route('buscar') }}" class="mt-2 inline-block text-purple-600 text-sm">Califica una tienda →</a>
                        </div>
                        @endforelse
                    </div>
                </div>

                <!-- Mis Búsquedas Recientes -->
                <div class="bg-white rounded-xl shadow-md overflow-hidden">
                    <div class="bg-gray-50 px-6 py-4 border-b">
                        <h3 class="font-bold text-lg">
                            <i class="fas fa-history text-blue-500 mr-2"></i>Búsquedas recientes
                        </h3>
                    </div>
                    <div class="divide-y divide-gray-100">
                        @forelse($misConsultas as $consulta)
                        <div class="p-4 hover:bg-gray-50 transition">
                            <div class="flex justify-between items-center">
                                <div>
                                    <p class="font-medium text-gray-800">
                                        @if($consulta->producto_nombre)
                                            <i class="fas fa-box text-purple-500 mr-2"></i>{{ $consulta->producto_nombre }}
                                        @else
                                            <i class="fas fa-search text-gray-400 mr-2"></i>{{ $consulta->opcion ?? 'Búsqueda general' }}
                                        @endif
                                    </p>
                                    <p class="text-gray-500 text-xs mt-1">
                                        <i class="far fa-clock mr-1"></i>{{ date('d/m/Y H:i', strtotime($consulta->fecha_consulta)) }}
                                    </p>
                                </div>
                                @if($consulta->id_producto)
                                <a href="{{ route('producto.detalle', $consulta->id_producto) }}" class="text-purple-600 hover:text-purple-700 text-sm">
                                    Ver producto <i class="fas fa-arrow-right ml-1"></i>
                                </a>
                                @endif
                            </div>
                        </div>
                        @empty
                        <div class="p-8 text-center">
                            <i class="fas fa-search text-4xl text-gray-300 mb-2"></i>
                            <p class="text-gray-500">Aún no has realizado búsquedas</p>
                            <a href="{{ route('buscar') }}" class="mt-2 inline-block text-purple-600 text-sm">Buscar productos →</a>
                        </div>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection