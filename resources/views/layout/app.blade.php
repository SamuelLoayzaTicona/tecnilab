<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>SIPTEL - {{ $titulo ?? 'Sistema de Información de Productos Tecnológicos en La Paz' }}</title>
    
    <!-- TailwindCSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    
    <style>
        * { font-family: 'Inter', sans-serif; }
        .gradient-bg {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }
        .card-hover {
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }
        .card-hover:hover {
            transform: translateY(-5px);
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1);
        }
        .sidebar-active {
            background: linear-gradient(90deg, #667eea 0%, #764ba2 100%);
            color: white;
        }
        .rating-star {
            color: #fbbf24;
        }
    </style>
    @stack('styles')
</head>
<body class="bg-gray-50">

    <!-- NAVBAR -->
    <nav class="bg-white shadow-md sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-16">
                <div class="flex items-center">
                    <a href="{{ route('home') }}" class="flex items-center space-x-2">
                        <div class="gradient-bg w-10 h-10 rounded-xl flex items-center justify-center">
                            <i class="fas fa-microchip text-white text-xl"></i>
                        </div>
                        <span class="text-2xl font-bold bg-gradient-to-r from-purple-600 to-blue-600 bg-clip-text text-transparent">SIPTEL</span>
                    </a>
                </div>
                
                <div class="hidden md:flex items-center space-x-6">
                    <a href="{{ route('home') }}" class="text-gray-700 hover:text-purple-600 transition">Inicio</a>
                    <a href="{{ route('buscar') }}" class="text-gray-700 hover:text-purple-600 transition">Productos</a>
                    <a href="{{ route('comparar') }}" class="text-gray-700 hover:text-purple-600 transition">Comparar</a>
                    <a href="{{ route('mapa') }}" class="text-gray-700 hover:text-purple-600 transition">Mapa de tiendas</a>
                </div>
                
                <div class="flex items-center space-x-4">
                    @auth
                        @if(auth()->user()->rol === 'admin')
                            <a href="{{ route('admin.dashboard') }}" class="bg-purple-600 text-white px-4 py-2 rounded-lg hover:bg-purple-700 transition">
                                <i class="fas fa-chart-line mr-2"></i>Panel Admin
                            </a>
                        @elseif(auth()->user()->rol === 'comerciante')
                            <a href="{{ route('comerciante.dashboard') }}" class="bg-green-600 text-white px-4 py-2 rounded-lg hover:bg-green-700 transition">
                                <i class="fas fa-store mr-2"></i>Mi Tienda
                            </a>
                        @else
                            <a href="{{ route('cliente.dashboard') }}" class="text-gray-700 hover:text-purple-600">
                                <i class="fas fa-user-circle text-2xl"></i>
                            </a>
                        @endif
                        <form action="{{ route('logout') }}" method="POST" class="inline">
                            @csrf
                            <button type="submit" class="text-red-600 hover:text-red-700">
                                <i class="fas fa-sign-out-alt"></i> Salir
                            </button>
                        </form>
                    @else
                        <a href="{{ route('login') }}" class="text-purple-600 font-semibold hover:text-purple-700">Iniciar sesión</a>
                        <a href="{{ route('register') }}" class="gradient-bg text-white px-5 py-2 rounded-lg hover:opacity-90 transition">Registrarse</a>
                    @endauth
                </div>
            </div>
        </div>
    </nav>

    <main>
        @if(session('success'))
            <div class="max-w-7xl mx-auto px-4 mt-4">
                <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative">
                    {{ session('success') }}
                </div>
            </div>
        @endif
        
        @if(session('error'))
            <div class="max-w-7xl mx-auto px-4 mt-4">
                <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative">
                    {{ session('error') }}
                </div>
            </div>
        @endif
        
        @yield('content')
    </main>

    <footer class="bg-gray-900 text-white mt-20">
        <div class="max-w-7xl mx-auto px-4 py-12">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
                <div>
                    <div class="flex items-center space-x-2 mb-4">
                        <div class="gradient-bg w-10 h-10 rounded-xl flex items-center justify-center">
                            <i class="fas fa-microchip text-white text-xl"></i>
                        </div>
                        <span class="text-xl font-bold">SIPTEL</span>
                    </div>
                    <p class="text-gray-400">Sistema de Información de Productos Tecnológicos en La Paz</p>
                </div>
                <div>
                    <h3 class="font-semibold text-lg mb-4">Enlaces rápidos</h3>
                    <ul class="space-y-2 text-gray-400">
                        <li><a href="{{ route('buscar') }}" class="hover:text-white">Buscar productos</a></li>
                        <li><a href="{{ route('comparar') }}" class="hover:text-white">Comparar precios</a></li>
                        <li><a href="{{ route('mapa') }}" class="hover:text-white">Mapa de tiendas</a></li>
                    </ul>
                </div>
                <div>
                    <h3 class="font-semibold text-lg mb-4">Categorías</h3>
                    <ul class="space-y-2 text-gray-400">
                        <li><a href="#" class="hover:text-white">Cargadores</a></li>
                        <li><a href="#" class="hover:text-white">Audífonos</a></li>
                        <li><a href="#" class="hover:text-white">Memorias USB</a></li>
                        <li><a href="#" class="hover:text-white">Power Banks</a></li>
                    </ul>
                </div>
                <div>
                    <h3 class="font-semibold text-lg mb-4">Contacto</h3>
                    <ul class="space-y-2 text-gray-400">
                        <li><i class="fas fa-envelope mr-2"></i> info@siptel.com</li>
                        <li><i class="fas fa-phone mr-2"></i> +591 2 1234567</li>
                        <li><i class="fas fa-map-marker-alt mr-2"></i> La Paz, Bolivia</li>
                    </ul>
                </div>
            </div>
            <div class="border-t border-gray-800 mt-8 pt-8 text-center text-gray-400">
                <p>&copy; 2026 SIPTEL - Sistema de Información de Productos Tecnológicos en La Paz</p>
                <p class="text-sm mt-2">Cumple con Ley N° 453 de Derechos del Consumidor y Ley N° 164 de Telecomunicaciones</p>
            </div>
        </div>
    </footer>

    @stack('scripts')
</body>
</html>