<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ClienteController extends Controller
{
    // Home - Página principal
    public function home()
    {
        // Productos destacados (más buscados)
        $destacados = DB::table('producto')
            ->join('inventario', 'producto.id_producto', '=', 'inventario.id_producto')
            ->select(
                'producto.id_producto',
                'producto.nombre',
                'producto.marca',
                'producto.precio',
                DB::raw('MIN(inventario.precio) as precio_min'),
                DB::raw('COUNT(DISTINCT inventario.id_negocio) as tiendas')
            )
            ->groupBy('producto.id_producto', 'producto.nombre', 'producto.marca', 'producto.precio')
            ->orderBy('tiendas', 'desc')
            ->limit(8)
            ->get();

        // Estadísticas
        $stats = [
            'productos' => DB::table('producto')->count(),
            'tiendas' => DB::table('negocio')->count(),
            'usuarios' => DB::table('usuario')->where('rol', 'cliente')->count(),
            'opiniones' => DB::table('opinion')->count()
        ];

        return view('cliente.home', compact('destacados', 'stats'));
    }
    
    // RF1 + RF6: Búsqueda de productos y filtrado por categoría
    public function buscar(Request $request)
    {
        $query = DB::table('producto')
            ->join('inventario', 'producto.id_producto', '=', 'inventario.id_producto')
            ->join('categoria', 'producto.id_categoria', '=', 'categoria.id_categoria')
            ->select(
                'producto.id_producto',
                'producto.nombre',
                'producto.marca',
                'producto.descripcion',
                'categoria.nombre_categoria',
                DB::raw('MIN(inventario.precio) as precio_min'),
                DB::raw('COUNT(DISTINCT inventario.id_negocio) as tiendas'),
                DB::raw('SUM(CASE WHEN inventario.stock > 0 THEN 1 ELSE 0 END) as disponibles')
            )
            ->groupBy('producto.id_producto', 'producto.nombre', 'producto.marca', 
                     'producto.descripcion', 'categoria.nombre_categoria');

        // Búsqueda por nombre (RF1)
        if ($request->q) {
            $query->where('producto.nombre', 'LIKE', '%' . $request->q . '%');
        }

        // Filtro por categoría (RF6)
        if ($request->categoria) {
            $query->where('producto.id_categoria', $request->categoria);
        }

        $productos = $query->paginate(12);
        $categorias = DB::table('categoria')->get();

        // Registrar consulta en historial
        if (auth()->check()) {
            $cliente = DB::table('cliente')->where('id_usuario', auth()->id())->first();
            if ($cliente && $request->q) {
                DB::table('consulta')->insert([
                    'id_cliente' => $cliente->id_cliente,
                    'id_producto' => null,
                    'opcion' => $request->q,
                    'fecha_consulta' => now()
                ]);
            }
        }

        return view('cliente.productos', compact('productos', 'categorias'));
    }
    
    // RF2 + RF4 + RF5 + RF7 + RF8: Detalle del producto con comparación
    public function detalle($id)
    {
        // Información del producto (RF4)
        $producto = DB::table('producto')
            ->join('categoria', 'producto.id_categoria', '=', 'categoria.id_categoria')
            ->where('producto.id_producto', $id)
            ->select('producto.*', 'categoria.nombre_categoria')
            ->first();

        if (!$producto) {
            abort(404, 'Producto no encontrado');
        }

        // Comparación de precios en tiendas (RF2) + Disponibilidad (RF5) + Promociones (RF8)
        $tiendas = DB::table('inventario')
            ->join('negocio', 'inventario.id_negocio', '=', 'negocio.id_negocio')
            ->join('ubicacion', 'negocio.id_ubicacion', '=', 'ubicacion.id_ubicacion')
            ->leftJoin('promociones', function($join) {
                $join->on('inventario.id_inventario', '=', 'promociones.id_inventario')
                     ->where('promociones.fecha_ini', '<=', now())
                     ->where('promociones.fecha_fin', '>=', now());
            })
            ->where('inventario.id_producto', $id)
            ->select(
                'negocio.id_negocio',
                'negocio.nombre',
                'negocio.direccion',
                'negocio.telefono',
                'negocio.horario_atencion',
                'ubicacion.zona',
                'inventario.precio',
                'inventario.stock',
                'promociones.descuento',
                DB::raw('CASE WHEN promociones.descuento IS NOT NULL 
                         THEN inventario.precio - (inventario.precio * promociones.descuento / 100)
                         ELSE inventario.precio END as precio_final'),
                DB::raw('CASE WHEN inventario.stock > 0 THEN "Disponible" ELSE "Agotado" END as disponibilidad')
            )
            ->orderBy('precio_final', 'asc')
            ->get();

        // Calificaciones del negocio (RF7)
        foreach ($tiendas as $tienda) {
            $calificacion = DB::table('opinion')
                ->where('id_negocio', $tienda->id_negocio)
                ->select(DB::raw('ROUND(AVG(calificacion), 1) as promedio'), DB::raw('COUNT(*) as total'))
                ->first();
            $tienda->calificacion_promedio = $calificacion->promedio ?? 0;
            $tienda->total_opiniones = $calificacion->total ?? 0;
        }

        // Precio mínimo (RF2)
        $precioMinimo = DB::table('inventario')
            ->where('id_producto', $id)
            ->min('precio');

        // Registrar consulta
        if (auth()->check()) {
            $cliente = DB::table('cliente')->where('id_usuario', auth()->id())->first();
            if ($cliente) {
                DB::table('consulta')->insert([
                    'id_cliente' => $cliente->id_cliente,
                    'id_producto' => $id,
                    'opcion' => 'ver detalle',
                    'fecha_consulta' => now()
                ]);
            }
        }

        return view('cliente.detalle', compact('producto', 'tiendas', 'precioMinimo'));
    }
    
    // RF3: Mapa de tiendas con cálculo de distancia (fórmula Haversine)
   // RF3: Mapa de tiendas con Leaflet.js
public function mapa(Request $request)
{
    // Obtener todas las tiendas con sus ubicaciones
    $negocios = DB::table('negocio')
        ->join('ubicacion', 'negocio.id_ubicacion', '=', 'ubicacion.id_ubicacion')
        ->join('comerciante', 'negocio.id_comerciante', '=', 'comerciante.id_comerciante')
        ->select(
            'negocio.id_negocio',
            'negocio.nombre',
            'negocio.direccion',
            'negocio.telefono',
            'negocio.horario_atencion',
            'negocio.latitud',
            'negocio.longitud',
            'ubicacion.zona',
            'ubicacion.calle',
            'ubicacion.municipio',
            'comerciante.nombre_tienda as comerciante_nombre'
        )
        ->whereNotNull('negocio.latitud')
        ->whereNotNull('negocio.longitud')
        ->get();
    
    // Centro de La Paz (coordenadas)
    $centroLat = -16.5000;
    $centroLng = -68.1500;
    
    return view('cliente.mapa', compact('negocios', 'centroLat', 'centroLng'));
}
    
    
    // Comparar precios (RF2)
public function comparar(Request $request)
{
    // Obtener lista de productos para el selector
    $productosLista = DB::table('producto')->select('id_producto', 'nombre')->get();
    
    $comparacion = null;
    
    // Verificar si se enviaron productos para comparar
    if ($request->has('productos') && is_array($request->productos)) {
        // Filtrar valores vacíos
        $ids = array_filter($request->productos);
        
        if (!empty($ids)) {
            $comparacion = DB::table('inventario')
                ->join('producto', 'inventario.id_producto', '=', 'producto.id_producto')
                ->join('negocio', 'inventario.id_negocio', '=', 'negocio.id_negocio')
                ->leftJoin('ubicacion', 'negocio.id_ubicacion', '=', 'ubicacion.id_ubicacion')
                ->whereIn('inventario.id_producto', $ids)
                ->select(
                    'producto.id_producto',
                    'producto.nombre as producto_nombre',
                    'producto.marca',
                    'negocio.id_negocio',
                    'negocio.nombre as negocio_nombre',
                    'ubicacion.zona',
                    'inventario.precio',
                    'inventario.stock'
                )
                ->orderBy('inventario.precio', 'asc')
                ->get();
        }
    }
    
    return view('cliente.comparar', compact('productosLista', 'comparacion'));
}
    
    // Dashboard del cliente
    public function dashboard()
    {
        $cliente = DB::table('cliente')->where('id_usuario', auth()->id())->first();
        
        $misOpiniones = DB::table('opinion')
            ->join('negocio', 'opinion.id_negocio', '=', 'negocio.id_negocio')
            ->where('opinion.id_cliente', $cliente->id_cliente ?? 0)
            ->select('opinion.*', 'negocio.nombre as negocio_nombre')
            ->orderBy('opinion.fecha', 'desc')
            ->get();
        
        $misConsultas = DB::table('consulta')
            ->leftJoin('producto', 'consulta.id_producto', '=', 'producto.id_producto')
            ->where('consulta.id_cliente', $cliente->id_cliente ?? 0)
            ->select('consulta.*', 'producto.nombre as producto_nombre')
            ->orderBy('consulta.fecha_consulta', 'desc')
            ->limit(10)
            ->get();
        
        return view('cliente.dashboard', compact('cliente', 'misOpiniones', 'misConsultas'));
    }
    
    
    // Guardar opinión (RF7)
    public function guardarOpinion(Request $request)
    {
        $request->validate([
            'id_negocio' => 'required|exists:negocio,id_negocio',
            'calificacion' => 'required|integer|min:1|max:5',
            'comentario' => 'required|string|max:500'
        ]);
        
        $cliente = DB::table('cliente')->where('id_usuario', auth()->id())->first();
        
        DB::table('opinion')->insert([
            'id_cliente' => $cliente->id_cliente,
            'id_negocio' => $request->id_negocio,
            'calificacion' => $request->calificacion,
            'comentario' => $request->comentario,
            'fecha' => now()->toDateString()
        ]);
        
        return redirect()->back()->with('success', '¡Gracias por tu opinión!');
    }
}