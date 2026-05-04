<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AdminController extends Controller
{
    // Dashboard del administrador
    public function dashboard()
    {
        $stats = [
            'productos' => DB::table('producto')->count(),
            'negocios' => DB::table('negocio')->count(),
            'usuarios' => DB::table('usuario')->count(),
            'opiniones' => DB::table('opinion')->count(),
            'inventario' => DB::table('inventario')->count(),
            'promociones' => DB::table('promociones')->count()
        ];
        
        $actividadReciente = DB::table('auditoria')
            ->join('usuario', 'auditoria.id_usuario', '=', 'usuario.id_usuario')
            ->orderBy('auditoria.fecha', 'desc')
            ->limit(10)
            ->get();
        
        return view('admin.dashboard', compact('stats', 'actividadReciente'));
    }
    
    // =============================================
    // GESTIÓN DE PRODUCTOS
    // =============================================
    
    public function productos()
    {
        $productos = DB::table('producto')
            ->join('categoria', 'producto.id_categoria', '=', 'categoria.id_categoria')
            ->select('producto.*', 'categoria.nombre_categoria')
            ->get();
        
        $categorias = DB::table('categoria')->get();
        
        return view('admin.productos', compact('productos', 'categorias'));
    }
    
    public function storeProducto(Request $request)
{
    $request->validate([
        'nombre' => 'required|string|max:100',
        'marca' => 'nullable|string|max:100',
        'precio' => 'required|numeric',
        'descripcion' => 'nullable|string',
        'id_categoria' => 'required|exists:categoria,id_categoria',
        'foto' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048'
    ]);
    
    // Subir foto si existe
    $fotoPath = null;
    if ($request->hasFile('foto')) {
        $file = $request->file('foto');
        $nombre = time() . '_' . $file->getClientOriginalName();
        $file->move(public_path('uploads/productos'), $nombre);
        $fotoPath = '/uploads/productos/' . $nombre;
    }
    
    $id = DB::table('producto')->insertGetId([
        'nombre' => $request->nombre,
        'marca' => $request->marca,
        'precio' => $request->precio,
        'descripcion' => $request->descripcion,
        'id_categoria' => $request->id_categoria,
        'foto' => $fotoPath
    ]);
    
    // AUDITORÍA MANUAL
    DB::table('auditoria')->insert([
        'id_usuario' => auth()->user()->id_usuario,
        'accion' => 'INSERT',
        'tabla_afectada' => 'producto',
        'registro_id' => $id,
        'valor_nuevo' => "Nuevo producto: {$request->nombre} | Precio: Bs.{$request->precio}",
        'ip_address' => $request->ip(),
        'fecha' => now()
    ]);
    
    return redirect()->route('admin.productos')->with('success', 'Producto creado');
}
    
    public function updateProducto(Request $request, $id)
    {
        // Obtener valor anterior
        $old = DB::table('producto')->where('id_producto', $id)->first();
        
        $request->validate([
            'nombre' => 'required|string|max:100',
            'marca' => 'nullable|string|max:100',
            'precio' => 'required|numeric',
            'descripcion' => 'nullable|string',
            'id_categoria' => 'required|exists:categoria,id_categoria'
        ]);
        
        DB::table('producto')
            ->where('id_producto', $id)
            ->update([
                'nombre' => $request->nombre,
                'marca' => $request->marca,
                'precio' => $request->precio,
                'descripcion' => $request->descripcion,
                'id_categoria' => $request->id_categoria
            ]);
        
        // AUDITORÍA MANUAL
        DB::table('auditoria')->insert([
            'id_usuario' => auth()->user()->id_usuario,
            'accion' => 'UPDATE',
            'tabla_afectada' => 'producto',
            'registro_id' => $id,
            'valor_anterior' => "Producto: {$old->nombre} | Precio: Bs.{$old->precio}",
            'valor_nuevo' => "Producto: {$request->nombre} | Precio: Bs.{$request->precio}",
            'ip_address' => $request->ip(),
            'fecha' => now()
        ]);
        
        return redirect()->route('admin.productos')->with('success', 'Producto actualizado');
    }


    // =============================================
// SUBIR FOTO DE PRODUCTO - NUEVO
// =============================================

public function updateFoto(Request $request, $id)
{
    $request->validate([
        'foto' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048'
    ]);
    
    // Subir imagen
    $file = $request->file('foto');
    $nombre = time() . '_' . $file->getClientOriginalName();
    $file->move(public_path('uploads/productos'), $nombre);
    $ruta = '/uploads/productos/' . $nombre;
    
    DB::table('producto')->where('id_producto', $id)->update(['foto' => $ruta]);
    
    return redirect()->back()->with('success', 'Foto actualizada');
}

    
    public function deleteProducto($id)
    {
        // Obtener valor antes de eliminar
        $old = DB::table('producto')->where('id_producto', $id)->first();
        
        // AUDITORÍA MANUAL
        DB::table('auditoria')->insert([
            'id_usuario' => auth()->user()->id_usuario,
            'accion' => 'DELETE',
            'tabla_afectada' => 'producto',
            'registro_id' => $id,
            'valor_anterior' => "Producto eliminado: {$old->nombre} | Precio: Bs.{$old->precio}",
            'ip_address' => request()->ip(),
            'fecha' => now()
        ]);
        
        DB::table('producto')->where('id_producto', $id)->delete();
        
        return redirect()->route('admin.productos')->with('success', 'Producto eliminado');
    }
    
    // =============================================
    // GESTIÓN DE NEGOCIOS
    // =============================================
    
    public function negocios()
    {
        $negocios = DB::table('negocio')
            ->join('comerciante', 'negocio.id_comerciante', '=', 'comerciante.id_comerciante')
            ->join('usuario', 'comerciante.id_usuario', '=', 'usuario.id_usuario')
            ->leftJoin('ubicacion', 'negocio.id_ubicacion', '=', 'ubicacion.id_ubicacion')
            ->select('negocio.*', 'usuario.nombre as comerciante_nombre', 'ubicacion.zona')
            ->get();
        
        $comerciantes = DB::table('comerciante')
            ->join('usuario', 'comerciante.id_usuario', '=', 'usuario.id_usuario')
            ->select('comerciante.*', 'usuario.nombre')
            ->get();
        
        $ubicaciones = DB::table('ubicacion')->get();
        
        return view('admin.negocios', compact('negocios', 'comerciantes', 'ubicaciones'));
    }
    
    public function storeNegocio(Request $request)
    {
        $request->validate([
            'nombre' => 'required|string|max:100',
            'telefono' => 'nullable|string|max:20',
            'direccion' => 'nullable|string',
            'horario_atencion' => 'nullable|string|max:200',
            'id_ubicacion' => 'nullable|exists:ubicacion,id_ubicacion',
            'id_comerciante' => 'required|exists:comerciante,id_comerciante'
        ]);
        
        $id = DB::table('negocio')->insertGetId([
            'nombre' => $request->nombre,
            'telefono' => $request->telefono,
            'direccion' => $request->direccion,
            'horario_atencion' => $request->horario_atencion,
            'id_ubicacion' => $request->id_ubicacion,
            'id_comerciante' => $request->id_comerciante
        ]);
        
        // AUDITORÍA MANUAL
        DB::table('auditoria')->insert([
            'id_usuario' => auth()->user()->id_usuario,
            'accion' => 'INSERT',
            'tabla_afectada' => 'negocio',
            'registro_id' => $id,
            'valor_nuevo' => "Nuevo negocio: {$request->nombre} | Tel: {$request->telefono}",
            'ip_address' => $request->ip(),
            'fecha' => now()
        ]);
        
        return redirect()->route('admin.negocios')->with('success', 'Negocio creado');
    }
    
    public function updateNegocio(Request $request, $id)
    {
        // Obtener valor anterior
        $old = DB::table('negocio')->where('id_negocio', $id)->first();
        
        $request->validate([
            'nombre' => 'required|string|max:100',
            'id_comerciante' => 'required|exists:comerciante,id_comerciante',
            'telefono' => 'nullable|string|max:20',
            'direccion' => 'nullable|string',
            'horario_atencion' => 'nullable|string|max:200',
            'id_ubicacion' => 'nullable|exists:ubicacion,id_ubicacion'
        ]);
        
        DB::table('negocio')->where('id_negocio', $id)->update([
            'nombre' => $request->nombre,
            'id_comerciante' => $request->id_comerciante,
            'telefono' => $request->telefono,
            'direccion' => $request->direccion,
            'horario_atencion' => $request->horario_atencion,
            'id_ubicacion' => $request->id_ubicacion
        ]);
        
        // AUDITORÍA MANUAL
        DB::table('auditoria')->insert([
            'id_usuario' => auth()->user()->id_usuario,
            'accion' => 'UPDATE',
            'tabla_afectada' => 'negocio',
            'registro_id' => $id,
            'valor_anterior' => "Negocio: {$old->nombre} | Tel: {$old->telefono}",
            'valor_nuevo' => "Negocio: {$request->nombre} | Tel: {$request->telefono}",
            'ip_address' => $request->ip(),
            'fecha' => now()
        ]);
        
        return redirect()->route('admin.negocios')->with('success', 'Negocio actualizado');
    }
    
    public function deleteNegocio($id)
    {
        // Obtener valor antes de eliminar
        $old = DB::table('negocio')->where('id_negocio', $id)->first();
        
        // AUDITORÍA MANUAL
        DB::table('auditoria')->insert([
            'id_usuario' => auth()->user()->id_usuario,
            'accion' => 'DELETE',
            'tabla_afectada' => 'negocio',
            'registro_id' => $id,
            'valor_anterior' => "Negocio eliminado: {$old->nombre} | Tel: {$old->telefono}",
            'ip_address' => request()->ip(),
            'fecha' => now()
        ]);
        
        DB::table('negocio')->where('id_negocio', $id)->delete();
        
        return redirect()->route('admin.negocios')->with('success', 'Negocio eliminado');
    }
    
    // =============================================
    // GESTIÓN DE INVENTARIO
    // =============================================
    
    public function storeInventario(Request $request)
    {
        $request->validate([
            'id_producto' => 'required|exists:producto,id_producto',
            'id_negocio' => 'required|exists:negocio,id_negocio',
            'precio' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0'
        ]);
        
        $producto = DB::table('producto')->where('id_producto', $request->id_producto)->first();
        
        $id = DB::table('inventario')->insertGetId([
            'id_producto' => $request->id_producto,
            'id_negocio' => $request->id_negocio,
            'precio' => $request->precio,
            'stock' => $request->stock
        ]);
        
        // AUDITORÍA MANUAL
        DB::table('auditoria')->insert([
            'id_usuario' => auth()->user()->id_usuario,
            'accion' => 'INSERT',
            'tabla_afectada' => 'inventario',
            'registro_id' => $id,
            'valor_nuevo' => "Producto: {$producto->nombre} | Precio: Bs.{$request->precio} | Stock: {$request->stock}",
            'ip_address' => $request->ip(),
            'fecha' => now()
        ]);
        
        return redirect()->back()->with('success', 'Producto agregado al inventario');
    }
    
    public function updateInventario(Request $request, $id)
    {
        $old = DB::table('inventario')->where('id_inventario', $id)->first();
        $producto = DB::table('producto')->where('id_producto', $old->id_producto)->first();
        
        $request->validate([
            'precio' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0'
        ]);
        
        DB::table('inventario')
            ->where('id_inventario', $id)
            ->update([
                'precio' => $request->precio,
                'stock' => $request->stock
            ]);
        
        // AUDITORÍA MANUAL
        DB::table('auditoria')->insert([
            'id_usuario' => auth()->user()->id_usuario,
            'accion' => 'UPDATE',
            'tabla_afectada' => 'inventario',
            'registro_id' => $id,
            'valor_anterior' => "Producto: {$producto->nombre} | Precio: Bs.{$old->precio} | Stock: {$old->stock}",
            'valor_nuevo' => "Producto: {$producto->nombre} | Precio: Bs.{$request->precio} | Stock: {$request->stock}",
            'ip_address' => $request->ip(),
            'fecha' => now()
        ]);
        
        return redirect()->back()->with('success', 'Inventario actualizado');
    }
    
    // =============================================
    // AUDITORÍA
    // =============================================
    
    public function auditoria()
    {
        $registros = DB::table('auditoria')
            ->join('usuario', 'auditoria.id_usuario', '=', 'usuario.id_usuario')
            ->orderBy('auditoria.fecha', 'desc')
            ->paginate(30);
        
        return view('admin.auditoria', compact('registros'));
    }
    
    // =============================================
    // GESTIÓN DE USUARIOS
    // =============================================
    
    public function usuarios()
    {
        $usuarios = DB::table('usuario')
            ->leftJoin('cliente', 'usuario.id_usuario', '=', 'cliente.id_usuario')
            ->leftJoin('comerciante', 'usuario.id_usuario', '=', 'comerciante.id_usuario')
            ->leftJoin('administrador', 'usuario.id_usuario', '=', 'administrador.id_usuario')
            ->select(
                'usuario.id_usuario',
                'usuario.nombre',
                'usuario.correo',
                'usuario.rol',
                'usuario.fecha_registro',
                'cliente.edad',
                'cliente.genero',
                'cliente.telefono as cliente_telefono',
                'comerciante.nombre_tienda',
                'comerciante.telefono_contacto',
                'administrador.rol as admin_rol',
                'administrador.nivel_acceso'
            )
            ->orderBy('usuario.id_usuario', 'desc')
            ->paginate(15);
        
        $statsRoles = [
            'clientes' => DB::table('usuario')->where('rol', 'cliente')->count(),
            'comerciantes' => DB::table('usuario')->where('rol', 'comerciante')->count(),
            'admins' => DB::table('usuario')->where('rol', 'admin')->count(),
        ];
        
        return view('admin.usuarios', compact('usuarios', 'statsRoles'));
    }
    
    public function deleteUsuario($id)
    {
        $usuario = DB::table('usuario')->where('id_usuario', $id)->first();
        
        if (!$usuario) {
            return redirect()->back()->with('error', 'Usuario no encontrado');
        }
        
        // AUDITORÍA MANUAL
        DB::table('auditoria')->insert([
            'id_usuario' => auth()->user()->id_usuario,
            'accion' => 'DELETE',
            'tabla_afectada' => 'usuario',
            'registro_id' => $id,
            'valor_anterior' => "Usuario eliminado: {$usuario->nombre} | Email: {$usuario->correo}",
            'ip_address' => request()->ip(),
            'fecha' => now()
        ]);
        
        if ($usuario->rol === 'cliente') {
            DB::table('cliente')->where('id_usuario', $id)->delete();
        } elseif ($usuario->rol === 'comerciante') {
            DB::table('comerciante')->where('id_usuario', $id)->delete();
        } elseif ($usuario->rol === 'admin') {
            DB::table('administrador')->where('id_usuario', $id)->delete();
        }
        
        DB::table('usuario')->where('id_usuario', $id)->delete();
        
        return redirect()->back()->with('success', 'Usuario eliminado');
    }
    
    // =============================================
    // MÉTODOS PARA COMERCIANTE
    // =============================================
    
    public function comercianteDashboard()
{
    $comerciante = DB::table('comerciante')->where('id_usuario', auth()->user()->id_usuario)->first();
    
    if (!$comerciante) {
        return redirect()->route('home')->with('error', 'No se encontró tu perfil de comerciante.');
    }
    
    $negocios = DB::table('negocio')
        ->leftJoin('ubicacion', 'negocio.id_ubicacion', '=', 'ubicacion.id_ubicacion')
        ->select('negocio.*', 'ubicacion.zona')
        ->where('id_comerciante', $comerciante->id_comerciante)
        ->get();
    
    $inventario = DB::table('inventario')
        ->join('producto', 'inventario.id_producto', '=', 'producto.id_producto')
        ->join('negocio', 'inventario.id_negocio', '=', 'negocio.id_negocio')
        ->leftJoin('promociones', function($join) {
            $join->on('inventario.id_inventario', '=', 'promociones.id_inventario')
                 ->where('promociones.fecha_ini', '<=', now())
                 ->where('promociones.fecha_fin', '>=', now());
        })
        ->whereIn('inventario.id_negocio', $negocios->pluck('id_negocio'))
        ->select(
            'inventario.*',
            'producto.nombre as producto_nombre',
            'producto.marca',
            'negocio.nombre as negocio_nombre',
            'promociones.descuento',
            'promociones.id_promocion'
        )
        ->get();
    
    $promociones = DB::table('promociones')
        ->join('inventario', 'promociones.id_inventario', '=', 'inventario.id_inventario')
        ->join('producto', 'inventario.id_producto', '=', 'producto.id_producto')
        ->join('negocio', 'inventario.id_negocio', '=', 'negocio.id_negocio')
        ->whereIn('inventario.id_negocio', $negocios->pluck('id_negocio'))
        ->select('promociones.*', 'producto.nombre as producto_nombre', 'negocio.nombre as negocio_nombre')
        ->orderBy('promociones.fecha_fin', 'desc')
        ->get();
    
    $todasOpiniones = DB::table('opinion')
        ->join('negocio', 'opinion.id_negocio', '=', 'negocio.id_negocio')
        ->join('cliente', 'opinion.id_cliente', '=', 'cliente.id_cliente')
        ->join('usuario', 'cliente.id_usuario', '=', 'usuario.id_usuario')
        ->whereIn('opinion.id_negocio', $negocios->pluck('id_negocio'))
        ->select('opinion.*', 'negocio.nombre as negocio_nombre', 'usuario.nombre as cliente_nombre')
        ->orderBy('opinion.fecha', 'desc')
        ->get();
    
    // 🔥 AGREGAR ESTAS 2 LÍNEAS 🔥
    $ultimasOpiniones = $todasOpiniones->take(5);
    $promocionesActivas = DB::table('promociones')
        ->join('inventario', 'promociones.id_inventario', '=', 'inventario.id_inventario')
        ->whereIn('inventario.id_negocio', $negocios->pluck('id_negocio'))
        ->where('promociones.fecha_ini', '<=', now())
        ->where('promociones.fecha_fin', '>=', now())
        ->count();
    
    $calificacionPromedio = DB::table('opinion')
        ->whereIn('id_negocio', $negocios->pluck('id_negocio'))
        ->avg('calificacion');
    
    $ubicaciones = DB::table('ubicacion')->get();
    $todosProductos = DB::table('producto')->select('id_producto', 'nombre', 'marca')->get();
    
    // 🔥 AGREGAR 'ultimasOpiniones' y 'promocionesActivas' al compact 🔥
    return view('comerciante.dashboard', compact(
        'negocios', 'inventario', 'promociones', 'todasOpiniones', 
        'calificacionPromedio', 'promocionesActivas', 'ultimasOpiniones',
        'ubicaciones', 'todosProductos'
    ));
}
    
    public function comercianteUpdateInventario(Request $request, $id)
    {
        $old = DB::table('inventario')->where('id_inventario', $id)->first();
        $producto = DB::table('producto')->where('id_producto', $old->id_producto)->first();
        
        $request->validate([
            'precio' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0'
        ]);
        
        DB::table('inventario')->where('id_inventario', $id)->update([
            'precio' => $request->precio,
            'stock' => $request->stock
        ]);
        
        // AUDITORÍA MANUAL
        DB::table('auditoria')->insert([
            'id_usuario' => auth()->user()->id_usuario,
            'accion' => 'UPDATE',
            'tabla_afectada' => 'inventario',
            'registro_id' => $id,
            'valor_anterior' => "Producto: {$producto->nombre} | Precio: Bs.{$old->precio} | Stock: {$old->stock}",
            'valor_nuevo' => "Producto: {$producto->nombre} | Precio: Bs.{$request->precio} | Stock: {$request->stock}",
            'ip_address' => $request->ip(),
            'fecha' => now()
        ]);
        
        return redirect()->back()->with('success', 'Inventario actualizado');
    }
    
    public function comercianteDeleteInventario($id)
    {
        $old = DB::table('inventario')->where('id_inventario', $id)->first();
        $producto = DB::table('producto')->where('id_producto', $old->id_producto)->first();
        
        // AUDITORÍA MANUAL
        DB::table('auditoria')->insert([
            'id_usuario' => auth()->user()->id_usuario,
            'accion' => 'DELETE',
            'tabla_afectada' => 'inventario',
            'registro_id' => $id,
            'valor_anterior' => "Producto eliminado del inventario: {$producto->nombre} | Precio: Bs.{$old->precio} | Stock: {$old->stock}",
            'ip_address' => request()->ip(),
            'fecha' => now()
        ]);
        
        DB::table('inventario')->where('id_inventario', $id)->delete();
        
        return redirect()->back()->with('success', 'Producto eliminado del inventario');
    }
    
    public function comercianteStorePromocion(Request $request)
    {
        $request->validate([
            'id_inventario' => 'required|exists:inventario,id_inventario',
            'descuento' => 'required|numeric|min:0|max:100',
            'fecha_ini' => 'required|date',
            'fecha_fin' => 'required|date|after:fecha_ini'
        ]);
        
        $id = DB::table('promociones')->insertGetId([
            'id_inventario' => $request->id_inventario,
            'descuento' => $request->descuento,
            'fecha_ini' => $request->fecha_ini,
            'fecha_fin' => $request->fecha_fin
        ]);
        
        // AUDITORÍA MANUAL
        DB::table('auditoria')->insert([
            'id_usuario' => auth()->user()->id_usuario,
            'accion' => 'INSERT',
            'tabla_afectada' => 'promociones',
            'registro_id' => $id,
            'valor_nuevo' => "Nueva promoción: {$request->descuento}% OFF",
            'ip_address' => $request->ip(),
            'fecha' => now()
        ]);
        
        return redirect()->back()->with('success', 'Promoción creada');
    }
    
    public function comercianteDeletePromocion($id)
    {
        $old = DB::table('promociones')->where('id_promocion', $id)->first();
        
        // AUDITORÍA MANUAL
        DB::table('auditoria')->insert([
            'id_usuario' => auth()->user()->id_usuario,
            'accion' => 'DELETE',
            'tabla_afectada' => 'promociones',
            'registro_id' => $id,
            'valor_anterior' => "Promoción eliminada: {$old->descuento}% OFF",
            'ip_address' => request()->ip(),
            'fecha' => now()
        ]);
        
        DB::table('promociones')->where('id_promocion', $id)->delete();
        
        return redirect()->back()->with('success', 'Promoción eliminada');
    }
    // =============================================
// CRUD DE TIENDAS PARA COMERCIANTE (FALTANTES)
// =============================================

public function comercianteStoreTienda(Request $request)
{
    $comerciante = DB::table('comerciante')->where('id_usuario', auth()->user()->id_usuario)->first();
    
    $request->validate([
        'nombre' => 'required|string|max:100',
        'telefono' => 'nullable|string|max:20',
        'direccion' => 'nullable|string',
        'horario_atencion' => 'nullable|string|max:200',
        'id_ubicacion' => 'nullable|exists:ubicacion,id_ubicacion',
        'latitud' => 'nullable|numeric',
        'longitud' => 'nullable|numeric'
    ]);
    
    $id = DB::table('negocio')->insertGetId([
        'nombre' => $request->nombre,
        'telefono' => $request->telefono,
        'direccion' => $request->direccion,
        'horario_atencion' => $request->horario_atencion,
        'id_ubicacion' => $request->id_ubicacion,
        'latitud' => $request->latitud,
        'longitud' => $request->longitud,
        'id_comerciante' => $comerciante->id_comerciante
    ]);
    
    // AUDITORÍA MANUAL
    DB::table('auditoria')->insert([
        'id_usuario' => auth()->user()->id_usuario,
        'accion' => 'INSERT',
        'tabla_afectada' => 'negocio',
        'registro_id' => $id,
        'valor_nuevo' => "Nueva tienda: {$request->nombre} | Tel: {$request->telefono} | Lat: {$request->latitud} | Lng: {$request->longitud}",
        'ip_address' => $request->ip(),
        'fecha' => now()
    ]);
    
    return redirect()->back()->with('success', 'Tienda agregada correctamente');
}

public function comercianteUpdateTienda(Request $request, $id)
{
    $comerciante = DB::table('comerciante')->where('id_usuario', auth()->user()->id_usuario)->first();
    
    // Verificar que la tienda pertenece al comerciante
    $tienda = DB::table('negocio')->where('id_negocio', $id)->where('id_comerciante', $comerciante->id_comerciante)->first();
    
    if (!$tienda) {
        return redirect()->back()->with('error', 'No tienes permiso para editar esta tienda');
    }
    
    $old = $tienda;
    
    $request->validate([
        'nombre' => 'required|string|max:100',
        'telefono' => 'nullable|string|max:20',
        'direccion' => 'nullable|string',
        'horario_atencion' => 'nullable|string|max:200',
        'id_ubicacion' => 'nullable|exists:ubicacion,id_ubicacion'
    ]);
    
    DB::table('negocio')->where('id_negocio', $id)->update([
        'nombre' => $request->nombre,
        'telefono' => $request->telefono,
        'direccion' => $request->direccion,
        'horario_atencion' => $request->horario_atencion,
        'id_ubicacion' => $request->id_ubicacion
    ]);
    
    // AUDITORÍA MANUAL
    DB::table('auditoria')->insert([
        'id_usuario' => auth()->user()->id_usuario,
        'accion' => 'UPDATE',
        'tabla_afectada' => 'negocio',
        'registro_id' => $id,
        'valor_anterior' => "Tienda: {$old->nombre} | Tel: {$old->telefono}",
        'valor_nuevo' => "Tienda: {$request->nombre} | Tel: {$request->telefono}",
        'ip_address' => $request->ip(),
        'fecha' => now()
    ]);
    
    return redirect()->back()->with('success', 'Tienda actualizada');
}

public function comercianteDeleteTienda($id)
{
    $comerciante = DB::table('comerciante')->where('id_usuario', auth()->user()->id_usuario)->first();
    
    // Verificar que la tienda pertenece al comerciante
    $tienda = DB::table('negocio')->where('id_negocio', $id)->where('id_comerciante', $comerciante->id_comerciante)->first();
    
    if (!$tienda) {
        return redirect()->back()->with('error', 'No tienes permiso para eliminar esta tienda');
    }
    
    // AUDITORÍA MANUAL
    DB::table('auditoria')->insert([
        'id_usuario' => auth()->user()->id_usuario,
        'accion' => 'DELETE',
        'tabla_afectada' => 'negocio',
        'registro_id' => $id,
        'valor_anterior' => "Tienda eliminada: {$tienda->nombre}",
        'ip_address' => request()->ip(),
        'fecha' => now()
    ]);
    
    DB::table('negocio')->where('id_negocio', $id)->delete();
    
    return redirect()->back()->with('success', 'Tienda eliminada');
}

public function comercianteStoreInventario(Request $request)
{
    $comerciante = DB::table('comerciante')->where('id_usuario', auth()->user()->id_usuario)->first();
    
    // Verificar que la tienda pertenece al comerciante
    $tienda = DB::table('negocio')->where('id_negocio', $request->id_negocio)->where('id_comerciante', $comerciante->id_comerciante)->first();
    
    if (!$tienda) {
        return redirect()->back()->with('error', 'No tienes permiso para agregar productos a esta tienda');
    }
    
    $request->validate([
        'id_producto' => 'required|exists:producto,id_producto',
        'id_negocio' => 'required|exists:negocio,id_negocio',
        'precio' => 'required|numeric|min:0',
        'stock' => 'required|integer|min:0'
    ]);
    
    $producto = DB::table('producto')->where('id_producto', $request->id_producto)->first();
    
    $id = DB::table('inventario')->insertGetId([
        'id_producto' => $request->id_producto,
        'id_negocio' => $request->id_negocio,
        'precio' => $request->precio,
        'stock' => $request->stock
    ]);
    
    // AUDITORÍA MANUAL
    DB::table('auditoria')->insert([
        'id_usuario' => auth()->user()->id_usuario,
        'accion' => 'INSERT',
        'tabla_afectada' => 'inventario',
        'registro_id' => $id,
        'valor_nuevo' => "Producto: {$producto->nombre} | Precio: Bs.{$request->precio} | Stock: {$request->stock}",
        'ip_address' => $request->ip(),
        'fecha' => now()
    ]);
    
    return redirect()->back()->with('success', 'Producto agregado al inventario');
}
}