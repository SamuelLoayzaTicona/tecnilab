@extends('layout.app')

@section('content')
<div class="bg-gray-50 min-h-screen py-8">
    <div class="max-w-7xl mx-auto px-4">
        <!-- Header -->
        <div class="mb-8">
            <h1 class="text-3xl font-bold text-gray-900">Panel del Comerciante</h1>
            <p class="text-gray-600 mt-1">Gestiona tus tiendas, productos, precios y promociones</p>
        </div>

        <!-- Tabs de navegación -->
        <div class="border-b border-gray-200 mb-6">
            <nav class="flex flex-wrap gap-2">
                <button onclick="showTab('dashboard')" id="tab-dashboard-btn" class="tab-btn px-4 py-2 rounded-t-lg font-medium bg-purple-600 text-white">
                    <i class="fas fa-chart-line mr-2"></i>Dashboard
                </button>
                <button onclick="showTab('tiendas')" id="tab-tiendas-btn" class="tab-btn px-4 py-2 rounded-t-lg font-medium text-gray-600 hover:text-purple-600">
                    <i class="fas fa-store mr-2"></i>Mis Tiendas
                </button>
                <button onclick="showTab('inventario')" id="tab-inventario-btn" class="tab-btn px-4 py-2 rounded-t-lg font-medium text-gray-600 hover:text-purple-600">
                    <i class="fas fa-boxes mr-2"></i>Inventario
                </button>
                <button onclick="showTab('promociones')" id="tab-promociones-btn" class="tab-btn px-4 py-2 rounded-t-lg font-medium text-gray-600 hover:text-purple-600">
                    <i class="fas fa-tags mr-2"></i>Promociones
                </button>
                <button onclick="showTab('opiniones')" id="tab-opiniones-btn" class="tab-btn px-4 py-2 rounded-t-lg font-medium text-gray-600 hover:text-purple-600">
                    <i class="fas fa-star mr-2"></i>Opiniones
                </button>
            </nav>
        </div>

        <!-- ============================================= -->
        <!-- TAB 1: DASHBOARD / ESTADÍSTICAS -->
        <!-- ============================================= -->
        <div id="tab-dashboard" class="tab-content">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
                <div class="bg-white rounded-xl shadow-md p-6">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-gray-500 text-sm">Mis Tiendas</p>
                            <p class="text-3xl font-bold">{{ $negocios->count() }}</p>
                        </div>
                        <div class="bg-purple-100 p-3 rounded-full">
                            <i class="fas fa-store text-purple-600 text-xl"></i>
                        </div>
                    </div>
                </div>
                <div class="bg-white rounded-xl shadow-md p-6">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-gray-500 text-sm">Productos en stock</p>
                            <p class="text-3xl font-bold">{{ $inventario->sum('stock') }}</p>
                        </div>
                        <div class="bg-blue-100 p-3 rounded-full">
                            <i class="fas fa-boxes text-blue-600 text-xl"></i>
                        </div>
                    </div>
                </div>
                <div class="bg-white rounded-xl shadow-md p-6">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-gray-500 text-sm">Promociones activas</p>
                            <p class="text-3xl font-bold">{{ $promocionesActivas ?? 0 }}</p>
                        </div>
                        <div class="bg-green-100 p-3 rounded-full">
                            <i class="fas fa-tags text-green-600 text-xl"></i>
                        </div>
                    </div>
                </div>
                <div class="bg-white rounded-xl shadow-md p-6">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-gray-500 text-sm">Calificación promedio</p>
                            <p class="text-3xl font-bold">{{ number_format($calificacionPromedio ?? 0, 1) }}</p>
                        </div>
                        <div class="bg-yellow-100 p-3 rounded-full">
                            <i class="fas fa-star text-yellow-600 text-xl"></i>
                        </div>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-xl shadow-md overflow-hidden">
                <div class="bg-gray-50 px-6 py-4 border-b">
                    <h3 class="font-bold text-lg">Últimas opiniones de clientes</h3>
                </div>
                <div class="divide-y divide-gray-100">
                    @forelse($ultimasOpiniones ?? [] as $opinion)
                    <div class="p-4">
                        <div class="flex justify-between items-start">
                            <div>
                                <div class="flex text-yellow-400 mb-1">
                                    @for($i=1; $i<=5; $i++)
                                        <i class="fas fa-star text-sm {{ $i <= $opinion->calificacion ? 'text-yellow-400' : 'text-gray-300' }}"></i>
                                    @endfor
                                </div>
                                <p class="text-gray-600">{{ $opinion->comentario }}</p>
                                <p class="text-gray-400 text-sm mt-1">- {{ $opinion->cliente_nombre ?? 'Cliente' }}</p>
                            </div>
                            <span class="text-gray-400 text-xs">{{ date('d/m/Y', strtotime($opinion->fecha)) }}</span>
                        </div>
                    </div>
                    @empty
                    <div class="p-8 text-center text-gray-500">Aún no hay opiniones</div>
                    @endforelse
                </div>
            </div>
        </div>

        <!-- ============================================= -->
        <!-- TAB 2: GESTIÓN DE TIENDAS -->
        <!-- ============================================= -->
        <div id="tab-tiendas" class="tab-content hidden">
            <div class="mb-6 flex justify-end">
                <button onclick="abrirModalTienda()" class="gradient-bg text-white px-5 py-2 rounded-lg font-semibold hover:opacity-90">
                    <i class="fas fa-plus mr-2"></i>Agregar Tienda
                </button>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                @forelse($negocios as $negocio)
                <div class="bg-white rounded-xl shadow-md overflow-hidden">
                    <div class="bg-gradient-to-r from-purple-600 to-blue-600 h-2"></div>
                    <div class="p-5">
                        <div class="flex justify-between items-start">
                            <div>
                                <h3 class="text-xl font-bold">{{ $negocio->nombre }}</h3>
                                <p class="text-gray-500 text-sm">{{ $negocio->zona ?? 'Zona no especificada' }}</p>
                            </div>
                            <div class="flex gap-2">
                                <button onclick="editarTienda({{ json_encode($negocio) }})" class="text-blue-600 hover:text-blue-700">
                                    <i class="fas fa-edit"></i>
                                </button>
                                <button onclick="eliminarTienda({{ $negocio->id_negocio }}, '{{ $negocio->nombre }}')" class="text-red-600 hover:text-red-700">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </div>
                        </div>
                        <div class="mt-3 space-y-2">
                            <p class="text-gray-600 text-sm"><i class="fas fa-phone w-5"></i> {{ $negocio->telefono ?? 'No registrado' }}</p>
                            <p class="text-gray-600 text-sm"><i class="fas fa-map-marker-alt w-5"></i> {{ $negocio->direccion ?? 'Sin dirección' }}</p>
                            <p class="text-gray-600 text-sm"><i class="far fa-clock w-5"></i> {{ $negocio->horario_atencion ?? 'Horario no especificado' }}</p>
                        </div>
                        <div class="mt-4 pt-3 border-t flex justify-between">
                            <span class="text-sm text-gray-500">
                                <i class="fas fa-boxes mr-1"></i> Productos: {{ $negocio->productos_count ?? 0 }}
                            </span>
                            <a href="{{ route('buscar') }}?negocio={{ $negocio->id_negocio }}" class="text-purple-600 text-sm hover:text-purple-700">
                                Ver productos <i class="fas fa-arrow-right ml-1"></i>
                            </a>
                        </div>
                    </div>
                </div>
                @empty
                <div class="col-span-2 text-center py-12 bg-white rounded-xl">
                    <i class="fas fa-store text-6xl text-gray-300 mb-4"></i>
                    <p class="text-gray-500">No tienes tiendas registradas</p>
                    <button onclick="abrirModalTienda()" class="mt-4 gradient-bg text-white px-4 py-2 rounded-lg">Agregar tu primera tienda</button>
                </div>
                @endforelse
            </div>
        </div>

        <!-- ============================================= -->
        <!-- TAB 3: INVENTARIO -->
        <!-- ============================================= -->
        <div id="tab-inventario" class="tab-content hidden">
            <div class="mb-6 flex justify-end">
                <button onclick="abrirModalInventario()" class="gradient-bg text-white px-5 py-2 rounded-lg font-semibold hover:opacity-90">
                    <i class="fas fa-plus mr-2"></i>Agregar Producto
                </button>
            </div>
            <div class="bg-white rounded-xl shadow-md overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="w-full">
                        <thead class="bg-gray-100">
                            <tr>
                                <th class="px-4 py-3 text-left text-sm font-semibold">Producto</th>
                                <th class="px-4 py-3 text-left text-sm font-semibold">Tienda</th>
                                <th class="px-4 py-3 text-left text-sm font-semibold">Precio</th>
                                <th class="px-4 py-3 text-left text-sm font-semibold">Stock</th>
                                <th class="px-4 py-3 text-left text-sm font-semibold">Promoción</th>
                                <th class="px-4 py-3 text-left text-sm font-semibold">Acciones</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            @forelse($inventario as $item)
                            <tr>
                                <td class="px-4 py-3"><p class="font-medium">{{ $item->producto_nombre }}</p><p class="text-gray-500 text-sm">{{ $item->marca }}</p></td>
                                <td class="px-4 py-3">{{ $item->negocio_nombre }}</td>
                                <td class="px-4 py-3"><span class="text-purple-600 font-bold">Bs. {{ number_format($item->precio, 2) }}</span>@if($item->descuento)<span class="text-green-600 text-xs ml-1">-{{ $item->descuento }}%</span>@endif</td>
                                <td class="px-4 py-3">@if($item->stock > 0)<span class="text-green-600">{{ $item->stock }} unidades</span>@else<span class="text-red-600">Agotado</span>@endif</td>
                                <td class="px-4 py-3">@if($item->descuento)<span class="bg-green-100 text-green-600 px-2 py-1 rounded-full text-xs">{{ $item->descuento }}% OFF</span>@else<span class="text-gray-400 text-xs">Sin promoción</span>@endif</td>
                                <td class="px-4 py-3"><div class="flex gap-2"><button onclick="editarInventario({{ json_encode($item) }})" class="text-blue-600 hover:text-blue-700"><i class="fas fa-edit"></i></button><button onclick="eliminarInventario({{ $item->id_inventario }})" class="text-red-600 hover:text-red-700"><i class="fas fa-trash"></i></button></div></td>
                            </tr>
                            @empty
                            <tr><td colspan="6" class="px-4 py-8 text-center text-gray-500">No tienes productos en tu inventario</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- ============================================= -->
        <!-- TAB 4: PROMOCIONES -->
        <!-- ============================================= -->
        <div id="tab-promociones" class="tab-content hidden">
            <div class="mb-6 flex justify-end">
                <button onclick="abrirModalPromocion()" class="gradient-bg text-white px-5 py-2 rounded-lg font-semibold hover:opacity-90">
                    <i class="fas fa-plus mr-2"></i>Nueva Promoción
                </button>
            </div>
            <div class="bg-white rounded-xl shadow-md overflow-hidden">
                <div class="bg-gray-50 px-6 py-4 border-b">
                    <h3 class="font-bold text-lg">Promociones activas y pasadas</h3>
                </div>
                <div class="divide-y divide-gray-100">
                    @forelse($promociones ?? [] as $promo)
                    <div class="p-4 flex justify-between items-center">
                        <div><p class="font-medium">{{ $promo->producto_nombre }}</p><p class="text-sm text-gray-500">{{ $promo->negocio_nombre }}</p><p class="text-sm text-green-600">Descuento: {{ $promo->descuento }}%</p><p class="text-xs text-gray-400">Válido: {{ date('d/m/Y', strtotime($promo->fecha_ini)) }} - {{ date('d/m/Y', strtotime($promo->fecha_fin)) }}</p></div>
                        <button onclick="eliminarPromocion({{ $promo->id_promocion }})" class="text-red-600 hover:text-red-700"><i class="fas fa-trash"></i></button>
                    </div>
                    @empty
                    <div class="p-8 text-center text-gray-500">No hay promociones registradas</div>
                    @endforelse
                </div>
            </div>
        </div>

        <!-- ============================================= -->
        <!-- TAB 5: OPINIONES -->
        <!-- ============================================= -->
        <div id="tab-opiniones" class="tab-content hidden">
            <div class="bg-white rounded-xl shadow-md overflow-hidden">
                <div class="bg-gray-50 px-6 py-4 border-b">
                    <h3 class="font-bold text-lg">Opiniones de clientes sobre tus tiendas</h3>
                </div>
                <div class="divide-y divide-gray-100">
                    @forelse($todasOpiniones ?? [] as $opinion)
                    <div class="p-4">
                        <div class="flex justify-between items-start">
                            <div><p class="font-medium">{{ $opinion->negocio_nombre }}</p><div class="flex text-yellow-400 my-1">@for($i=1;$i<=5;$i++)<i class="fas fa-star text-sm {{ $i <= $opinion->calificacion ? 'text-yellow-400' : 'text-gray-300' }}"></i>@endfor</div><p class="text-gray-600">"{{ $opinion->comentario }}"</p><p class="text-gray-400 text-sm mt-1">- {{ $opinion->cliente_nombre ?? 'Cliente' }}</p></div>
                            <span class="text-gray-400 text-xs">{{ date('d/m/Y', strtotime($opinion->fecha)) }}</span>
                        </div>
                    </div>
                    @empty
                    <div class="p-8 text-center text-gray-500">Aún no hay opiniones</div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</div>

