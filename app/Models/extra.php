<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class extra extends Model
{
    protected $fillable = ['nombre', 'precio', 'activo'];

    public function productos()
    {
        return $this->belongsToMany(producto::class, 'extra_producto', 'extra_id', 'producto_id');
    }
}
