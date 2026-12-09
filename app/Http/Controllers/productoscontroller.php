<?php

namespace App\Http\Controllers;

use App\Models\categoria;
use App\Models\producto;
use Illuminate\Http\Request;

class productoscontroller extends Controller
{
    public function index()
    {

        $productos = producto::with('categoria')->get();
        $categorias = categoria::all();

        return view('admin.productos.index', [
            'productos' => $productos,
            'categorias' => $categorias,
        ]);
    }

    public function store(Request $request)
    {
        $datos = $request->validate([
            'nombre' => ['required', 'string', 'min:4', 'max:255'],
            'descripcion' => ['required', 'string', 'min:10', 'max:255'],
            'precio' => ['required', 'numeric', 'min:0'],
            'categoriaid' => ['required', 'integer', 'exists:categorias,id'],
            'vistaprincipal' => ['required', 'in:si,no'],
        ]);

        $datos['imagen'] = 'logo.png';

        producto::create($datos);

        return redirect()
            ->route('admin.productos.index')
            ->with('success', 'Producto creado correctamente.');
    }


    public function update(Request $request, $id)
    {
        $datos = $request->validate([
            'nombre' => ['required', 'string', 'min:4', 'max:255'],
            'descripcion' => ['required', 'string', 'min:10', 'max:255'],
            'precio' => ['required', 'numeric', 'min:0'],
            'categoriaid' => ['required', 'integer', 'exists:categorias,id'],
            'vistaprincipal' => ['required', 'in:si,no'],
        ]);

        $producto = producto::findOrFail($id);

        $producto->update($datos);

        return redirect()
            ->route('admin.productos.index')
            ->with('success', 'Producto actualizado correctamente.');
    }

    public function updateDisponibilidad($id)
    {
        $producto = producto::findOrFail($id);

        $producto->activo = !$producto->activo;
        $producto->save();

        return redirect()
            ->route('admin.productos.index')
            ->with('success', 'Disponibilidad actualizada correctamente.');
    }
}
