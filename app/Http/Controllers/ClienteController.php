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
    // RF1 + RF6: Búsqueda de productos y filtrado por categoría
public function buscar(Request $request)
{
    $query = DB::table('producto')
        ->join('inventario', 'producto.id_producto', '=', 'inventario.id_producto')
        ->join('categoria', 'producto.id_categoria', '=', 'categoria.id_categoria')
        ->join('negocio', 'inventario.id_negocio', '=', 'negocio.id_negocio')  // 🔥 AGREGAR ESTA LÍNEA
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

    // 🔥 NUEVO: Filtro por tienda (para ver productos de una tienda específica)
    if ($request->negocio) {
        $query->where('inventario.id_negocio', $request->negocio);
    }

    $productos = $query->paginate(12);
    $categorias = DB::table('categoria')->get();

    return view('cliente.productos', compact('productos', 'categorias'));
}
    
    // RF2 + RF4 + RF5 + RF7 + RF8: Detalle del producto con comparación
    public function detalle($id)
    {
        $producto = DB::table('producto')
            ->join('categoria', 'producto.id_categoria', '=', 'categoria.id_categoria')
            ->where('producto.id_producto', $id)
            ->select('producto.*', 'categoria.nombre_categoria')
            ->first();

        if (!$producto) {
            abort(404, 'Producto no encontrado');
        }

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
                'inventario.id_inventario',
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

        foreach ($tiendas as $tienda) {
            $calificacion = DB::table('opinion')
                ->where('id_negocio', $tienda->id_negocio)
                ->select(DB::raw('ROUND(AVG(calificacion), 1) as promedio'), DB::raw('COUNT(*) as total'))
                ->first();
            $tienda->calificacion_promedio = $calificacion->promedio ?? 0;
            $tienda->total_opiniones = $calificacion->total ?? 0;
        }

        $precioMinimo = DB::table('inventario')
            ->where('id_producto', $id)
            ->min('precio');

        return view('cliente.detalle', compact('producto', 'tiendas', 'precioMinimo'));
    }
    
    // RF3: Mapa de tiendas con Leaflet.js
    public function mapa(Request $request)
    {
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
        
        $centroLat = -16.5000;
        $centroLng = -68.1500;
        
        return view('cliente.mapa', compact('negocios', 'centroLat', 'centroLng'));
    }
    
    // Comparar precios (RF2)
    public function comparar(Request $request)
    {
        $productosLista = DB::table('producto')->select('id_producto', 'nombre')->get();
        $comparacion = null;
        
        if ($request->has('productos') && is_array($request->productos)) {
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
        if (!auth()->check()) {
            return redirect()->route('login');
        }
        
        $usuario = auth()->user();
        
        if ($usuario->rol !== 'cliente') {
            return redirect()->route('home')->with('error', 'No tienes un perfil de cliente');
        }
        
        // Obtener o crear cliente
        $cliente = DB::table('cliente')->where('id_usuario', $usuario->id_usuario)->first();
        
        if (!$cliente) {
            $clienteId = DB::table('cliente')->insertGetId([
                'id_usuario' => $usuario->id_usuario,
                'edad' => null,
                'genero' => null,
                'telefono' => null
            ]);
            $cliente = DB::table('cliente')->where('id_cliente', $clienteId)->first();
        }
        
        $misOpiniones = DB::table('opinion')
            ->join('negocio', 'opinion.id_negocio', '=', 'negocio.id_negocio')
            ->where('opinion.id_cliente', $cliente->id_cliente)
            ->select('opinion.*', 'negocio.nombre as negocio_nombre')
            ->orderBy('opinion.fecha', 'desc')
            ->get();
        
        $misConsultas = DB::table('consulta')
            ->leftJoin('producto', 'consulta.id_producto', '=', 'producto.id_producto')
            ->where('consulta.id_cliente', $cliente->id_cliente)
            ->select('consulta.*', 'producto.nombre as producto_nombre')
            ->orderBy('consulta.fecha_consulta', 'desc')
            ->limit(10)
            ->get();
        
        return view('cliente.dashboard', compact('cliente', 'misOpiniones', 'misConsultas'));
    }
    
    // Guardar opinión (RF7)
    public function guardarOpinion(Request $request)
    {
        if (!auth()->check()) {
            return redirect()->route('login')->with('error', 'Debes iniciar sesión');
        }
        
        $request->validate([
            'id_negocio' => 'required|exists:negocio,id_negocio',
            'calificacion' => 'required|integer|min:1|max:5',
            'comentario' => 'required|string|max:500'
        ]);
        
        $usuario = auth()->user();
        
        if ($usuario->rol !== 'cliente') {
            return redirect()->back()->with('error', 'No tienes un perfil de cliente');
        }
        
        // Obtener o crear cliente
        $cliente = DB::table('cliente')->where('id_usuario', $usuario->id_usuario)->first();
        
        if (!$cliente) {
            $clienteId = DB::table('cliente')->insertGetId([
                'id_usuario' => $usuario->id_usuario,
                'edad' => null,
                'genero' => null,
                'telefono' => null
            ]);
            $cliente = DB::table('cliente')->where('id_cliente', $clienteId)->first();
        }
        
        DB::table('opinion')->insert([
            'id_cliente' => $cliente->id_cliente,
            'id_negocio' => $request->id_negocio,
            'calificacion' => $request->calificacion,
            'comentario' => $request->comentario,
            'fecha' => now()->toDateString()
        ]);
        
        return redirect()->back()->with('success', '¡Gracias por tu opinión!');
    }

    // =============================================
    // COMPRAS (PAGO POR QR)
    // =============================================

    public function comprar(Request $request)
    {
        $request->validate([
            'id_inventario' => 'required|exists:inventario,id_inventario',
            'id_negocio' => 'required|exists:negocio,id_negocio',
            'precio' => 'required|numeric',
            'cantidad' => 'required|integer|min:1'
        ]);
        
        if (!auth()->check()) {
            return redirect()->route('login')->with('error', 'Debes iniciar sesión para comprar');
        }
        
        $usuario = auth()->user();
        
        if ($usuario->rol !== 'cliente') {
            return redirect()->back()->with('error', 'Solo los clientes pueden realizar compras');
        }
        
        // Obtener o crear cliente
        $cliente = DB::table('cliente')->where('id_usuario', $usuario->id_usuario)->first();
        
        if (!$cliente) {
            $clienteId = DB::table('cliente')->insertGetId([
                'id_usuario' => $usuario->id_usuario,
                'edad' => null,
                'genero' => null,
                'telefono' => null
            ]);
            $cliente = (object) ['id_cliente' => $clienteId];
        }
        
        // Generar código único de compra
        $codigo = 'SIPTEL-' . strtoupper(uniqid());
        
        // Registrar compra
        $id = DB::table('compra')->insertGetId([
            'id_cliente' => $cliente->id_cliente,
            'id_inventario' => $request->id_inventario,
            'id_negocio' => $request->id_negocio,
            'precio' => $request->precio,
            'codigo' => $codigo,
            'estado' => 'confirmado',
            'fecha' => now()
        ]);
        
        // Registrar auditoría
        DB::table('auditoria')->insert([
            'id_usuario' => $usuario->id_usuario,
            'accion' => 'INSERT',
            'tabla_afectada' => 'compra',
            'registro_id' => $id,
            'valor_nuevo' => "Compra realizada: {$codigo} - Bs.{$request->precio}",
            'ip_address' => $request->ip(),
            'fecha' => now()
        ]);
        
        return view('cliente.compra-exitosa', compact('codigo'));
    }

    // =============================================
    // MIS COMPRAS
    // =============================================

    public function misCompras()
    {
        if (!auth()->check()) {
            return redirect()->route('login');
        }
        
        $usuario = auth()->user();
        
        if ($usuario->rol !== 'cliente') {
            return redirect()->route('home');
        }
        
        $cliente = DB::table('cliente')->where('id_usuario', $usuario->id_usuario)->first();
        
        if (!$cliente) {
            return view('cliente.mis-compras', ['compras' => collect([])]);
        }
        
        $compras = DB::table('compra')
            ->join('inventario', 'compra.id_inventario', '=', 'inventario.id_inventario')
            ->join('producto', 'inventario.id_producto', '=', 'producto.id_producto')
            ->join('negocio', 'compra.id_negocio', '=', 'negocio.id_negocio')
            ->where('compra.id_cliente', $cliente->id_cliente)
            ->select(
                'compra.*',
                'producto.nombre as producto_nombre',
                'producto.marca',
                'negocio.nombre as negocio_nombre'
            )
            ->orderBy('compra.fecha', 'desc')
            ->get();
        
        return view('cliente.mis-compras', compact('compras'));
    }
}