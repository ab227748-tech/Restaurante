<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\pedido;
use App\Models\producto;
use Carbon\Carbon;

class admincontroller extends Controller
{
    public function index()
    {
        //Obtener ventas totales del dia y numero de pedidos
        $fechaHoy = Carbon::today();
        $pedidos = pedido::whereDate('created_at', $fechaHoy)->get();
        $totalVenta = $pedidos->sum('total');
        $numeroPedidos = $pedidos->count();

        //obtener todos los productos 
        $cantidadProductos = producto::count();
        $productosInactivos = producto::where('activo', false)->count();
        $productosActivos = $cantidadProductos - $productosInactivos;


        return view('admin.dashboard.index', [
            'totalVenta' => $totalVenta,
            'numeroPedidos' => $numeroPedidos,
            'cantidadProductos' => $cantidadProductos,
            'productosInactivos' => $productosInactivos,
            'productosActivos' => $productosActivos
        ]);
    }
}
