<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class detalle_pedido extends Model
{
    protected $table = 'detalle_pedidos';
    protected $fillable = ['pedido_id', 'producto_id', 'nombre_producto', 'cantidad', 'precio_unitario', 'subtotal'];
}
