<?php

namespace App\Http\Controllers;

use App\Models\pedido;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class ventascontroller extends Controller
{
    public function index()
    {
        $fechaHoy = Carbon::today();
        $pedidos = pedido::whereDate('created_at', $fechaHoy)->get();

        return view('admin.ventas.index', [
            'pedidos' => $pedidos,
        ]);
    }

    public function updateEstado(Request $request, int $id): RedirectResponse
    {
        $datos = $request->validate([
            'estado' => ['required', 'in:cancelado'],
        ]);

        $pedido = pedido::findOrFail($id);
        $pedido->estado = $datos['estado'];
        $pedido->save();

        return redirect()
            ->route('admin.ventas.index')
            ->with('success', "Estado del pedido #{$pedido->id} actualizado a {$pedido->estado}.");
    }
}
