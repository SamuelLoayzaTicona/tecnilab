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
    
    // Gestión de productos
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
            'id_categoria' => 'required|exists:categoria,id_categoria'
        ]);
        
        DB::table('producto')->insert([
            'nombre' => $request->nombre,
            'marca' => $request->marca,
            'precio' => $request->precio,
            'descripcion' => $request->descripcion,
            'id_categoria' => $request->id_categoria
        ]);
        
        return redirect()->route('admin.productos')->with('success', 'Producto creado exitosamente');
    }
    
    public function updateProducto(Request $request, $id)
    {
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
        
        return redirect()->route('admin.productos')->with('success', 'Producto actualizado');
    }
    
    public function deleteProducto($id)
    {
        DB::table('producto')->where('id_producto', $id)->delete();
        return redirect()->route('admin.productos')->with('success', 'Producto eliminado');
    }
    
    // Gestión de negocios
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
            'id_ubicacion' => 'nullable|exists:ubicacion,id_ubicacion',
            'id_comerciante' => 'required|exists:comerciante,id_comerciante'
        ]);
        
        DB::table('negocio')->insert([
            'nombre' => $request->nombre,
            'telefono' => $request->telefono,
            'direccion' => $request->direccion,
            'id_ubicacion' => $request->id_ubicacion,
            'id_comerciante' => $request->id_comerciante
        ]);
        
        return redirect()->route('admin.negocios')->with('success', 'Negocio creado');
    }
    
    public function updateNegocio(Request $request, $id)
    {
        DB::table('negocio')->where('id_negocio', $id)->update([
            'nombre' => $request->nombre,
            'telefono' => $request->telefono,
            'direccion' => $request->direccion,
            'id_ubicacion' => $request->id_ubicacion,
            'id_comerciante' => $request->id_comerciante
        ]);
        
        return redirect()->route('admin.negocios')->with('success', 'Negocio actualizado');
    }
    
    public function deleteNegocio($id)
    {
        DB::table('negocio')->where('id_negocio', $id)->delete();
        return redirect()->route('admin.negocios')->with('success', 'Negocio eliminado');
    }
    
    // Gestión de inventario
    public function updateInventario(Request $request, $id)
    {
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
        
        return redirect()->back()->with('success', 'Inventario actualizado');
    }
    
    // Auditoría (RF9)
    public function auditoria()
    {
        $registros = DB::table('auditoria')
            ->join('usuario', 'auditoria.id_usuario', '=', 'usuario.id_usuario')
            ->orderBy('auditoria.fecha', 'desc')
            ->paginate(30);
        
        return view('admin.auditoria', compact('registros'));
    }
    
    
   

    // =============================================
// MÉTODOS PARA COMERCIANTE
// =============================================

