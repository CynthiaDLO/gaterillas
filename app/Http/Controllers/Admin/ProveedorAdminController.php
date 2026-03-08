<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\MateriaPrima;
use App\Models\Proveedor;
use App\Models\Reabastecimiento;
use App\Models\ReabastecimientoEvento;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ProveedorAdminController extends Controller
{
    public function index(Request $request)
    {
        $this->procesarEntregasPendientes();

        $qProv = trim((string)$request->get('qprov', ''));
        $qMp   = trim((string)$request->get('qmp', ''));
        $cat   = $request->get('categoria', '');

        $proveedores = Proveedor::query()
            ->when($qProv !== '', fn($qq) => $qq->where('nombre', 'like', "%$qProv%"))
            ->orderBy('activo', 'desc')
            ->orderBy('nombre')
            ->get();

        $materias = MateriaPrima::query()
            ->with('proveedor')
            ->when($qMp !== '', function ($qq) use ($qMp) {
                $qq->where(function ($q) use ($qMp) {
                    $q->where('nombre', 'like', "%$qMp%")
                        ->orWhere('sku', 'like', "%$qMp%");
                });
            })
            ->when(in_array($cat, ['tapioca', 'banderilla', 'ambos'], true), fn($qq) => $qq->where('categoria', $cat))
            ->orderBy('categoria')
            ->orderBy('nombre')
            ->get();

        $pendientes = Reabastecimiento::whereIn('estado', ['pendiente', 'en_proceso'])->count();
        $bajos = MateriaPrima::whereColumn('cantidad_actual', '<=', 'minimo')->count();
        $totalMP = MateriaPrima::count();

        $comprasPorProveedor = Reabastecimiento::selectRaw('proveedor_id, COUNT(*) as solicitudes, SUM(cantidad_solicitada) as total_unidades')
            ->groupBy('proveedor_id')
            ->with('proveedor')
            ->orderByDesc('solicitudes')
            ->limit(8)
            ->get();

        $historial = Reabastecimiento::with([
            'proveedor',
            'materiaPrima',
            'admin',
            'eventos.admin'
        ])
            ->latest()
            ->limit(20)
            ->get();

        $rendimiento = Reabastecimiento::selectRaw("
            proveedor_id,
            COUNT(*) as total,
            SUM(CASE WHEN estado='entregado' THEN 1 ELSE 0 END) as entregados,
            AVG(TIMESTAMPDIFF(MINUTE, created_at, entregado_en)) as tiempo_promedio_min
        ")
            ->groupBy('proveedor_id')
            ->with('proveedor')
            ->orderByDesc('entregados')
            ->get()
            ->map(function ($r) {
                $r->cumplimiento = $r->total > 0 ? round(($r->entregados / $r->total) * 100) : 0;
                $r->tiempo_promedio_min = $r->tiempo_promedio_min ? round($r->tiempo_promedio_min) : null;
                return $r;
            });

        return view('administrador.proveedores.index', compact(
            'proveedores',
            'materias',
            'pendientes',
            'bajos',
            'totalMP',
            'comprasPorProveedor',
            'historial',
            'rendimiento',
            'qProv',
            'qMp',
            'cat'
        ));
    }

    private function procesarEntregasPendientes(): void
    {
        DB::transaction(function () {
            $pendientes = Reabastecimiento::where('estado', 'pendiente')
                ->where('tipo_reabastecimiento', 'espera_1_minuto')
                ->whereNotNull('programado_para')
                ->where('programado_para', '<=', now())
                ->with('materiaPrima')
                ->lockForUpdate()
                ->get();

            foreach ($pendientes as $r) {
                $mp = $r->materiaPrima;
                if (!$mp) {
                    continue;
                }

                $r->update([
                    'estado' => 'en_proceso',
                ]);

                $this->registrarEvento(
                    $r->id,
                    'en_proceso',
                    'El proveedor está siendo procesado para entrega.',
                    $r->admin_id
                );

                $mp->update([
                    'cantidad_actual' => $mp->maximo
                ]);

                $r->update([
                    'estado' => 'entregado',
                    'entregado_en' => now(),
                    'stock_despues' => $mp->cantidad_actual,
                ]);

                $this->registrarEvento(
                    $r->id,
                    'entregado',
                    'Materia prima entregada y stock actualizado al máximo.',
                    $r->admin_id
                );
            }
        });
    }

    private function registrarEvento(int $reabastecimientoId, string $estado, ?string $descripcion = null, ?int $adminId = null): void
    {
        ReabastecimientoEvento::create([
            'reabastecimiento_id' => $reabastecimientoId,
            'estado' => $estado,
            'descripcion' => $descripcion,
            'admin_id' => $adminId,
        ]);
    }

    public function storeProveedor(Request $request)
    {
        $data = $request->validate([
            'nombre' => 'required|string|max:150',
            'razon_social' => 'nullable|string|max:190',
            'rfc' => 'nullable|string|max:20',
            'contacto' => 'nullable|string|max:120',
            'email' => 'nullable|email|max:190',
            'telefono' => 'nullable|string|max:30',
            'ciudad' => 'nullable|string|max:80',
            'estado' => 'nullable|string|max:60',
            'condiciones_pago' => 'nullable|string|max:80',
            'tiempo_entrega_dias' => 'nullable|integer|min:0|max:30',
            'calificacion' => 'nullable|numeric|min:0|max:5',
            'activo' => 'nullable|boolean',
        ]);

        $data['activo'] = $request->boolean('activo', true);

        Proveedor::create($data);

        return back()->with('ok', 'Proveedor creado.');
    }

    public function updateProveedor(Request $request, Proveedor $proveedor)
    {
        $data = $request->validate([
            'nombre' => 'required|string|max:150',
            'razon_social' => 'nullable|string|max:190',
            'rfc' => 'nullable|string|max:20',
            'contacto' => 'nullable|string|max:120',
            'email' => 'nullable|email|max:190',
            'telefono' => 'nullable|string|max:30',
            'ciudad' => 'nullable|string|max:80',
            'estado' => 'nullable|string|max:60',
            'condiciones_pago' => 'nullable|string|max:80',
            'tiempo_entrega_dias' => 'nullable|integer|min:0|max:30',
            'calificacion' => 'nullable|numeric|min:0|max:5',
            'activo' => 'nullable|boolean',
        ]);

        $data['activo'] = $request->boolean('activo', false);

        $proveedor->update($data);

        return back()->with('ok', 'Proveedor actualizado.');
    }

    public function destroyProveedor(Proveedor $proveedor)
    {
        $proveedor->delete();

        return back()->with('ok', 'Proveedor eliminado.');
    }

    public function storeMateria(Request $request)
    {
        $data = $request->validate([
            'sku' => 'required|string|max:30|unique:materias_primas,sku',
            'nombre' => 'required|string|max:120',
            'categoria' => 'required|in:tapioca,banderilla,ambos',
            'unidad' => 'required|string|max:15',
            'cantidad_actual' => 'required|integer|min:0|max:9999',
            'minimo' => 'required|integer|min:0|max:9999',
            'maximo' => 'required|integer|min:1|max:9999',
            'costo_unitario' => 'nullable|numeric|min:0|max:999999',
            'ubicacion' => 'nullable|string|max:80',
            'caducidad' => 'nullable|date',
            'proveedor_id' => 'nullable|exists:proveedores,id',
            'tipo_reabastecimiento' => 'required|in:inmediato,espera_1_minuto',
            'activo' => 'nullable|boolean',
        ]);

        $data['activo'] = $request->boolean('activo', true);

        MateriaPrima::create($data);

        return back()->with('ok', 'Materia prima creada.');
    }

    public function updateMateria(Request $request, MateriaPrima $mp)
    {
        $data = $request->validate([
            'nombre' => 'required|string|max:120',
            'categoria' => 'required|in:tapioca,banderilla,ambos',
            'unidad' => 'required|string|max:15',
            'cantidad_actual' => 'required|integer|min:0|max:9999',
            'minimo' => 'required|integer|min:0|max:9999',
            'maximo' => 'required|integer|min:1|max:9999',
            'costo_unitario' => 'nullable|numeric|min:0|max:999999',
            'ubicacion' => 'nullable|string|max:80',
            'caducidad' => 'nullable|date',
            'proveedor_id' => 'nullable|exists:proveedores,id',
            'tipo_reabastecimiento' => 'required|in:inmediato,espera_1_minuto',
            'activo' => 'nullable|boolean',
        ]);

        $data['activo'] = $request->boolean('activo', false);

        $mp->update($data);

        return back()->with('ok', 'Materia prima actualizada.');
    }

    public function pedir(Request $request, MateriaPrima $mp)
    {
        $data = $request->validate([
            'motivo' => 'required|in:falta,perdida,caducidad,dano,otra',
            'motivo_otro' => 'nullable|string|max:255',
        ]);

        if ($data['motivo'] === 'otra' && blank($data['motivo_otro'])) {
            return back()->with('error', 'Debes escribir el motivo cuando selecciones "otra".');
        }

        if (!$mp->proveedor_id) {
            return back()->with('error', 'Asigna un proveedor a esta materia prima antes de pedir.');
        }

        if ($mp->cantidad_actual > $mp->minimo) {
            return back()->with('error', 'Solo se permite pedir cuando el stock está en mínimo o menor.');
        }

        $yaPendiente = Reabastecimiento::where('materia_prima_id', $mp->id)
            ->whereIn('estado', ['pendiente', 'en_proceso'])
            ->exists();

        if ($yaPendiente) {
            return back()->with('error', 'Ya existe una solicitud pendiente para este insumo.');
        }

        $cantidad = max(0, $mp->maximo - $mp->cantidad_actual);
        $tipo = $mp->tipo_reabastecimiento ?? 'espera_1_minuto';

        DB::transaction(function () use ($request, $mp, $cantidad, $tipo, $data) {
            $reab = Reabastecimiento::create([
                'materia_prima_id' => $mp->id,
                'proveedor_id' => $mp->proveedor_id,
                'admin_id' => $request->user()->id,
                'cantidad_solicitada' => $cantidad,
                'stock_antes' => $mp->cantidad_actual,
                'stock_despues' => $mp->cantidad_actual,
                'tipo_reabastecimiento' => $tipo,
                'motivo' => $data['motivo'],
                'motivo_otro' => $data['motivo'] === 'otra' ? $data['motivo_otro'] : null,
                'estado' => 'pendiente',
                'programado_para' => $tipo === 'espera_1_minuto' ? now()->addMinute() : null,
                'nota' => $tipo === 'inmediato'
                    ? 'Reabastecimiento inmediato.'
                    : 'Solicitud programada para entrega en 1 minuto.'
            ]);

            $this->registrarEvento(
                $reab->id,
                'pendiente',
                'Solicitud creada.',
                $request->user()->id
            );

            if ($tipo === 'inmediato') {
                $reab->update([
                    'estado' => 'en_proceso',
                ]);

                $this->registrarEvento(
                    $reab->id,
                    'en_proceso',
                    'Solicitud procesada de forma inmediata.',
                    $request->user()->id
                );

                $mp->update([
                    'cantidad_actual' => $mp->maximo
                ]);

                $reab->update([
                    'estado' => 'entregado',
                    'entregado_en' => now(),
                    'stock_despues' => $mp->cantidad_actual,
                ]);

                $this->registrarEvento(
                    $reab->id,
                    'entregado',
                    'Materia prima entregada de forma inmediata.',
                    $request->user()->id
                );
            }
        });

        if ($tipo === 'inmediato') {
            return back()->with('ok', 'Solicitud procesada y stock actualizado inmediatamente.');
        }

        return back()->with('ok', 'Solicitud enviada. En 1 minuto se actualizará el stock al recargar la página.');
    }

    public function autoAsignar(Request $request)
    {
        $provRapido = Proveedor::where('activo', 1)->orderBy('tiempo_entrega_dias')->first();

        if (!$provRapido) {
            return back()->with('error', 'No hay proveedores activos.');
        }

        MateriaPrima::whereNull('proveedor_id')->update(['proveedor_id' => $provRapido->id]);

        return back()->with('ok', 'Auto-asignación aplicada a materias primas sin proveedor.');
    }
}
