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
                <a href="{{ route('admin.productos') }}" class="flex items-center space-x-3 px-4 py-3 rounded-lg text-gray-700 hover:bg-gray-100 mb-2">
                    <i class="fas fa-box"></i>
                    <span>Productos</span>
                </a>
                <a href="{{ route('admin.negocios') }}" class="flex items-center space-x-3 px-4 py-3 rounded-lg text-gray-700 hover:bg-gray-100 mb-2">
                    <i class="fas fa-store"></i>
                    <span>Negocios</span>
                </a>
                <a href="{{ route('admin.auditoria') }}" class="flex items-center space-x-3 px-4 py-3 rounded-lg sidebar-active">
                    <i class="fas fa-history"></i>
                    <span>Auditoría</span>
                </a>
            </nav>
        </div>

        <!-- Main Content -->
        <div class="flex-1 p-8">
            <h1 class="text-3xl font-bold mb-8">Auditoría del Sistema</h1>

            <div class="bg-white rounded-xl shadow-sm overflow-hidden">
                <table class="w-full">
                    <thead class="bg-gray-50 border-b">
                        <tr>
                            <th class="text-left px-6 py-4 text-gray-600 font-semibold">Usuario</th>
                            <th class="text-left px-6 py-4 text-gray-600 font-semibold">Acción</th>
                            <th class="text-left px-6 py-4 text-gray-600 font-semibold">Tabla afectada</th>
                            <th class="text-left px-6 py-4 text-gray-600 font-semibold">Valor anterior</th>
                            <th class="text-left px-6 py-4 text-gray-600 font-semibold">Valor nuevo</th>
                            <th class="text-left px-6 py-4 text-gray-600 font-semibold">IP</th>
                            <th class="text-left px-6 py-4 text-gray-600 font-semibold">Fecha</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @forelse($registros as $r)
                        <tr class="hover:bg-gray-50">
                            <td class="px-6 py-4 text-sm">{{ $r->nombre ?? 'Sistema' }}</td>
                            <td class="px-6 py-4">
                                <span class="px-2 py-1 rounded text-xs font-semibold
                                    {{ $r->accion === 'INSERT' ? 'bg-green-100 text-green-700' : '' }}
                                    {{ $r->accion === 'UPDATE' ? 'bg-yellow-100 text-yellow-700' : '' }}
                                    {{ $r->accion === 'DELETE' ? 'bg-red-100 text-red-700' : '' }}">
                                    {{ $r->accion }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-sm">{{ $r->tabla_afectada }}</td>
                            <td class="px-6 py-4 text-sm text-gray-500">{{ $r->valor_anterior ?? '-' }}</td>
                            <td class="px-6 py-4 text-sm text-gray-500">{{ $r->valor_nuevo ?? '-' }}</td>
                            <td class="px-6 py-4 text-sm text-gray-500">{{ $r->ip_address ?? '-' }}</td>
                            <td class="px-6 py-4 text-sm text-gray-500">{{ $r->fecha }}</td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="7" class="px-6 py-8 text-center text-gray-400">
                                <i class="fas fa-history text-4xl mb-3 block"></i>
                                No hay registros de auditoría aún
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>

                <!-- Paginación -->
                <div class="px-6 py-4 border-t">
                    {{ $registros->links() }}
                </div>
            </div>
        </div>
    </div>
</div>
@endsection