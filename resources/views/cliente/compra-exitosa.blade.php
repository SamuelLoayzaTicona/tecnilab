@extends('layout.app')

@section('content')
<div class="bg-gray-50 min-h-screen py-12">
    <div class="max-w-md mx-auto px-4">
        <div class="bg-white rounded-xl shadow-md p-8 text-center">
            <div class="w-20 h-20 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-4">
                <i class="fas fa-check-circle text-green-600 text-4xl"></i>
            </div>
            
            <h1 class="text-2xl font-bold text-green-600 mb-2">¡Compra exitosa!</h1>
            <p class="text-gray-600 mb-6">Tu compra ha sido registrada correctamente</p>
            
            <div class="bg-gray-100 rounded-lg p-4 mb-6">
                <p class="text-gray-500 text-sm">Código de compra</p>
                <p class="text-xl font-bold">{{ $codigo }}</p>
            </div>
            
            <!-- SIMULACIÓN DE QR -->
            <div class="bg-white border-2 border-purple-200 rounded-xl p-4 mb-6">
                <p class="text-gray-500 text-sm mb-2">Código para presentar en la tienda</p>
                <div class="bg-black w-48 h-48 mx-auto flex items-center justify-center rounded-lg">
                    <div class="bg-white p-4 rounded-lg">
                        <div class="grid grid-cols-3 gap-1">
                            @for($i = 0; $i < 9; $i++)
                                <div class="w-4 h-4 {{ rand(0,1) ? 'bg-black' : 'bg-white' }} border"></div>
                            @endfor
                        </div>
                        <p class="text-xs text-center mt-2 font-mono">{{ substr($codigo, -8) }}</p>
                    </div>
                </div>
                <p class="text-xs text-gray-400 mt-2">Código: {{ $codigo }}</p>
            </div>
            
            <div class="flex gap-3">
                <a href="{{ route('mis-compras') }}" class="flex-1 bg-purple-600 text-white py-2 rounded-lg font-semibold hover:bg-purple-700">
                    Ver mis compras
                </a>
                <a href="{{ route('home') }}" class="flex-1 bg-gray-200 text-gray-700 py-2 rounded-lg font-semibold hover:bg-gray-300">
                    Seguir comprando
                </a>
            </div>
        </div>
    </div>
</div>
@endsection