public function comercianteDashboard()
{
    $comerciante = DB::table('comerciante')->where('id_usuario', auth()->id())->first();
    
    // Obtener negocios del comerciante
    $negocios = DB::table('negocio')
        ->leftJoin('ubicacion', 'negocio.id_ubicacion', '=', 'ubicacion.id_ubicacion')
        ->select('negocio.*', 'ubicacion.zona')
        ->where('id_comerciante', $comerciante->id_comerciante)
        ->get();
    
    // Obtener inventario completo con nombres de productos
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
    
    // Obtener promociones
    $promociones = DB::table('promociones')
        ->join('inventario', 'promociones.id_inventario', '=', 'inventario.id_inventario')
        ->join('producto', 'inventario.id_producto', '=', 'producto.id_producto')
        ->join('negocio', 'inventario.id_negocio', '=', 'negocio.id_negocio')
        ->whereIn('inventario.id_negocio', $negocios->pluck('id_negocio'))
        ->select('promociones.*', 'producto.nombre as producto_nombre', 'negocio.nombre as negocio_nombre')
        ->orderBy('promociones.fecha_fin', 'desc')
        ->get();
    
    // Obtener todas las opiniones de sus tiendas
    $todasOpiniones = DB::table('opinion')
        ->join('negocio', 'opinion.id_negocio', '=', 'negocio.id_negocio')
        ->join('cliente', 'opinion.id_cliente', '=', 'cliente.id_cliente')
        ->join('usuario', 'cliente.id_usuario', '=', 'usuario.id_usuario')
        ->whereIn('opinion.id_negocio', $negocios->pluck('id_negocio'))
        ->select('opinion.*', 'negocio.nombre as negocio_nombre', 'usuario.nombre as cliente_nombre')
        ->orderBy('opinion.fecha', 'desc')
        ->get();
    
    // Calificación promedio
    $calificacionPromedio = DB::table('opinion')
        ->whereIn('id_negocio', $negocios->pluck('id_negocio'))
        ->avg('calificacion');
    
    // Promociones activas
    $promocionesActivas = DB::table('promociones')
        ->join('inventario', 'promociones.id_inventario', '=', 'inventario.id_inventario')
        ->whereIn('inventario.id_negocio', $negocios->pluck('id_negocio'))
        ->where('promociones.fecha_ini', '<=', now())
        ->where('promociones.fecha_fin', '>=', now())
        ->count();
    
    // Últimas opiniones
    $ultimasOpiniones = $todasOpiniones->take(5);
    
    // Ubicaciones para el formulario
    $ubicaciones = DB::table('ubicacion')->get();
    
    // Todos los productos disponibles
    $todosProductos = DB::table('producto')->select('id_producto', 'nombre', 'marca')->get();
    
    return view('comerciante.dashboard', compact(
        'negocios', 'inventario', 'promociones', 'todasOpiniones', 
        'calificacionPromedio', 'promocionesActivas', 'ultimasOpiniones',
        'ubicaciones', 'todosProductos'
    ));
}

// CRUD Tiendas para comerciante
public function comercianteStoreTienda(Request $request)
{
    $comerciante = DB::table('comerciante')->where('id_usuario', auth()->id())->first();
    
    DB::table('negocio')->insert([
        'nombre' => $request->nombre,
        'telefono' => $request->telefono,
        'direccion' => $request->direccion,
        'horario_atencion' => $request->horario_atencion,
        'id_ubicacion' => $request->id_ubicacion,
        'id_comerciante' => $comerciante->id_comerciante
    ]);
    
    return redirect()->back()->with('success', 'Tienda agregada correctamente');
}

public function comercianteUpdateTienda(Request $request, $id)
{
    DB::table('negocio')->where('id_negocio', $id)->update([
        'nombre' => $request->nombre,
        'telefono' => $request->telefono,
        'direccion' => $request->direccion,
        'horario_atencion' => $request->horario_atencion,
        'id_ubicacion' => $request->id_ubicacion
    ]);
    
    return redirect()->back()->with('success', 'Tienda actualizada');
}

public function comercianteDeleteTienda($id)
{
    DB::table('negocio')->where('id_negocio', $id)->delete();
    return redirect()->back()->with('success', 'Tienda eliminada');
}

// CRUD Inventario para comerciante
public function comercianteStoreInventario(Request $request)
{
    DB::table('inventario')->insert([
        'id_producto' => $request->id_producto,
        'id_negocio' => $request->id_negocio,
        'precio' => $request->precio,
        'stock' => $request->stock
    ]);
    
    return redirect()->back()->with('success', 'Producto agregado al inventario');
}

public function comercianteUpdateInventario(Request $request, $id)
{
    DB::table('inventario')->where('id_inventario', $id)->update([
        'precio' => $request->precio,
        'stock' => $request->stock
    ]);
    
    return redirect()->back()->with('success', 'Inventario actualizado');
}

public function comercianteDeleteInventario($id)
{
    DB::table('inventario')->where('id_inventario', $id)->delete();
    return redirect()->back()->with('success', 'Producto eliminado del inventario');
}

// Promociones para comerciante
public function comercianteStorePromocion(Request $request)
{
    DB::table('promociones')->insert([
        'id_inventario' => $request->id_inventario,
        'descuento' => $request->descuento,
        'fecha_ini' => $request->fecha_ini,
        'fecha_fin' => $request->fecha_fin
    ]);
    
    return redirect()->back()->with('success', 'Promoción creada');
}

public function comercianteDeletePromocion($id)
{
    DB::table('promociones')->where('id_promocion', $id)->delete();
    return redirect()->back()->with('success', 'Promoción eliminada');
}
}