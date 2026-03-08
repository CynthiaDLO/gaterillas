<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Proveedor;
use Illuminate\Http\Request;

class ProveedorController extends Controller
{
    public function index(Request $request)
    {
        $q = trim((string)$request->get('q', ''));

        $proveedores = Proveedor::query()
            ->when($q !== '', fn($qq) => $qq->where('nombre', 'like', "%$q%")
                ->orWhere('rfc', 'like', "%$q%")
                ->orWhere('email', 'like', "%$q%"))
            ->orderByDesc('activo')
            ->orderBy('nombre')
            ->paginate(12)
            ->withQueryString();

        return view('administrador.proveedores.index', compact('proveedores', 'q'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nombre' => 'required|string|max:160',
            'razon_social' => 'nullable|string|max:190',
            'rfc' => 'nullable|string|max:20',
            'contacto' => 'nullable|string|max:160',
            'email' => 'nullable|email|max:190',
            'telefono' => 'nullable|string|max:30',
            'whatsapp' => 'nullable|string|max:30',
            'direccion' => 'nullable|string|max:255',
            'ciudad' => 'nullable|string|max:80',
            'estado' => 'nullable|string|max:80',
            'codigo_postal' => 'nullable|string|max:10',
            'condiciones_pago' => 'nullable|string|max:120',
            'tiempo_entrega_dias' => 'nullable|integer|min:0|max:60',
            'calificacion' => 'nullable|numeric|min:0|max:5',
            'activo' => 'nullable|boolean',
            'notas' => 'nullable|string|max:2000',
        ]);

        $data['activo'] = $request->boolean('activo', true);
        $data['tiempo_entrega_dias'] = $data['tiempo_entrega_dias'] ?? 1;
        $data['calificacion'] = $data['calificacion'] ?? 5;

        Proveedor::create($data);

        return back()->with('ok', 'Proveedor creado.');
    }

    public function update(Request $request, Proveedor $proveedor)
    {
        $data = $request->validate([
            'nombre' => 'required|string|max:160',
            'razon_social' => 'nullable|string|max:190',
            'rfc' => 'nullable|string|max:20',
            'contacto' => 'nullable|string|max:160',
            'email' => 'nullable|email|max:190',
            'telefono' => 'nullable|string|max:30',
            'whatsapp' => 'nullable|string|max:30',
            'direccion' => 'nullable|string|max:255',
            'ciudad' => 'nullable|string|max:80',
            'estado' => 'nullable|string|max:80',
            'codigo_postal' => 'nullable|string|max:10',
            'condiciones_pago' => 'nullable|string|max:120',
            'tiempo_entrega_dias' => 'nullable|integer|min:0|max:60',
            'calificacion' => 'nullable|numeric|min:0|max:5',
            'activo' => 'nullable|boolean',
            'notas' => 'nullable|string|max:2000',
        ]);

        $data['activo'] = $request->boolean('activo', false);
        $proveedor->update($data);

        return back()->with('ok', 'Proveedor actualizado.');
    }

    public function destroy(Proveedor $proveedor)
    {
        $proveedor->delete();
        return back()->with('ok', 'Proveedor eliminado.');
    }
}
