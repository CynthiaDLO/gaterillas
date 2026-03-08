<?php

namespace App\Http\Controllers\Vendedor;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class VendedorClientesController extends Controller
{
    public function index(Request $request)
    {
        $q      = trim((string) $request->get('q', ''));
        $estado = $request->get('estado'); // success|warning|danger|null
        $orden  = $request->get('orden', 'gastado'); // gastado|pedidos|reciente|nombre

        $users = User::query()
            ->whereHas('roles', fn($r) => $r->where('name', 'cliente'))
            ->when($q !== '', function ($qq) use ($q) {
                $qq->where(function ($w) use ($q) {
                    $w->where('users.name', 'like', "%{$q}%")
                        ->orWhere('users.email', 'like', "%{$q}%")
                        ->orWhere('users.telefono', 'like', "%{$q}%");
                });
            })
            ->withCount(['pedidos as total_pedidos' => fn($p) => $p->where('estado', 'completado')])
            ->withSum(['pedidos as total_gastado' => fn($p) => $p->where('estado', 'completado')], 'total')
            ->withMax(['pedidos as ultima_compra' => fn($p) => $p->where('estado', 'completado')], 'created_at');

        if ($orden === 'pedidos') $users->orderByDesc('total_pedidos');
        elseif ($orden === 'reciente') $users->orderByDesc('ultima_compra');
        elseif ($orden === 'nombre') $users->orderBy('users.name');
        else $users->orderByDesc('total_gastado');

        $users = $users->paginate(12)->withQueryString();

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

        if (in_array($estado, ['success', 'warning', 'danger'], true)) {
            $users->setCollection(
                $users->getCollection()->filter(fn($u) => $u->estado_badge === $estado)->values()
            );
        }

        return view('vendedor.clientes.index', compact('users', 'q', 'estado', 'orden'));
    }

    public function show(User $user)
    {
        // Solo permitir ver clientes (por seguridad)
        abort_unless($user->hasRole('cliente'), 404);

        $kpis = $user->pedidos()
            ->where('estado', 'completado')
            ->selectRaw("COUNT(*) as total_pedidos, COALESCE(SUM(total),0) as total_gastado, MAX(created_at) as ultima_compra")
            ->first();

        $topCompras = DB::table('pedido_items')
            ->join('pedidos', 'pedido_items.pedido_id', '=', 'pedidos.id')
            ->where('pedidos.user_id', $user->id)
            ->where('pedidos.estado', 'completado')
            ->select('pedido_items.nombre_producto', DB::raw('SUM(pedido_items.cantidad) as total'))
            ->groupBy('pedido_items.nombre_producto')
            ->orderByDesc('total')
            ->limit(5)
            ->get();

        $ultimosPedidos = $user->pedidos()->latest()->limit(10)->get();

        return view('vendedor.clientes.show', compact('user', 'kpis', 'topCompras', 'ultimosPedidos'));
    }
}
