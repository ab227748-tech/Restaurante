<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class producto extends Model
{
    protected $fillable = [
        'nombre',
        'descripcion',
        'precio',
        'imagen',
        'categoriaid',
        'activo',
    ];

    public function categoria()
    {
        return $this->belongsTo(categoria::class, 'categoriaid');
    }

    public function extras()
    {
        return $this->belongsToMany(extra::class, 'extra_producto', 'producto_id', 'extra_id');
    }
}
