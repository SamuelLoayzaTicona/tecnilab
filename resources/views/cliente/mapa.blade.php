@extends('layout.app')

@section('styles')
<!-- Leaflet CSS -->
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
<style>
    #map {
        height: 500px;
        width: 100%;
        border-radius: 16px;
        z-index: 1;
    }
    .leaflet-popup-content {
        min-width: 200px;
    }
    .tienda-popup h3 {
        font-size: 1rem;
        font-weight: bold;
        margin-bottom: 5px;
        color: #4a1d96;
    }
    .tienda-popup p {
        margin: 3px 0;
        font-size: 0.8rem;
    }
    .tienda-popup .telefono {
        color: #059669;
    }
    .tienda-popup .horario {
        color: #6b7280;
    }
    .btn-ver-productos {
        display: inline-block;
        margin-top: 8px;
        padding: 4px 12px;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        border-radius: 8px;
        font-size: 0.75rem;
        text-decoration: none;
    }
    .btn-ver-productos:hover {
        opacity: 0.9;
    }
</style>
@endsection

@section('content')
<div class="bg-gray-50 min-h-screen py-12">
    <div class="max-w-7xl mx-auto px-4">
        <!-- Header -->
        <div class="text-center mb-8">
            <h1 class="text-4xl font-bold mb-4">Mapa de <span class="text-purple-600">Tiendas Tecnológicas</span></h1>
            <p class="text-gray-600 text-lg">Encuentra tiendas de tecnología cerca de ti en La Paz</p>
        </div>

        <!-- Leyenda / Filtros rápidos -->
        <div class="bg-white rounded-xl shadow-md p-4 mb-6 flex flex-wrap gap-4 justify-between items-center">
            <div class="flex gap-4">
                <div class="flex items-center gap-2">
                    <div class="w-4 h-4 bg-purple-600 rounded-full"></div>
                    <span class="text-sm text-gray-600">Tiendas tecnológicas</span>
                </div>
                <div class="flex items-center gap-2">
                    <i class="fas fa-star text-yellow-400"></i>
                    <span class="text-sm text-gray-600">Mejor calificadas</span>
                </div>
            </div>
            <div class="text-sm text-gray-500">
                <i class="fas fa-info-circle"></i> Haz clic en los marcadores para ver detalles de la tienda
            </div>
        </div>

        <!-- Mapa -->
        <div class="bg-white rounded-xl shadow-lg overflow-hidden">
            <div id="map"></div>
        </div>

        <!-- Listado de tiendas -->
        <div class="mt-8">
            <h2 class="text-2xl font-bold mb-4">📋 Listado de tiendas</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                @forelse($negocios as $tienda)
                <div class="bg-white rounded-lg shadow-md p-4 hover:shadow-lg transition card-hover">
                    <div class="flex items-start gap-3">
                        <div class="text-3xl">
                            <i class="fas fa-store text-purple-600"></i>
                        </div>
                        <div class="flex-1">
                            <h3 class="font-bold text-lg">{{ $tienda->nombre }}</h3>
                            <p class="text-gray-500 text-sm">{{ $tienda->comerciante_nombre }}</p>
                            <p class="text-gray-600 text-sm mt-1">
                                <i class="fas fa-map-marker-alt text-purple-500 mr-1"></i>
                                {{ $tienda->zona }}, {{ $tienda->calle ?? $tienda->direccion ?? '' }}
                            </p>
                            <p class="text-gray-600 text-sm">
                                <i class="fas fa-phone text-green-500 mr-1"></i>
                                {{ $tienda->telefono ?? 'No disponible' }}
                            </p>
                            <p class="text-gray-500 text-xs mt-1">
                                <i class="far fa-clock"></i> {{ $tienda->horario_atencion ?? 'Consultar horario' }}
                            </p>
                            <a href="{{ route('buscar') }}?negocio={{ $tienda->id_negocio }}" class="inline-block mt-2 text-purple-600 text-sm hover:text-purple-700">
                                Ver productos de esta tienda →
                            </a>
                        </div>
                    </div>
                </div>
                @empty
                <div class="col-span-full text-center py-8">
                    <i class="fas fa-store-slash text-6xl text-gray-300 mb-4"></i>
                    <p class="text-gray-500">No hay tiendas registradas con ubicación disponible</p>
                </div>
                @endforelse
            </div>
        </div>

        <!-- Instrucciones -->
        <div class="mt-8 bg-blue-50 rounded-xl p-4 border border-blue-200">
            <div class="flex items-start gap-3">
                <i class="fas fa-lightbulb text-blue-500 text-xl mt-1"></i>
                <div>
                    <p class="text-blue-800 font-medium">📍 ¿Cómo usar el mapa?</p>
                    <p class="text-blue-700 text-sm mt-1">
                        - Puedes hacer zoom con la rueda del mouse o con los botones (+/-)<br>
                        - Haz clic en cualquier marcador para ver información de la tienda<br>
                        - Las tiendas están ubicadas en diferentes zonas de La Paz
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<!-- Leaflet JS -->
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Coordenadas del centro de La Paz
        const centroLat = {{ $centroLat }};
        const centroLng = {{ $centroLng }};
        
        // Inicializar el mapa
        var map = L.map('map').setView([centroLat, centroLng], 13);
        
        // Cargar tiles de OpenStreetMap (gratuito, sin API key)
        L.tileLayer('https://{s}.basemaps.cartocdn.com/light_all/{z}/{x}/{y}{r}.png', {
            attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> &copy; <a href="https://carto.com/attributions">CARTO</a>',
            subdomains: 'abcd',
            maxZoom: 19,
            minZoom: 11
        }).addTo(map);
        
        // Icono personalizado para las tiendas
        var tiendaIcon = L.divIcon({
            html: '<div style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); border-radius: 50%; width: 40px; height: 40px; display: flex; align-items: center; justify-content: center; box-shadow: 0 2px 5px rgba(0,0,0,0.2); border: 2px solid white;"><i class="fas fa-store" style="color: white; font-size: 18px;"></i></div>',
            iconSize: [40, 40],
            popupAnchor: [0, -20],
            className: 'custom-div-icon'
        });
        
        // Icono alternativo para tiendas destacadas
        var destacadoIcon = L.divIcon({
            html: '<div style="background: linear-gradient(135deg, #f59e0b 0%, #ef4444 100%); border-radius: 50%; width: 40px; height: 40px; display: flex; align-items: center; justify-content: center; box-shadow: 0 2px 5px rgba(0,0,0,0.2); border: 2px solid white;"><i class="fas fa-star" style="color: white; font-size: 18px;"></i></div>',
            iconSize: [40, 40],
            popupAnchor: [0, -20],
            className: 'custom-div-icon'
        });
        
        // Datos de las tiendas desde PHP
        const negocios = @json($negocios);
        
        // Agregar marcadores al mapa
        negocios.forEach(function(tienda) {
            if (tienda.latitud && tienda.longitud) {
                // Elegir icono según si tiene buenas calificaciones o no
                // (por simplicidad, usamos el mismo por ahora)
                var marker = L.marker([parseFloat(tienda.latitud), parseFloat(tienda.longitud)], {
                    icon: tiendaIcon
                }).addTo(map);
                
                // Contenido del popup
                var popupContent = `
                    <div class="tienda-popup" style="min-width: 200px;">
                        <h3><i class="fas fa-store"></i> ${tienda.nombre}</h3>
                        <p><i class="fas fa-map-marker-alt"></i> <strong>Zona:</strong> ${tienda.zona || 'No especificada'}</p>
                        <p><i class="fas fa-location-dot"></i> <strong>Dirección:</strong> ${tienda.calle || tienda.direccion || 'No disponible'}</p>
                        <p class="telefono"><i class="fas fa-phone"></i> <strong>Teléfono:</strong> ${tienda.telefono || 'No disponible'}</p>
                        <p class="horario"><i class="far fa-clock"></i> <strong>Horario:</strong> ${tienda.horario_atencion || 'Consultar'}</p>
                        <a href="/buscar?negocio=${tienda.id_negocio}" class="btn-ver-productos">
                            Ver productos <i class="fas fa-arrow-right"></i>
                        </a>
                    </div>
                `;
                
                marker.bindPopup(popupContent);
            }
        });
        
        // Si hay negocios, ajustar el mapa para mostrar todos los marcadores
        if (negocios.length > 0) {
            var bounds = L.latLngBounds();
            negocios.forEach(function(tienda) {
                if (tienda.latitud && tienda.longitud) {
                    bounds.extend([parseFloat(tienda.latitud), parseFloat(tienda.longitud)]);
                }
            });
            if (!bounds.isValid()) {
                bounds.extend([centroLat, centroLng]);
            }
            map.fitBounds(bounds, { padding: [30, 30] });
        }
        
        // Control de escala
        L.control.scale().addTo(map);
    });
</script>

<!-- Font Awesome para los iconos en el popup -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
@endsection