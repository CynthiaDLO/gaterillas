<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class AdminUsuariosController extends Controller
{
    public function index(Request $request)
    {
        $q      = trim((string) $request->get('q', ''));
        $estado = $request->get('estado'); // success|warning|danger|null
        $rol    = $request->get('rol');    // cliente|vendedor|administrador|null
        $orden  = $request->get('orden', 'gastado'); // gastado|pedidos|reciente|nombre

        // ✅ Base SIN leftJoin + groupBy (evita ONLY_FULL_GROUP_BY)
        $users = User::query()
            ->when(
                $rol,
                fn($qq) => $qq->whereHas('roles', fn($r) => $r->where('name', $rol)),
                fn($qq) => $qq->whereHas('roles', fn($r) => $r->where('name', 'cliente'))
            )
            ->when($q !== '', function ($qq) use ($q) {
                $qq->where(function ($w) use ($q) {
                    $w->where('users.name', 'like', "%{$q}%")
                        ->orWhere('users.email', 'like', "%{$q}%")
                        ->orWhere('users.telefono', 'like', "%{$q}%");
                });
            })
            // métricas (solo pedidos completados)
            ->withCount(['pedidos as total_pedidos' => fn($p) => $p->where('estado', 'completado')])
            ->withSum(['pedidos as total_gastado' => fn($p) => $p->where('estado', 'completado')], 'total')
            ->withMax(['pedidos as ultima_compra' => fn($p) => $p->where('estado', 'completado')], 'created_at');

        // ✅ Orden (por alias calculados)
        if ($orden === 'pedidos') {
            $users->orderByDesc('total_pedidos');
        } elseif ($orden === 'reciente') {
            $users->orderByDesc('ultima_compra');
        } elseif ($orden === 'nombre') {
            $users->orderBy('users.name');
        } else { // gastado
            $users->orderByDesc('total_gastado');
        }

        $users = $users->paginate(12)->withQueryString();

        // ✅ Estado (actividad) + ticket promedio en PHP
        $users->getCollection()->transform(function ($u) {
            $ultima = $u->ultima_compra ? now()->diffInDays(Carbon::parse($u->ultima_compra)) : null;
            $total  = (int) ($u->total_pedidos ?? 0);

            if ($total >= 5 || ($ultima !== null && $ultima <= 7)) {
                $u->estado_badge = 'success';
                $u->estado_texto = 'Recurrente';
            } elseif ($total >= 2 || ($ultima !== null && $ultima <= 30)) {
                $u->estado_badge = 'warning';
                $u->estado_texto = 'Regular';
            } else {
                $u->estado_badge = 'danger';
                $u->estado_texto = 'Riesgo';
            }

            $gastado = (float) ($u->total_gastado ?? 0);
            $u->ticket_promedio = $total > 0 ? ($gastado / $total) : 0;

            return $u;
        });

        // ✅ Filtro por estado (ya calculado)
        if (in_array($estado, ['success', 'warning', 'danger'], true)) {
            $users->setCollection(
                $users->getCollection()->filter(fn($u) => $u->estado_badge === $estado)->values()
            );
        }

        // ✅ Destacados (Top 5 por gasto) SIN groupBy
        $top = User::query()
            ->whereHas('roles', fn($r) => $r->where('name', 'cliente'))
            ->withSum(['pedidos as total_gastado' => fn($p) => $p->where('estado', 'completado')], 'total')
            ->orderByDesc('total_gastado')
            ->limit(5)
            ->get();

        // ✅ En riesgo (sin compras o > 60 días) SIN groupBy
        $riesgo = User::query()
            ->whereHas('roles', fn($r) => $r->where('name', 'cliente'))
            ->withMax(['pedidos as ultima_compra' => fn($p) => $p->where('estado', 'completado')], 'created_at')
            ->get()
            ->filter(function ($u) {
                $ultima = $u->ultima_compra ? now()->diffInDays(Carbon::parse($u->ultima_compra)) : null;
                return $ultima === null || $ultima > 60;
            })
            ->take(5)
            ->values();

        return view('administrador.usuarios.index', compact(
            'users',
            'top',
            'riesgo',
            'q',
            'rol',
            'estado',
            'orden'
        ));
    }

    public function show(User $user)
    {
        $user->load('roles');

        // KPIs del usuario (solo completados)
        $kpis = $user->pedidos()
            ->where('estado', 'completado')
            ->selectRaw("COUNT(*) as total_pedidos, COALESCE(SUM(total),0) as total_gastado, MAX(created_at) as ultima_compra")
            ->first();

        $metodoPago = $user->pedidos()
            ->where('estado', 'completado')
            ->select('metodo_pago', DB::raw('COUNT(*) as total'))
            ->groupBy('metodo_pago')
            ->orderByDesc('total')
            ->first();

        // Top compras por “snapshot” nombre_producto
        $topCompras = DB::table('pedido_items')
            ->join('pedidos', 'pedido_items.pedido_id', '=', 'pedidos.id')
            ->where('pedidos.user_id', $user->id)
            ->where('pedidos.estado', 'completado')
            ->select('pedido_items.nombre_producto', DB::raw('SUM(pedido_items.cantidad) as total'))
            ->groupBy('pedido_items.nombre_producto')
            ->orderByDesc('total')
            ->limit(5)
            ->get();

        // Últimos pedidos (si no tienes relación sucursal, quita ->with('sucursal'))
        $ultimosPedidos = $user->pedidos()
            ->latest()
            ->limit(10)
            ->get();

        $ventasPorMes = $user->pedidos()
            ->where('estado', 'completado')
            ->selectRaw("DATE_FORMAT(created_at, '%Y-%m') as mes, SUM(total) as total")
            ->groupBy('mes')
            ->orderBy('mes')
            ->pluck('total', 'mes');

        return view('administrador.usuarios.show', compact(
            'user',
            'kpis',
            'metodoPago',
            'topCompras',
            'ultimosPedidos',
            'ventasPorMes'
        ));
    }
}
