<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pedido;
use App\Models\Sucursal;
use Illuminate\Http\Request;

class PedidoAdminController extends Controller
{
    public function index(Request $request)
    {
        $q = Pedido::query()->with(['user', 'sucursal'])->latest();

        if ($request->filled('estado')) {
            $q->where('estado', $request->estado);
        }

        if ($request->filled('prioridad')) {
            $q->where('prioridad', $request->prioridad);
        }

        if ($request->filled('metodo_pago')) {
            $q->where('metodo_pago', $request->metodo_pago);
        }

        if ($request->filled('sucursal_id')) {
            $q->where('sucursal_id', $request->sucursal_id);
        }

        if ($request->filled('buscar')) {
            $term = trim($request->buscar);
            $q->where(function ($qq) use ($term) {
                $qq->where('id', $term)
                    ->orWhere('telefono', 'like', "%$term%")
                    ->orWhereHas('user', fn($u) => $u->where('name', 'like', "%$term%")->orWhere('email', 'like', "%$term%"));
            });
        }

        if ($request->filled('desde')) {
            $q->whereDate('created_at', '>=', $request->desde);
        }
        if ($request->filled('hasta')) {
            $q->whereDate('created_at', '<=', $request->hasta);
        }

        $pedidos = $q->paginate(12)->withQueryString();
        $sucursales = Sucursal::where('activo', 1)->orderBy('nombre')->get();

        return view('administrador.pedidos.index', compact('pedidos', 'sucursales'));
    }

    public function edit(Pedido $pedido)
    {
        $pedido->load(['user', 'items', 'sucursal']);
        $sucursales = Sucursal::where('activo', 1)->orderBy('nombre')->get();

        return view('administrador.pedidos.edit', compact('pedido', 'sucursales'));
    }

    public function update(Request $request, Pedido $pedido)
    {
        $data = $request->validate([
            'estado' => ['required', 'in:recibido,en_preparacion,listo_para_recoger,entregado,cancelado,completado'],
            'prioridad' => ['required', 'in:normal,alta'],
            'tiempo_estimado_min' => ['nullable', 'integer', 'min:1', 'max:240'],
            'propina' => ['nullable', 'numeric', 'min:0'],
            'metodo_pago' => ['nullable', 'string', 'max:40'],
            'telefono' => ['nullable', 'string', 'max:30'],
            'direccion' => ['nullable', 'string', 'max:255'],
            'sucursal_id' => ['nullable', 'exists:sucursales,id'],
            'notas_internas' => ['nullable', 'string', 'max:2000'],
        ]);

        // set completado_en si aplica
        if ($data['estado'] === 'completado' && !$pedido->completado_en) {
            $data['completado_en'] = now();
        }
        if ($data['estado'] !== 'completado') {
            $data['completado_en'] = null;
        }

        $pedido->update([
            'estado' => $data['estado'],
            'prioridad' => $data['prioridad'],
            'tiempo_estimado_min' => $data['tiempo_estimado_min'] ?? null,
            'propina' => $data['propina'] ?? 0,
            'metodo_pago' => $data['metodo_pago'] ?? null,
            'telefono' => $data['telefono'] ?? null,
            'direccion' => $data['direccion'] ?? null,
            'sucursal_id' => $data['sucursal_id'] ?? null,
            'notas_internas' => $data['notas_internas'] ?? null,
            'completado_en' => $data['completado_en'],
        ]);

        return redirect()->route('admin.pedidos.edit', $pedido)->with('ok', 'Pedido actualizado.');
    }
}
