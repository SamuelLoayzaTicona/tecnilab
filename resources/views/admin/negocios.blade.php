@extends('layout.app')

@section('content')
<div class="bg-gray-100 min-h-screen">
    <div class="flex">
        <!-- Sidebar -->
        <div class="w-64 bg-white shadow-lg min-h-screen">
            <div class="p-6 border-b">
                <div class="flex items-center space-x-2">
                    <div class="gradient-bg w-10 h-10 rounded-xl flex items-center justify-center">
                        <i class="fas fa-microchip text-white"></i>
                    </div>
                    <span class="font-bold text-xl">Panel Admin</span>
                </div>
            </div>
            <nav class="p-4">
                <a href="{{ route('admin.dashboard') }}" class="flex items-center space-x-3 px-4 py-3 rounded-lg text-gray-700 hover:bg-gray-100 mb-2">
                    <i class="fas fa-chart-line"></i>
                    <span>Dashboard</span>
                </a>
                <a href="{{ route('admin.usuarios') }}" class="flex items-center space-x-3 px-4 py-3 rounded-lg text-gray-700 hover:bg-gray-100 mb-2">
                    <i class="fas fa-users"></i>
                    <span>Usuarios</span>
                </a>
                <a href="{{ route('admin.productos') }}" class="flex items-center space-x-3 px-4 py-3 rounded-lg text-gray-700 hover:bg-gray-100 mb-2">
                    <i class="fas fa-box"></i>
                    <span>Productos</span>
                </a>
                <a href="{{ route('admin.negocios') }}" class="flex items-center space-x-3 px-4 py-3 rounded-lg sidebar-active mb-2">
                    <i class="fas fa-store"></i>
                    <span>Negocios</span>
                </a>
                <a href="{{ route('admin.auditoria') }}" class="flex items-center space-x-3 px-4 py-3 rounded-lg text-gray-700 hover:bg-gray-100">
                    <i class="fas fa-history"></i>
                    <span>Auditoría</span>
                </a>
            </nav>
        </div>

        <!-- Main Content -->
        <div class="flex-1 p-8">
            <div class="flex justify-between items-center mb-8">
                <h1 class="text-3xl font-bold">Gestión de Negocios</h1>
                <button onclick="document.getElementById('modalNegocio').classList.remove('hidden')"
                    class="gradient-bg text-white px-6 py-2 rounded-lg font-semibold">
                    <i class="fas fa-plus mr-2"></i>Nuevo Negocio
                </button>
            </div>

            @if(session('success'))
            <div class="bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded-lg mb-6">
                {{ session('success') }}
            </div>
            @endif

            @if(session('error'))
            <div class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-lg mb-6">
                {{ session('error') }}
            </div>
            @endif

            <!-- Tabla de negocios -->
            <div class="bg-white rounded-xl shadow-sm overflow-hidden">
                <table class="w-full">
                    <thead class="bg-gray-50 border-b">
                        <tr>
                            <th class="text-left px-6 py-4 text-gray-600 font-semibold">ID</th>
                            <th class="text-left px-6 py-4 text-gray-600 font-semibold">Nombre</th>
                            <th class="text-left px-6 py-4 text-gray-600 font-semibold">Comerciante</th>
                            <th class="text-left px-6 py-4 text-gray-600 font-semibold">Teléfono</th>
                            <th class="text-left px-6 py-4 text-gray-600 font-semibold">Horario</th>
                            <th class="text-left px-6 py-4 text-gray-600 font-semibold">Zona</th>
                            <th class="text-left px-6 py-4 text-gray-600 font-semibold">Acciones</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @forelse($negocios as $negocio)
                        <tr class="hover:bg-gray-50">
                            <td class="px-6 py-4 text-sm">{{ $negocio->id_negocio }}</td>
                            <td class="px-6 py-4 font-medium">{{ $negocio->nombre }}</td>
                            <td class="px-6 py-4 text-sm text-gray-600">{{ $negocio->comerciante_nombre }}</td>
                            <td class="px-6 py-4 text-sm">{{ $negocio->telefono ?? '-' }}</td>
                            <td class="px-6 py-4 text-sm">{{ $negocio->horario_atencion ?? '-' }}</td>
                            <td class="px-6 py-4 text-sm">{{ $negocio->zona ?? '-' }}</td>
                            <td class="px-6 py-4">
                                <div class="flex space-x-2">
                                    <button onclick='editarNegocio(@json($negocio))'
                                        class="text-blue-600 hover:text-blue-800 text-sm font-medium">
                                        <i class="fas fa-edit"></i>
                                    </button>
                                    <form method="POST" action="{{ route('admin.negocio.delete', $negocio->id_negocio) }}"
                                        onsubmit="return confirm('¿Eliminar este negocio?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-red-600 hover:text-red-800">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="7" class="px-6 py-8 text-center text-gray-400">
                                <i class="fas fa-store text-4xl mb-3 block"></i>
                                No hay negocios registrados
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Modal NUEVO Negocio -->
<div id="modalNegocio" class="hidden fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
    <div class="bg-white rounded-xl p-8 w-full max-w-lg">
        <h3 class="text-xl font-bold mb-6">Nuevo Negocio</h3>
        <form method="POST" action="{{ route('admin.negocio.store') }}">
            @csrf
            <div class="space-y-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Nombre *</label>
                    <input type="text" name="nombre" required class="w-full px-4 py-2 border rounded-lg">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Comerciante *</label>
                    <select name="id_comerciante" required class="w-full px-4 py-2 border rounded-lg">
                        <option value="">Seleccionar comerciante</option>
                        @foreach($comerciantes as $c)
                        <option value="{{ $c->id_comerciante }}">{{ $c->nombre }} - {{ $c->nombre_tienda }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Teléfono</label>
                    <input type="text" name="telefono" class="w-full px-4 py-2 border rounded-lg">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Dirección</label>
                    <input type="text" name="direccion" class="w-full px-4 py-2 border rounded-lg">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Horario de atención</label>
                    <input type="text" name="horario_atencion" placeholder="Ej: Lun-Vie 9:00-19:00" class="w-full px-4 py-2 border rounded-lg">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Ubicación</label>
                    <select name="id_ubicacion" class="w-full px-4 py-2 border rounded-lg">
                        <option value="">Sin ubicación</option>
                        @foreach($ubicaciones as $u)
                        <option value="{{ $u->id_ubicacion }}">{{ $u->zona }} - {{ $u->calle }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div class="flex justify-end space-x-3 mt-6">
                <button type="button" onclick="document.getElementById('modalNegocio').classList.add('hidden')"
                    class="px-6 py-2 border rounded-lg text-gray-700">Cancelar</button>
                <button type="submit" class="gradient-bg text-white px-6 py-2 rounded-lg font-semibold">Guardar</button>
            </div>
        </form>
    </div>
</div>

<!-- Modal EDITAR Negocio -->
<div id="modalEditarNegocio" class="hidden fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
    <div class="bg-white rounded-xl p-8 w-full max-w-lg max-h-[90vh] overflow-y-auto">
        <h3 class="text-xl font-bold mb-6">Editar Negocio</h3>
        <form method="POST" id="formEditarNegocio">
            @csrf
            @method('PUT')
            <div class="space-y-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Nombre *</label>
                    <input type="text" name="nombre" id="editNombre" required class="w-full px-4 py-2 border rounded-lg">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Comerciante *</label>
                    <select name="id_comerciante" id="editComerciante" required class="w-full px-4 py-2 border rounded-lg">
                        <option value="">Seleccionar comerciante</option>
                        @foreach($comerciantes as $c)
                        <option value="{{ $c->id_comerciante }}">{{ $c->nombre }} - {{ $c->nombre_tienda }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Teléfono</label>
                    <input type="text" name="telefono" id="editTelefono" class="w-full px-4 py-2 border rounded-lg">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Dirección</label>
                    <input type="text" name="direccion" id="editDireccion" class="w-full px-4 py-2 border rounded-lg">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Horario de atención</label>
                    <input type="text" name="horario_atencion" id="editHorario" placeholder="Ej: Lun-Vie 9:00-19:00" class="w-full px-4 py-2 border rounded-lg">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Ubicación</label>
                    <select name="id_ubicacion" id="editUbicacion" class="w-full px-4 py-2 border rounded-lg">
                        <option value="">Sin ubicación</option>
                        @foreach($ubicaciones as $u)
                        <option value="{{ $u->id_ubicacion }}">{{ $u->zona }} - {{ $u->calle }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div class="flex justify-end space-x-3 mt-6">
                <button type="button" onclick="document.getElementById('modalEditarNegocio').classList.add('hidden')"
                    class="px-6 py-2 border rounded-lg text-gray-700">Cancelar</button>
                <button type="submit" class="gradient-bg text-white px-6 py-2 rounded-lg font-semibold">Actualizar</button>
            </div>
        </form>
    </div>
</div>

<script>
function editarNegocio(negocio) {
    document.getElementById('editNombre').value = negocio.nombre;
    document.getElementById('editComerciante').value = negocio.id_comerciante || '';
    document.getElementById('editTelefono').value = negocio.telefono || '';
    document.getElementById('editDireccion').value = negocio.direccion || '';
    document.getElementById('editHorario').value = negocio.horario_atencion || '';
    document.getElementById('editUbicacion').value = negocio.id_ubicacion || '';
    document.getElementById('formEditarNegocio').action = '{{ url("/admin/negocio") }}/' + negocio.id_negocio;
    document.getElementById('modalEditarNegocio').classList.remove('hidden');
}
</script>
@endsection