<!-- ============================================= -->
<!-- MODAL PARA TIENDA -->
<!-- ============================================= -->
<div id="modalTienda" class="fixed inset-0 bg-black bg-opacity-50 hidden items-center justify-center z-50">
    <div class="bg-white rounded-xl p-6 max-w-md w-full max-h-[90vh] overflow-y-auto">
        <h3 class="text-xl font-bold mb-4" id="modalTiendaTitulo">Agregar Tienda</h3>
        <form id="formTienda" method="POST">
            @csrf
            <input type="hidden" name="_method" id="tiendaMethod" value="POST">
            <div class="space-y-4">
                <div><label class="block text-sm font-medium mb-1">Nombre de la tienda *</label><input type="text" name="nombre" id="tiendaNombre" required class="w-full px-3 py-2 border rounded-lg"></div>
                <div><label class="block text-sm font-medium mb-1">Teléfono</label><input type="text" name="telefono" id="tiendaTelefono" class="w-full px-3 py-2 border rounded-lg"></div>
                <div><label class="block text-sm font-medium mb-1">Dirección</label><input type="text" name="direccion" id="tiendaDireccion" class="w-full px-3 py-2 border rounded-lg"></div>
                <div><label class="block text-sm font-medium mb-1">Horario de atención</label><input type="text" name="horario_atencion" id="tiendaHorario" placeholder="Ej: Lun-Vie 9:00-19:00" class="w-full px-3 py-2 border rounded-lg"></div>
                <div><label class="block text-sm font-medium mb-1">Zona / Ubicación</label><select name="id_ubicacion" id="tiendaUbicacion" class="w-full px-3 py-2 border rounded-lg"><option value="">Seleccionar zona</option>@foreach($ubicaciones ?? [] as $ubi)<option value="{{ $ubi->id_ubicacion }}">{{ $ubi->zona }} - {{ $ubi->calle }}</option>@endforeach</select></div>
                <div class="grid grid-cols-2 gap-4"><div><label class="block text-sm font-medium text-gray-700 mb-1">Latitud</label><input type="text" name="latitud" id="tiendaLatitud" placeholder="Ej: -16.4960" class="w-full px-3 py-2 border rounded-lg"><p class="text-xs text-gray-400 mt-1">Ejemplo: -16.4960</p></div><div><label class="block text-sm font-medium text-gray-700 mb-1">Longitud</label><input type="text" name="longitud" id="tiendaLongitud" placeholder="Ej: -68.1330" class="w-full px-3 py-2 border rounded-lg"><p class="text-xs text-gray-400 mt-1">Ejemplo: -68.1330</p></div></div>
                <div class="bg-blue-50 p-3 rounded-lg"><p class="text-sm text-blue-700 font-medium mb-2">📍 ¿Cómo obtener coordenadas?</p><p class="text-xs text-blue-600">1. Ve a <a href="https://www.google.com/maps" target="_blank" class="underline">Google Maps</a><br>2. Busca la dirección de tu tienda<br>3. Haz clic derecho en el lugar exacto → "¿Qué hay aquí?"<br>4. Copia las coordenadas que aparecen abajo</p></div>
            </div>
            <div class="flex justify-end gap-2 mt-6"><button type="button" onclick="cerrarModalTienda()" class="px-4 py-2 bg-gray-200 rounded-lg">Cancelar</button><button type="submit" class="px-4 py-2 gradient-bg text-white rounded-lg">Guardar</button></div>
        </form>
    </div>
