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
                <a href="{{ route('admin.productos') }}" class="flex items-center space-x-3 px-4 py-3 rounded-lg sidebar-active mb-2">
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
            <div class="flex justify-between items-center mb-8">
                <h1 class="text-3xl font-bold">Gestión de Productos</h1>
                <button onclick="document.getElementById('modalProducto').classList.remove('hidden')"
                    class="gradient-bg text-white px-6 py-2 rounded-lg font-semibold">
                    <i class="fas fa-plus mr-2"></i>Nuevo Producto
                </button>
            </div>

            @if(session('success'))
            <div class="bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded-lg mb-6">
                {{ session('success') }}
            </div>
            @endif

            <!-- Tabla de productos -->
            <div class="bg-white rounded-xl shadow-sm overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="w-full">
                        <thead class="bg-gray-50 border-b">
                            <tr>
                                <th class="text-left px-6 py-4 text-gray-600 font-semibold">Foto</th>
                                <th class="text-left px-6 py-4 text-gray-600 font-semibold">Nombre</th>
                                <th class="text-left px-6 py-4 text-gray-600 font-semibold">Marca</th>
                                <th class="text-left px-6 py-4 text-gray-600 font-semibold">Categoría</th>
                                <th class="text-left px-6 py-4 text-gray-600 font-semibold">Precio base</th>
                                <th class="text-left px-6 py-4 text-gray-600 font-semibold">Descripción</th>
                                <th class="text-left px-6 py-4 text-gray-600 font-semibold">Acciones</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            @forelse($productos as $producto)
                            <tr class="hover:bg-gray-50">
                                <td class="px-6 py-4">
                                    @if($producto->foto)
                                        <img src="{{ asset($producto->foto) }}" class="w-12 h-12 object-cover rounded-lg">
                                    @else
                                        <div class="w-12 h-12 bg-gray-100 rounded-lg flex items-center justify-center">
                                            <i class="fas fa-image text-gray-400 text-xl"></i>
                                        </div>
                                    @endif
                                    <form method="POST" action="{{ route('admin.producto.foto', $producto->id_producto) }}" 
                                          enctype="multipart/form-data" class="mt-2">
                                        @csrf
                                        <input type="file" name="foto" accept="image/jpeg,image/png,image/jpg,image/gif" 
                                               class="text-xs w-full" onchange="this.form.submit()">
                                    </form>
                                </td>
                                <td class="px-6 py-4 font-medium">{{ $producto->nombre }}</td>
                                <td class="px-6 py-4 text-sm text-gray-600">{{ $producto->marca ?? '-' }}</td>
                                <td class="px-6 py-4 text-sm">
                                    <span class="bg-purple-100 text-purple-700 px-2 py-1 rounded text-xs font-semibold">
                                        {{ $producto->nombre_categoria }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-sm font-semibold text-purple-600">
                                    Bs. {{ number_format($producto->precio, 2) }}
                                </td>
                                <td class="px-6 py-4 text-sm text-gray-500">
                                    {{ Str::limit($producto->descripcion, 40) ?? '-' }}
                                </td>
                                <td class="px-6 py-4">
                                    <div class="flex space-x-2">
                                        <button onclick="editarProducto({{ json_encode($producto) }})"
                                            class="text-blue-600 hover:text-blue-800 text-sm font-medium">
                                            <i class="fas fa-edit"></i>
                                        </button>
                                        <form method="POST" action="{{ route('admin.producto.delete', $producto->id_producto) }}"
                                            onsubmit="return confirm('¿Eliminar este producto?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-red-600 hover:text-red-800 text-sm font-medium">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="7" class="px-6 py-8 text-center text-gray-400">
                                    <i class="fas fa-box text-4xl mb-3 block"></i>
                                    No hay productos registrados
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal Nuevo Producto -->
<div id="modalProducto" class="hidden fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
    <div class="bg-white rounded-xl p-8 w-full max-w-lg">
        <h3 class="text-xl font-bold mb-6">Nuevo Producto</h3>
        <form method="POST" action="{{ route('admin.producto.store') }}" enctype="multipart/form-data">
            @csrf
            <div class="space-y-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Nombre *</label>
                    <input type="text" name="nombre" required class="w-full px-4 py-2 border rounded-lg">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Marca</label>
                    <input type="text" name="marca" class="w-full px-4 py-2 border rounded-lg">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Precio base *</label>
                    <input type="number" name="precio" step="0.01" required class="w-full px-4 py-2 border rounded-lg">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Categoría *</label>
                    <select name="id_categoria" required class="w-full px-4 py-2 border rounded-lg">
                        <option value="">Seleccionar categoría</option>
                        @foreach($categorias as $cat)
                        <option value="{{ $cat->id_categoria }}">{{ $cat->nombre_categoria }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Descripción</label>
                    <textarea name="descripcion" rows="3" class="w-full px-4 py-2 border rounded-lg"></textarea>
                </div>
                <!-- 🔥 CAMPO PARA SUBIR FOTO AL CREAR PRODUCTO -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Foto del producto</label>
                    <input type="file" name="foto" accept="image/jpeg,image/png,image/jpg,image/gif" class="w-full px-4 py-2 border rounded-lg">
                    <p class="text-xs text-gray-400 mt-1">Formatos: JPG, PNG, GIF (Máx: 2MB)</p>
                </div>
            </div>
            <div class="flex justify-end space-x-3 mt-6">
                <button type="button" onclick="document.getElementById('modalProducto').classList.add('hidden')"
                    class="px-6 py-2 border rounded-lg text-gray-700">Cancelar</button>
                <button type="submit" class="gradient-bg text-white px-6 py-2 rounded-lg font-semibold">Guardar</button>
            </div>
        </form>
    </div>
</div>

<!-- Modal Editar Producto -->
<div id="modalEditarProducto" class="hidden fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
    <div class="bg-white rounded-xl p-8 w-full max-w-lg">
        <h3 class="text-xl font-bold mb-6">Editar Producto</h3>
        <form method="POST" id="formEditarProducto">
            @csrf
            @method('PUT')
            <div class="space-y-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Nombre *</label>
                    <input type="text" name="nombre" id="editNombre" required class="w-full px-4 py-2 border rounded-lg">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Marca</label>
                    <input type="text" name="marca" id="editMarca" class="w-full px-4 py-2 border rounded-lg">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Precio base *</label>
                    <input type="number" name="precio" id="editPrecio" step="0.01" required class="w-full px-4 py-2 border rounded-lg">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Categoría *</label>
                    <select name="id_categoria" id="editCategoria" required class="w-full px-4 py-2 border rounded-lg">
                        @foreach($categorias as $cat)
                        <option value="{{ $cat->id_categoria }}">{{ $cat->nombre_categoria }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Descripción</label>
                    <textarea name="descripcion" id="editDescripcion" rows="3" class="w-full px-4 py-2 border rounded-lg"></textarea>
                </div>
            </div>
            <div class="flex justify-end space-x-3 mt-6">
                <button type="button" onclick="document.getElementById('modalEditarProducto').classList.add('hidden')"
                    class="px-6 py-2 border rounded-lg text-gray-700">Cancelar</button>
                <button type="submit" class="gradient-bg text-white px-6 py-2 rounded-lg font-semibold">Actualizar</button>
            </div>
        </form>
    </div>
</div>

<script>
function editarProducto(producto) {
    document.getElementById('editNombre').value = producto.nombre;
    document.getElementById('editMarca').value = producto.marca || '';
    document.getElementById('editPrecio').value = producto.precio;
    document.getElementById('editCategoria').value = producto.id_categoria;
    document.getElementById('editDescripcion').value = producto.descripcion || '';
    document.getElementById('formEditarProducto').action = '/admin/producto/' + producto.id_producto;
    document.getElementById('modalEditarProducto').classList.remove('hidden');
}
</script>
@endsection