@extends('layout.app')

@section('content')
<div class="min-h-screen flex items-center justify-center py-12 px-4 sm:px-6 lg:px-8 bg-gray-50">
    <div class="max-w-md w-full space-y-8 bg-white p-8 rounded-2xl shadow-xl">
        <div class="text-center">
            <div class="gradient-bg w-16 h-16 rounded-2xl flex items-center justify-center mx-auto mb-4">
                <i class="fas fa-microchip text-white text-3xl"></i>
            </div>
            <h2 class="text-3xl font-bold text-gray-900">Bienvenido a SIPTEL</h2>
            <p class="mt-2 text-gray-600">Sistema de Información de Productos Tecnológicos</p>
        </div>
        
        <form class="mt-8 space-y-6" method="POST" action="{{ route('login') }}">
            @csrf
            
            @if($errors->any())
                <div class="bg-red-50 border border-red-200 text-red-600 px-4 py-3 rounded-lg">
                    {{ $errors->first() }}
                </div>
            @endif
            
            <div class="space-y-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Correo electrónico</label>
                    <input type="email" name="correo" required class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Contraseña</label>
                    <input type="password" name="contrasena" required class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent">
                </div>
            </div>
            
            <button type="submit" class="w-full gradient-bg text-white py-3 rounded-lg font-semibold hover:opacity-90 transition">
                Iniciar sesión
            </button>
        </form>
        
        <p class="text-center text-gray-600">
            ¿No tienes cuenta? <a href="{{ route('register') }}" class="text-purple-600 font-semibold">Regístrate aquí</a>
        </p>
        
        <div class="text-center text-sm text-gray-500">
            <p>Cuentas de prueba:</p>
            <p>Admin: admin@tecnilab.com / 123</p>
            <p>Cliente: carlos@gmail.com / 123</p>
        </div>
    </div>
</div>
@endsection