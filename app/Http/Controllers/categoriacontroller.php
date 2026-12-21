<?php

namespace App\Http\Controllers;

use App\Models\categoria;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class categoriacontroller extends Controller
{
    public function index(): View
    {
        $categorias = categoria::all();

        return view('admin.categorias.index', [
            'categorias' => $categorias,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $datos = $request->validate([
            'nombrecategoria' => ['required', 'string', 'min:3', 'max:255'],
        ]);

        categoria::create([
            'nombrecategoria' => $datos['nombrecategoria'],
            'estado' => true,
        ]);

        return redirect()
            ->route('admin.categorias.index')
            ->with('success', 'Categoría creada correctamente.');
    }

    public function update(Request $request, int $id): RedirectResponse
    {
        $datos = $request->validate([
            'nombrecategoria' => ['required', 'string', 'min:3', 'max:255'],
        ]);

        $categoria = categoria::findOrFail($id);
        $categoria->nombrecategoria = $datos['nombrecategoria'];
        $categoria->save();

        return redirect()
            ->route('admin.categorias.index')
            ->with('success', 'Categoría actualizada correctamente.');
    }

    public function updateEstado(int $id): RedirectResponse
    {
        $categoria = categoria::findOrFail($id);
        $categoria->estado = ! $categoria->estado;
        $categoria->save();

        return redirect()
            ->route('admin.categorias.index')
            ->with('success', 'Estado de la categoría actualizado correctamente.');
    }
}
