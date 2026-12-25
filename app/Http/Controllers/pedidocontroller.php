<?php

namespace App\Http\Controllers;

use App\Models\categoria;
use App\Models\pedido;
use App\Models\producto;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class pedidocontroller extends Controller
{
    public function index()
    {
        $productos = producto::with([
            'categoria',
            'extras' => fn ($query) => $query->where('activo', true),
        ])->where('activo', true)->get();
        $categorias = categoria::all();

        return view('pedidos.index', [
            'productos' => $productos,
            'categorias' => $categorias,
        ]);
    }

    public function store(Request $request)
    {
        $datos = $request->validate([
            'productos' => ['required', 'array', 'min:1'],
            'productos.*.id' => ['required', 'integer', 'exists:productos,id'],
            'productos.*.cantidad' => ['required', 'integer', 'min:1'],
            'productos.*.extras' => ['nullable', 'array'],
            'productos.*.extras.*' => ['integer', 'exists:extras,id'],
            'nota' => ['nullable', 'string', 'max:500'],
            'tipo_entrega' => ['required', 'in:buscar,llevar'],
            'cliente.nombre' => ['required_if:tipo_entrega,llevar', 'nullable', 'string', 'max:255'],
            'cliente.direccion' => ['required_if:tipo_entrega,llevar', 'nullable', 'string', 'max:255'],
            'cliente.referencia' => ['nullable', 'string', 'max:500'],
        ]);

        $pedido = DB::transaction(function () use ($datos) {
            $ids = collect($datos['productos'])->pluck('id')->unique();
            $productosBD = producto::with([
                'extras' => fn ($query) => $query->where('activo', true),
            ])->whereIn('id', $ids)->get()->keyBy('id');

            $totalReal = 0;
            $detalles = [];

            foreach ($datos['productos'] as $item) {
                $prod = $productosBD[$item['id']];
                $extraIds = collect($item['extras'] ?? [])->map(fn ($id) => (int) $id)->unique();
                $extrasElegidos = $prod->extras->whereIn('id', $extraIds)->values();

                $costoExtras = (float) $extrasElegidos->sum('precio');
                $precioUnitario = (float) $prod->precio + $costoExtras;
                $subtotal = $precioUnitario * $item['cantidad'];
                $totalReal += $subtotal;

                $detalles[] = [
                    'producto_id' => $prod->id,
                    'nombre_producto' => $prod->nombre,
                    'extras' => $extrasElegidos->map(fn ($extra) => [
                        'id' => $extra->id,
                        'nombre' => $extra->nombre,
                        'precio' => (float) $extra->precio,
                    ])->all(),
                    'cantidad' => $item['cantidad'],
                    'precio_unitario' => $precioUnitario,
                    'subtotal' => $subtotal,
                ];
            }

            $pedido = pedido::create([
                'nombre_cliente' => $datos['cliente']['nombre'] ?? null,
                'direccion' => $datos['cliente']['direccion'] ?? null,
                'referencia' => $datos['cliente']['referencia'] ?? null,
                'nota' => $datos['nota'] ?? null,
                'tipo_entrega' => $datos['tipo_entrega'],
                'total' => $totalReal,
            ]);
            $pedido->detalles()->createMany($detalles);

            return $pedido->load('detalles');
        });

        return response()->json([
            'ok' => true,
            'pedido_id' => $pedido->id,
            'whatsapp_url' => $this->buildWhatsAppUrl($pedido),
        ], 201);
    }

    public function buildWhatsAppUrl(pedido $pedido): ?string
    {
        $numero = preg_replace('/\D+/', '', (string) config('services.whatsapp.number'));

        if ($numero === '') {
            return null;
        }

        $formatMoney = static fn (float $amount): string => '$'.number_format($amount, 2).' MXN';

        $lineas = [
            "*Nuevo Pedido #{$pedido->id}*",
            '',
            '*Productos:*',
        ];

        foreach ($pedido->detalles as $detalle) {
            $nombresExtras = collect($detalle->extras ?? [])->pluck('nombre')->filter()->implode(', ');
            $nombreProducto = $nombresExtras !== ''
                ? "{$detalle->nombre_producto} (+ {$nombresExtras})"
                : $detalle->nombre_producto;

            $lineas[] = "• {$detalle->cantidad}x {$nombreProducto} — {$formatMoney((float) $detalle->subtotal)}";
        }

        $lineas[] = '';
        $lineas[] = "*Total:* {$formatMoney((float) $pedido->total)}";
        $lineas[] = '*Entrega:* '.($pedido->tipo_entrega === 'llevar' ? 'Para llevar (domicilio)' : 'Pasar a recoger');

        if ($pedido->tipo_entrega === 'llevar') {
            $lineas[] = "*Nombre:* {$pedido->nombre_cliente}";
            $lineas[] = "*Dirección:* {$pedido->direccion}";

            if (filled($pedido->referencia)) {
                $lineas[] = "*Referencia:* {$pedido->referencia}";
            }
        }

        if (filled($pedido->nota)) {
            $lineas[] = "*Nota:* {$pedido->nota}";
        }

        $mensaje = implode("\n", $lineas);

        return "https://wa.me/{$numero}?text=".rawurlencode($mensaje);
    }
}
