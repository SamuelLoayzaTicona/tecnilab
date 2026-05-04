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
                <a href="{{ route('admin.dashboard') }}" class="flex items-center space-x-3 px-4 py-3 rounded-lg sidebar-active mb-2">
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
            <h1 class="text-3xl font-bold mb-8">Dashboard</h1>

            <!-- Stats Cards con datos reales -->
            <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
                <div class="bg-white rounded-xl shadow-sm p-6">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-gray-500 text-sm">Productos</p>
                            <p class="text-3xl font-bold">{{ $stats['productos'] }}</p>
                        </div>
                        <div class="bg-purple-100 p-3 rounded-full">
                            <i class="fas fa-box text-purple-600 text-xl"></i>
                        </div>
                    </div>
                </div>
                <div class="bg-white rounded-xl shadow-sm p-6">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-gray-500 text-sm">Negocios</p>
                            <p class="text-3xl font-bold">{{ $stats['negocios'] }}</p>
                        </div>
                        <div class="bg-blue-100 p-3 rounded-full">
                            <i class="fas fa-store text-blue-600 text-xl"></i>
                        </div>
                    </div>
                </div>
                <div class="bg-white rounded-xl shadow-sm p-6">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-gray-500 text-sm">Usuarios</p>
                            <p class="text-3xl font-bold">{{ $stats['usuarios'] }}</p>
                        </div>
                        <div class="bg-green-100 p-3 rounded-full">
                            <i class="fas fa-users text-green-600 text-xl"></i>
                        </div>
                    </div>
                </div>
                <div class="bg-white rounded-xl shadow-sm p-6">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-gray-500 text-sm">Opiniones</p>
                            <p class="text-3xl font-bold">{{ $stats['opiniones'] }}</p>
                        </div>
                        <div class="bg-yellow-100 p-3 rounded-full">
                            <i class="fas fa-star text-yellow-600 text-xl"></i>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Actividad reciente real de auditoría -->
            <div class="bg-white rounded-xl shadow-sm p-6">
                <h2 class="text-xl font-bold mb-4">Actividad reciente</h2>
                <div class="space-y-3">
                    @forelse($actividadReciente as $actividad)
                    <div class="flex items-center justify-between py-2 border-b">
                        <div>
                            <p class="font-medium">{{ $actividad->accion }} en {{ $actividad->tabla_afectada }}</p>
                            <p class="text-sm text-gray-500">por {{ $actividad->nombre ?? 'Sistema' }}</p>
                        </div>
                        <span class="text-sm text-gray-400">{{ $actividad->fecha }}</span>
                    </div>
                    @empty
                    <p class="text-gray-400 text-center py-4">No hay actividad reciente registrada</p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</div>
@endsection