<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ProductoController extends Controller
{
    public function home()
    {
        return view('home');
    }

    public function buscar(Request $request)
    {
        $texto = $request->input('q');

        $resultados = DB::table('producto')
            ->join('inventario', 'producto.id_producto', '=', 'inventario.id_producto')
            ->join('negocio', 'inventario.id_negocio', '=', 'negocio.id_negocio')
            ->where('producto.nombre', 'LIKE', "%$texto%")
            ->select(
                'producto.id_producto',
                'producto.nombre',
                'producto.marca',
                'inventario.precio',
                'inventario.stock',
                'negocio.nombre as tienda'
            )
            ->orderBy('inventario.precio', 'asc')
            ->get();

        return view('buscar', compact('resultados', 'texto'));
    }

    public function detalle($id)
    {
        $producto = DB::table('producto')->where('id_producto', $id)->first();

        $precios = DB::table('inventario')
            ->join('negocio', 'inventario.id_negocio', '=', 'negocio.id_negocio')
            ->where('inventario.id_producto', $id)
            ->orderBy('precio', 'asc')
            ->get();

        return view('detalle', compact('producto', 'precios'));
    }
}
