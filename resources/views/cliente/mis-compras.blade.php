@extends('layout.app')

@section('content')
<div class="bg-gray-50 min-h-screen py-12">
    <div class="max-w-7xl mx-auto px-4">
        <h1 class="text-3xl font-bold mb-8">Mis compras</h1>
        
        @if($compras->count() > 0)
            <div class="grid gap-4">
                @foreach($compras as $compra)
                <div class="bg-white rounded-xl shadow-md p-6">
                    <div class="flex justify-between items-start">
                        <div>
                            <h3 class="font-bold text-lg">{{ $compra->producto_nombre }}</h3>
                            <p class="text-gray-500">{{ $compra->marca }}</p>
                            <p class="text-gray-600 text-sm mt-1">Tienda: {{ $compra->negocio_nombre }}</p>
                            <p class="text-gray-500 text-sm">Código: {{ $compra->codigo }}</p>
                        </div>
                        <div class="text-right">
                            <p class="text-2xl font-bold text-purple-600">Bs. {{ number_format($compra->precio, 2) }}</p>
                            <span class="inline-block px-2 py-1 bg-green-100 text-green-600 rounded-full text-xs mt-2">
                                {{ $compra->estado }}
                            </span>
                            <p class="text-gray-400 text-xs mt-2">{{ date('d/m/Y H:i', strtotime($compra->fecha)) }}</p>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        @else
            <div class="bg-white rounded-xl shadow-md p-12 text-center">
                <i class="fas fa-shopping-cart text-6xl text-gray-300 mb-4"></i>
                <p class="text-gray-500 text-lg">No has realizado ninguna compra</p>
                <a href="{{ route('buscar') }}" class="mt-4 inline-block gradient-bg text-white px-6 py-2 rounded-lg">
                    Ver productos
                </a>
            </div>
        @endif
    </div>
</div>
@endsection