</div>

<!-- Modal para Inventario -->
<div id="modalInventario" class="fixed inset-0 bg-black bg-opacity-50 hidden items-center justify-center z-50">
    <div class="bg-white rounded-xl p-6 max-w-md w-full">
        <h3 class="text-xl font-bold mb-4" id="modalInventarioTitulo">Agregar Producto</h3>
        <form id="formInventario" method="POST">
            @csrf
            <input type="hidden" name="_method" id="inventarioMethod" value="POST">
            <div class="space-y-4">
                <div><label class="block text-sm font-medium mb-1">Producto</label><select name="id_producto" id="inventarioProducto" required class="w-full px-3 py-2 border rounded-lg"><option value="">Seleccionar producto</option>@foreach($todosProductos ?? [] as $prod)<option value="{{ $prod->id_producto }}">{{ $prod->nombre }} - {{ $prod->marca }}</option>@endforeach</select></div>
                <div><label class="block text-sm font-medium mb-1">Tienda</label><select name="id_negocio" id="inventarioNegocio" required class="w-full px-3 py-2 border rounded-lg"><option value="">Seleccionar tienda</option>@foreach($negocios as $neg)<option value="{{ $neg->id_negocio }}">{{ $neg->nombre }}</option>@endforeach</select></div>
                <div><label class="block text-sm font-medium mb-1">Precio (Bs)</label><input type="number" step="0.01" name="precio" id="inventarioPrecio" required class="w-full px-3 py-2 border rounded-lg"></div>
                <div><label class="block text-sm font-medium mb-1">Stock</label><input type="number" name="stock" id="inventarioStock" required class="w-full px-3 py-2 border rounded-lg"></div>
            </div>
            <div class="flex justify-end gap-2 mt-6"><button type="button" onclick="cerrarModalInventario()" class="px-4 py-2 bg-gray-200 rounded-lg">Cancelar</button><button type="submit" class="px-4 py-2 gradient-bg text-white rounded-lg">Guardar</button></div>
        </form>
    </div>
