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
                <a href="{{ route('admin.usuarios') }}" class="flex items-center space-x-3 px-4 py-3 rounded-lg sidebar-active mb-2">
                    <i class="fas fa-users"></i>
                    <span>Usuarios</span>
                </a>
                <a href="{{ route('admin.productos') }}" class="flex items-center space-x-3 px-4 py-3 rounded-lg text-gray-700 hover:bg-gray-100 mb-2">
                    <i class="fas fa-box"></i>
                    <span>Productos</span>
                </a>
                <a href="{{ route('admin.negocios') }}" class="flex items-center space-x-3 px-4 py-3 rounded-lg text-gray-700 hover:bg-gray-100 mb-2">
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
            <h1 class="text-3xl font-bold mb-4">Gestión de Usuarios</h1>
            <p class="text-gray-600 mb-6">Administra todos los usuarios del sistema</p>

            <!-- Stats por rol -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-8">
                <div class="bg-blue-50 rounded-lg p-4 border border-blue-200">
                    <div class="flex items-center gap-3">
                        <i class="fas fa-user text-blue-600 text-2xl"></i>
                        <div>
                            <p class="text-sm text-blue-600">Clientes</p>
                            <p class="text-2xl font-bold text-blue-700">{{ $statsRoles['clientes'] }}</p>
                        </div>
                    </div>
                </div>
                <div class="bg-green-50 rounded-lg p-4 border border-green-200">
                    <div class="flex items-center gap-3">
                        <i class="fas fa-store text-green-600 text-2xl"></i>
                        <div>
                            <p class="text-sm text-green-600">Comerciantes</p>
                            <p class="text-2xl font-bold text-green-700">{{ $statsRoles['comerciantes'] }}</p>
                        </div>
                    </div>
                </div>
                <div class="bg-purple-50 rounded-lg p-4 border border-purple-200">
                    <div class="flex items-center gap-3">
                        <i class="fas fa-shield-alt text-purple-600 text-2xl"></i>
                        <div>
                            <p class="text-sm text-purple-600">Administradores</p>
                            <p class="text-2xl font-bold text-purple-700">{{ $statsRoles['admins'] }}</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Tabla de usuarios -->
            <div class="bg-white rounded-xl shadow-sm overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="w-full">
                        <thead class="bg-gray-100">
                            <tr>
                                <th class="px-4 py-3 text-left text-sm font-semibold">ID</th>
                                <th class="px-4 py-3 text-left text-sm font-semibold">Nombre</th>
                                <th class="px-4 py-3 text-left text-sm font-semibold">Correo</th>
                                <th class="px-4 py-3 text-left text-sm font-semibold">Rol</th>
                                <th class="px-4 py-3 text-left text-sm font-semibold">Detalles</th>
                                <th class="px-4 py-3 text-left text-sm font-semibold">Registro</th>
                                <th class="px-4 py-3 text-left text-sm font-semibold">Acciones</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            @forelse($usuarios as $user)
                            <tr class="hover:bg-gray-50">
                                <td class="px-4 py-3">{{ $user->id_usuario }}</td>
                                <td class="px-4 py-3 font-medium">{{ $user->nombre }}</td>
                                <td class="px-4 py-3">{{ $user->correo }}</td>
                                <td class="px-4 py-3">
                                    @if($user->rol === 'admin')
                                        <span class="px-2 py-1 bg-purple-100 text-purple-600 rounded-full text-xs">
                                            <i class="fas fa-shield-alt mr-1"></i> Admin
                                        </span>
                                    @elseif($user->rol === 'comerciante')
                                        <span class="px-2 py-1 bg-green-100 text-green-600 rounded-full text-xs">
                                            <i class="fas fa-store mr-1"></i> Comerciante
                                        </span>
                                    @else
                                        <span class="px-2 py-1 bg-blue-100 text-blue-600 rounded-full text-xs">
                                            <i class="fas fa-user mr-1"></i> Cliente
                                        </span>
                                    @endif
                                </td>
                                <td class="px-4 py-3 text-sm">
                                    @if($user->rol === 'cliente')
                                        <span class="text-gray-600">Edad: {{ $user->edad ?? 'N/A' }}</span><br>
                                        <span class="text-gray-600">Género: {{ $user->genero ?? 'N/A' }}</span><br>
                                        <span class="text-gray-600">Tel: {{ $user->cliente_telefono ?? 'N/A' }}</span>
                                    @elseif($user->rol === 'comerciante')
                                        <span class="text-gray-600">Tienda: {{ $user->nombre_tienda ?? 'N/A' }}</span><br>
                                        <span class="text-gray-600">Contacto: {{ $user->telefono_contacto ?? 'N/A' }}</span>
                                    @else
                                        <span class="text-gray-600">Rol Admin: {{ $user->admin_rol ?? 'N/A' }}</span><br>
                                        <span class="text-gray-600">Nivel: {{ $user->nivel_acceso ?? 'N/A' }}</span>
                                    @endif
                                </td>
                                <td class="px-4 py-3 text-sm">{{ date('d/m/Y', strtotime($user->fecha_registro)) }}</td>
                                <td class="px-4 py-3">
                                    <button onclick="eliminarUsuario({{ $user->id_usuario }}, '{{ $user->nombre }}')" class="text-red-600 hover:text-red-700">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="7" class="px-4 py-8 text-center text-gray-500">No hay usuarios registrados</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Paginación -->
            <div class="mt-6">
                {{ $usuarios->links() }}
            </div>
        </div>
    </div>
</div>

<script>
function eliminarUsuario(id, nombre) {
    if(confirm(`¿Eliminar al usuario "${nombre}"? Esta acción no se puede deshacer.`)) {
        const form = document.createElement('form');
        form.method = 'POST';
        form.action = `/admin/usuario/${id}`;
        form.innerHTML = '@csrf @method("DELETE")';
        document.body.appendChild(form);
        form.submit();
    }
}
</script>
@endsection