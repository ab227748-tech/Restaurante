<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class pedido extends Model
{
    protected $fillable = ['nombre_cliente', 'direccion', 'referencia', 'nota', 'tipo_entrega', 'total', 'estado'];

    public function detalles()
    {
        return $this->hasMany(detalle_pedido::class, 'pedido_id');
    }
}