</div>

<!-- 🔥 MODAL PARA CREAR PROMOCIÓN (NUEVO) -->
<div id="modalPromocion" class="fixed inset-0 bg-black bg-opacity-50 hidden items-center justify-center z-50">
    <div class="bg-white rounded-xl p-6 max-w-md w-full">
        <h3 class="text-xl font-bold mb-4">Crear Promoción</h3>
        <form method="POST" action="{{ route('comerciante.promocion.store') }}">
            @csrf
            <div class="space-y-4">
                <div><label class="block text-sm font-medium mb-1">Producto *</label><select name="id_inventario" required class="w-full px-3 py-2 border rounded-lg"><option value="">Seleccionar producto</option>@foreach($inventario as $item)<option value="{{ $item->id_inventario }}">{{ $item->producto_nombre }} - {{ $item->negocio_nombre }} (Bs. {{ $item->precio }})</option>@endforeach</select></div>
                <div><label class="block text-sm font-medium mb-1">Descuento (%) *</label><input type="number" name="descuento" step="0.01" min="0" max="100" required class="w-full px-3 py-2 border rounded-lg"></div>
                <div><label class="block text-sm font-medium mb-1">Fecha de inicio *</label><input type="date" name="fecha_ini" required class="w-full px-3 py-2 border rounded-lg"></div>
                <div><label class="block text-sm font-medium mb-1">Fecha de fin *</label><input type="date" name="fecha_fin" required class="w-full px-3 py-2 border rounded-lg"></div>
            </div>
            <div class="flex justify-end gap-2 mt-6"><button type="button" onclick="cerrarModalPromocion()" class="px-4 py-2 bg-gray-200 rounded-lg">Cancelar</button><button type="submit" class="px-4 py-2 gradient-bg text-white rounded-lg">Guardar Promoción</button></div>
        </form>
    </div>
