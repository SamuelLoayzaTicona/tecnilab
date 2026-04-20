@extends('layout.app')

@section('content')
<div class="min-h-screen flex items-center justify-center py-12 px-4 sm:px-6 lg:px-8 bg-gray-50">
    <div class="max-w-md w-full space-y-8 bg-white p-8 rounded-2xl shadow-xl">
        <div class="text-center">
            <div class="gradient-bg w-16 h-16 rounded-2xl flex items-center justify-center mx-auto mb-4">
                <i class="fas fa-microchip text-white text-3xl"></i>
            </div>
            <h2 class="text-3xl font-bold text-gray-900">Crear cuenta</h2>
            <p class="mt-2 text-gray-600">Regístrate en SIPTEL</p>
        </div>
        
        <form method="POST" action="{{ route('register') }}">
            @csrf
            
            @if($errors->any())
                <div class="bg-red-50 border border-red-200 text-red-600 px-4 py-3 rounded-lg">
                    @foreach($errors->all() as $error)
                        <p>{{ $error }}</p>
                    @endforeach
                </div>
            @endif
            
            <div class="space-y-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Nombre completo *</label>
                    <input type="text" name="nombre" required value="{{ old('nombre') }}" class="w-full px-4 py-3 border rounded-lg">
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Correo electrónico *</label>
                    <input type="email" name="correo" required value="{{ old('correo') }}" class="w-full px-4 py-3 border rounded-lg">
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Contraseña *</label>
                    <input type="password" name="contrasena" required class="w-full px-4 py-3 border rounded-lg">
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Confirmar contraseña *</label>
                    <input type="password" name="contrasena_confirmation" required class="w-full px-4 py-3 border rounded-lg">
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Tipo de cuenta *</label>
                    <select name="rol" id="rol" required class="w-full px-4 py-3 border rounded-lg">
                        <option value="cliente">Cliente - Buscar y comparar productos</option>
                        <option value="comerciante">Comerciante - Gestionar mi tienda</option>
                    </select>
                </div>
                
                <!-- Campos para CLIENTE (edad, género, teléfono) -->
                <div id="cliente-fields">
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Edad</label>
                            <input type="number" name="edad" value="{{ old('edad') }}" class="w-full px-4 py-3 border rounded-lg">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Género</label>
                            <select name="genero" class="w-full px-4 py-3 border rounded-lg">
                                <option value="">Seleccionar</option>
                                <option value="Masculino">Masculino</option>
                                <option value="Femenino">Femenino</option>
                                <option value="Otro">Otro</option>
                            </select>
                        </div>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Teléfono</label>
                        <input type="text" name="telefono" value="{{ old('telefono') }}" class="w-full px-4 py-3 border rounded-lg">
                    </div>
                </div>
                
                <!-- Campos para COMERCIANTE (nombre_tienda, telefono_contacto) -->
                <div id="comerciante-fields" style="display: none;">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Nombre de la tienda</label>
                        <input type="text" name="nombre_tienda" value="{{ old('nombre_tienda') }}" class="w-full px-4 py-3 border rounded-lg">
                        <p class="text-xs text-gray-500 mt-1">Puedes completar más detalles después</p>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Teléfono de contacto</label>
                        <input type="text" name="telefono_contacto" value="{{ old('telefono_contacto') }}" class="w-full px-4 py-3 border rounded-lg">
                    </div>
                </div>
            </div>
            
            <button type="submit" class="w-full gradient-bg text-white py-3 rounded-lg font-semibold">
                Registrarse
            </button>
        </form>
        
        <p class="text-center text-gray-600">
            ¿Ya tienes cuenta? <a href="{{ route('login') }}" class="text-purple-600 font-semibold">Inicia sesión</a>
        </p>
    </div>
</div>

<script>
    const rolSelect = document.getElementById('rol');
    const clienteFields = document.getElementById('cliente-fields');
    const comercianteFields = document.getElementById('comerciante-fields');
    
    function toggleFields() {
        if (rolSelect.value === 'comerciante') {
            clienteFields.style.display = 'none';
            comercianteFields.style.display = 'block';
        } else {
            clienteFields.style.display = 'block';
            comercianteFields.style.display = 'none';
        }
    }
    
    rolSelect.addEventListener('change', toggleFields);
    toggleFields();
</script>
@endsection