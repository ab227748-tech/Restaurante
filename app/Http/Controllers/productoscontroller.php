<?php

namespace App\Http\Controllers;

use App\Models\categoria;
use App\Models\producto;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use App\Models\extra;

class productoscontroller extends Controller
{

    protected $productos;

    public function __construct(producto $productos)
    {
        $this->productos = $productos;
    }

    public function index()
    {

        $productos = producto::with(['categoria', 'extras'])->get();
        $categorias = categoria::where('estado', true)->get();
        $extras = extra::where('activo', true)->get();

        return view('admin.productos.index', [
            'productos' => $productos,
            'categorias' => $categorias,
            'extras' => $extras,
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'nombre' => ['required', 'string', 'min:4', 'max:255'],
            'descripcion' => ['required', 'string', 'min:10', 'max:255'],
            'precio' => ['required', 'numeric', 'min:0'],
            'categoriaid' => ['required', 'integer', 'exists:categorias,id'],
            'vistaprincipal' => ['required', 'in:si,no'],
            'imagen' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        $nombreImagen = 'logo.png';

        //Si se sube una imagen lo guarda en la carpeta public/imagenes
        if ($request->hasFile('imagen')) {
            $archivo = $request->file('imagen');
            $extension = strtolower($archivo->getClientOriginalExtension());
            $nombreBase = Str::slug($request->input('nombre'), '');
            $nombreImagen = "{$nombreBase}.{$extension}";

            $archivo->move(public_path('imagenes'), $nombreImagen);
        }

        $producto   = new producto();
        $producto->nombre          = $request->input('nombre');
        $producto->descripcion     = $request->input('descripcion');
        $producto->precio          = $request->input('precio');
        $producto->categoriaid    = $request->input('categoriaid');
        $producto->imagen          = $nombreImagen;
        $producto->save();

        if (!is_object($producto)) {
            throw new \ErrorException("Producto no creado.", 422);
        }

        $producto->extras()->sync($request->input('extras', []));

        return redirect()
            ->route('admin.productos.index')
            ->with('success', 'Producto creado correctamente.');
    }


    public function update(Request $request, $id)
    {
        $request->validate([
            'nombre' => ['required', 'string', 'min:4', 'max:255'],
            'descripcion' => ['required', 'string', 'min:10', 'max:255'],
            'precio' => ['required', 'numeric', 'min:0'],
            'categoriaid' => ['required', 'integer', 'exists:categorias,id'],
            'vistaprincipal' => ['required', 'in:si,no'],
            'imagen' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        $producto = producto::findOrFail($id);

        if ($request->hasFile('imagen')) {
            $archivo = $request->file('imagen');
            $extension = strtolower($archivo->getClientOriginalExtension());
            $nombreBase = Str::slug($request->input('nombre'), '');
            $nombreImagen = "{$nombreBase}.{$extension}";

            // Borra la imagen anterior si existía, no es logo.png y cambió de nombre/extensión
            $rutaAnterior = public_path("imagenes/{$producto->imagen}");
            if (
                $producto->imagen
                && $producto->imagen !== 'logo.png'
                && $producto->imagen !== $nombreImagen
                && file_exists($rutaAnterior)
            ) {
                unlink($rutaAnterior);
            }

            $archivo->move(public_path('imagenes'), $nombreImagen);
            $producto->imagen = $nombreImagen;
        }

        $producto->nombre = $request->input('nombre');
        $producto->descripcion = $request->input('descripcion');
        $producto->precio = $request->input('precio');
        $producto->categoriaid = $request->input('categoriaid');
        $producto->save();

        if (!is_object($producto)) {
            throw new \ErrorException("Producto no actualizado.", 422);
        }

        $producto->extras()->sync($request->input('extras', []));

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
