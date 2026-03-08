<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\MateriaPrima;
use App\Models\SolicitudProveedor;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class InventarioController extends Controller
{
    public function index(Request $request)
    {
        $q = trim((string)$request->get('q', ''));
        $cat = $request->get('cat', ''); // tapioca|banderilla|ambos|''

        $materias = MateriaPrima::query()
            ->with('proveedor')
            ->when($cat !== '', fn($qq) => $qq->where('categoria', $cat))
            ->when($q !== '', fn($qq) => $qq->where('nombre', 'like', "%$q%")->orWhere('sku', 'like', "%$q%"))
            ->orderBy('nombre')
            ->get();

        return view('administrador.inventario.index', compact('materias', 'q', 'cat'));
    }

    public function pedirProveedor(Request $request, MateriaPrima $materia)
    {
        // Demo: crea solicitud "enviada" y programa restock en 60s
        abort_unless($materia->proveedor_id, 422);

        $cantidad = max(0, (int)($materia->maximo - $materia->cantidad_actual));

        $sol = SolicitudProveedor::create([
            'proveedor_id' => $materia->proveedor_id,
            'materia_prima_id' => $materia->id,
            'cantidad_solicitada' => $cantidad,
            'estado' => 'enviada',
            'enviada_en' => now(),
            'simulacion_restock_en' => now()->addSeconds(3),
            'solicitado_por' => $request->user()->id,
            'canal' => 'demo',
            'nota' => 'Solicitud demo: actualizar stock a máximo en 60s.'
        ]);

        return response()->json([
            'ok' => true,
            'message' => 'Solicitud enviada (demo).',
            'solicitud_id' => $sol->id,
            'restock_at' => $sol->simulacion_restock_en->timestamp,
            'maximo' => $materia->maximo,
        ]);
    }

    public function aplicarRestock(Request $request, MateriaPrima $materia)
    {
        // Solo aplica si existe una solicitud enviada cuyo restock ya "tocó"
        $sol = SolicitudProveedor::where('materia_prima_id', $materia->id)
            ->where('estado', 'enviada')
            ->orderByDesc('id')
            ->first();

        if (!$sol) {
            return response()->json(['ok' => false, 'message' => 'No hay solicitud pendiente.'], 404);
        }

        // Si aún no pasan 60s, no actualiza (para que sea coherente)
        if ($sol->simulacion_restock_en && now()->lt($sol->simulacion_restock_en)) {
            return response()->json([
                'ok' => false,
                'message' => 'Aún no se cumple el minuto.',
                'seconds_left' => now()->diffInSeconds($sol->simulacion_restock_en)
            ], 409);
        }

        DB::transaction(function () use ($materia, $sol) {
            $materia->update(['cantidad_actual' => $materia->maximo]);
            $sol->update(['estado' => 'recibida']);
        });

        return response()->json([
            'ok' => true,
            'message' => 'Stock actualizado.',
            'cantidad_actual' => $materia->maximo
        ]);
    }
}
