<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Producto;
use App\Models\ProductoVariante;
use Illuminate\Http\Request;

class ProductoController extends Controller
{
    public function index()
    {
        $productos = Producto::with(['variantes' => fn($q) => $q->orderBy('nombre')])
            ->orderBy('tipo')
            ->latest()
            ->get();

        return view('administrador.productos.index', compact('productos'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'tipo' => ['required', 'in:banderilla,tapioca'],
            'imagen' => ['nullable', 'string', 'max:255'],
            'activo' => ['nullable', 'boolean'],
        ]);

        $data['activo'] = $request->boolean('activo', true);

        Producto::create($data);

        return back()->with('ok', 'Producto creado.');
    }

    public function update(Request $request, Producto $producto)
    {
        $data = $request->validate([
            'tipo' => ['required', 'in:banderilla,tapioca'],
            'imagen' => ['nullable', 'string', 'max:255'],
            'activo' => ['nullable', 'boolean'],
        ]);

        $data['activo'] = $request->boolean('activo', false);

        $producto->update($data);

        return back()->with('ok', 'Producto actualizado.');
    }

    public function destroy(Producto $producto)
    {
        $producto->delete();
        return back()->with('ok', 'Producto eliminado.');
    }

    public function storeVariante(Request $request, Producto $producto)
    {
        $data = $request->validate([
            'nombre' => ['required', 'string', 'max:120'],
            'precio' => ['required', 'numeric', 'min:0'],
            'stock' => ['nullable', 'integer', 'min:0'],
            'activo' => ['nullable', 'boolean'],
        ]);

        $data['activo'] = $request->boolean('activo', true);

        $producto->variantes()->create($data);

        return back()->with('ok', 'Variante agregada.');
    }

    public function updateVariante(Request $request, ProductoVariante $variante)
    {
        $data = $request->validate([
            'nombre' => ['required', 'string', 'max:120'],
            'precio' => ['required', 'numeric', 'min:0'],
            'stock' => ['nullable', 'integer', 'min:0'],
            'activo' => ['nullable', 'boolean'],
        ]);

        $data['activo'] = $request->boolean('activo', false);

        $variante->update($data);

        return back()->with('ok', 'Variante actualizada.');
    }

    public function destroyVariante(ProductoVariante $variante)
    {
        $variante->delete();
        return back()->with('ok', 'Variante eliminada.');
    }
}
