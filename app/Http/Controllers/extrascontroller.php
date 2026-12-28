<?php

namespace App\Http\Controllers;

use App\Models\extra;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class extrascontroller extends Controller
{
    public function index(): View
    {
        $extras = extra::all();

        return view('admin.extras.index', [
            'extras' => $extras,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $datos = $request->validate([
            'nombre' => ['required', 'string', 'min:3', 'max:255'],
            'precio' => ['required', 'numeric', 'min:0.01', 'max:1000000'],
        ]);

        extra::create([
            'nombre' => $datos['nombre'],
            'precio' => $datos['precio'],
            'estado' => true,
        ]);

        return redirect()
            ->route('admin.extras.index')
            ->with('success', 'El producto extra se creó correctamente.');
    }

    public function update(Request $request, int $id): RedirectResponse
    {
        $datos = $request->validate([
            'nombre' => ['required', 'string', 'min:3', 'max:255'],
            'precio' => ['required', 'numeric', 'min:0.01', 'max:1000000'],
        ]);

        $extra = extra::findOrFail($id);
        $extra->nombre = $datos['nombre'];
        $extra->precio = $datos['precio'];
        $extra->save();

        return redirect()
            ->route('admin.extras.index')
            ->with('success', 'El producto extra se actualizó correctamente.');
    }

    public function updateEstado(int $id): RedirectResponse
    {
        $extra = extra::findOrFail($id);
        $extra->activo = ! $extra->activo;
        $extra->save();

        return redirect()
            ->route('admin.extras.index')
            ->with('success', 'Estado del producto extra actualizado correctamente.');
    }
}