</div>

<script>
    function showTab(tabName) {
        document.querySelectorAll('.tab-content').forEach(tab => tab.classList.add('hidden'));
        document.getElementById(`tab-${tabName}`).classList.remove('hidden');
        document.querySelectorAll('.tab-btn').forEach(btn => {
            btn.classList.remove('bg-purple-600', 'text-white');
            btn.classList.add('text-gray-600');
        });
        document.getElementById(`tab-${tabName}-btn`).classList.add('bg-purple-600', 'text-white');
        document.getElementById(`tab-${tabName}-btn`).classList.remove('text-gray-600');
    }

    function abrirModalTienda() {
        document.getElementById('modalTiendaTitulo').innerText = 'Agregar Tienda';
        document.getElementById('formTienda').action = '{{ route("comerciante.tienda.store") }}';
        document.getElementById('tiendaMethod').value = 'POST';
        document.getElementById('formTienda').reset();
        document.getElementById('tiendaLatitud').value = '';
        document.getElementById('tiendaLongitud').value = '';
        document.getElementById('modalTienda').classList.remove('hidden');
        document.getElementById('modalTienda').classList.add('flex');
    }

    function editarTienda(tienda) {
        document.getElementById('modalTiendaTitulo').innerText = 'Editar Tienda';
        document.getElementById('formTienda').action = `/comerciante/tienda/${tienda.id_negocio}`;
        document.getElementById('tiendaMethod').value = 'PUT';
        document.getElementById('tiendaNombre').value = tienda.nombre;
        document.getElementById('tiendaTelefono').value = tienda.telefono || '';
        document.getElementById('tiendaDireccion').value = tienda.direccion || '';
        document.getElementById('tiendaHorario').value = tienda.horario_atencion || '';
        if (tienda.id_ubicacion) document.getElementById('tiendaUbicacion').value = tienda.id_ubicacion;
        document.getElementById('tiendaLatitud').value = tienda.latitud || '';
        document.getElementById('tiendaLongitud').value = tienda.longitud || '';
        document.getElementById('modalTienda').classList.remove('hidden');
        document.getElementById('modalTienda').classList.add('flex');
    }

    function cerrarModalTienda() {
        document.getElementById('modalTienda').classList.add('hidden');
        document.getElementById('modalTienda').classList.remove('flex');
    }

    function eliminarTienda(id, nombre) {
        if(confirm(`¿Eliminar la tienda "${nombre}"?`)) {
            const form = document.createElement('form');
            form.method = 'POST';
            form.action = `/comerciante/tienda/${id}`;
            form.innerHTML = '@csrf @method("DELETE")';
            document.body.appendChild(form);
            form.submit();
        }
    }

    function abrirModalInventario() {
        document.getElementById('modalInventarioTitulo').innerText = 'Agregar Producto';
        document.getElementById('formInventario').action = '{{ route("comerciante.inventario.store") }}';
        document.getElementById('inventarioMethod').value = 'POST';
        document.getElementById('formInventario').reset();
        document.getElementById('modalInventario').classList.remove('hidden');
        document.getElementById('modalInventario').classList.add('flex');
    }

    function editarInventario(item) {
        document.getElementById('modalInventarioTitulo').innerText = 'Editar Producto';
        document.getElementById('formInventario').action = `/comerciante/inventario/${item.id_inventario}`;
        document.getElementById('inventarioMethod').value = 'PUT';
        document.getElementById('inventarioProducto').value = item.id_producto;
        document.getElementById('inventarioNegocio').value = item.id_negocio;
        document.getElementById('inventarioPrecio').value = item.precio;
        document.getElementById('inventarioStock').value = item.stock;
        document.getElementById('modalInventario').classList.remove('hidden');
        document.getElementById('modalInventario').classList.add('flex');
    }

    function cerrarModalInventario() {
        document.getElementById('modalInventario').classList.add('hidden');
        document.getElementById('modalInventario').classList.remove('flex');
    }

    function eliminarInventario(id) {
        if(confirm('¿Eliminar este producto del inventario?')) {
            const form = document.createElement('form');
            form.method = 'POST';
            form.action = `/comerciante/inventario/${id}`;
            form.innerHTML = '@csrf @method("DELETE")';
            document.body.appendChild(form);
            form.submit();
        }
    }

    function eliminarPromocion(id) {
        if(confirm('¿Eliminar esta promoción?')) {
            const form = document.createElement('form');
            form.method = 'POST';
            form.action = `/comerciante/promocion/${id}`;
            form.innerHTML = '@csrf @method("DELETE")';
            document.body.appendChild(form);
            form.submit();
        }
    }

    // 🔥 NUEVAS FUNCIONES PARA PROMOCIONES
    function abrirModalPromocion() {
        document.getElementById('modalPromocion').classList.remove('hidden');
        document.getElementById('modalPromocion').classList.add('flex');
    }

    function cerrarModalPromocion() {
        document.getElementById('modalPromocion').classList.add('hidden');
        document.getElementById('modalPromocion').classList.remove('flex');
    }
</script>
@endsection