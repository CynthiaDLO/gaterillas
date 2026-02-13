<?php

namespace App\Http\Controllers\Vendedor;

use App\Http\Controllers\Controller;
use App\Models\PromoLog;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class VendedorClientesController extends Controller
{
    public function index(Request $request)
    {
        $q = trim($request->get('q', ''));
        $riesgo = $request->get('riesgo', ''); // alto|medio|bajo|''

        // Clientes = usuarios con rol "cliente"
        $clientes = User::query()
            ->whereHas('roles', fn($r) => $r->where('name', 'cliente'))
            ->when($q, function ($query) use ($q) {
                $query->where(function ($w) use ($q) {
                    $w->where('name', 'like', "%{$q}%")
                        ->orWhere('email', 'like', "%{$q}%")
                        ->orWhere('telefono', 'like', "%{$q}%");
                });
            })
            ->withCount(['pedidos as pedidos_completados_count' => function ($q) {
                $q->where('estado', 'completado');
            }])
            ->addSelect([
                'total_gastado' => DB::table('pedidos')
                    ->selectRaw('COALESCE(SUM(total),0)')
                    ->whereColumn('pedidos.user_id', 'users.id')
                    ->where('estado', 'completado'),
                'ultima_compra' => DB::table('pedidos')
                    ->selectRaw('MAX(created_at)')
                    ->whereColumn('pedidos.user_id', 'users.id')
                    ->where('estado', 'completado'),
            ])
            ->orderByDesc('total_gastado')
            ->paginate(12)
            ->withQueryString();

        // Calcula riesgo ya en PHP (simple y claro)
        $clientes->getCollection()->transform(function ($u) use ($riesgo) {
            $dias = $u->ultima_compra ? now()->diffInDays(\Carbon\Carbon::parse($u->ultima_compra)) : 9999;

            // reglas de riesgo (ajustables)
            if ($dias >= 30) $nivel = 'alto';
            elseif ($dias >= 14) $nivel = 'medio';
            else $nivel = 'bajo';

            $u->riesgo = $nivel;
            $u->dias_sin_compra = $dias;

            return $u;
        });

        // Filtrado por riesgo (si aplica)
        if (in_array($riesgo, ['alto', 'medio', 'bajo'])) {
            $clientes->setCollection(
                $clientes->getCollection()->filter(fn($u) => $u->riesgo === $riesgo)->values()
            );
        }
        return view('vendedor.dashboard');
        //return view('vendedor.clientes.index', compact('clientes', 'q', 'riesgo'));
    }

    public function show(Request $request, $id)
    {
        $cliente = User::whereHas('roles', fn($r) => $r->where('name', 'cliente'))
            ->findOrFail($id);

        // KPIs del cliente
        $kpis = DB::table('pedidos')
            ->where('user_id', $cliente->id)
            ->where('estado', 'completado')
            ->selectRaw('COUNT(*) as pedidos, COALESCE(SUM(total),0) as gastado, MAX(created_at) as ultima_compra, COALESCE(AVG(total),0) as ticket')
            ->first();

        $dias = $kpis->ultima_compra ? now()->diffInDays(\Carbon\Carbon::parse($kpis->ultima_compra)) : 9999;
        $riesgo = $dias >= 30 ? 'alto' : ($dias >= 14 ? 'medio' : 'bajo');

        // Historial de pedidos (últimos 12)
        $historial = DB::table('pedidos')
            ->where('user_id', $cliente->id)
            ->where('estado', 'completado')
            ->orderByDesc('created_at')
            ->limit(12)
            ->get();

        // Top productos comprados (por cantidad)
        $topProductos = DB::table('pedido_items')
            ->join('pedidos', 'pedido_items.pedido_id', '=', 'pedidos.id')
            ->where('pedidos.user_id', $cliente->id)
            ->where('pedidos.estado', 'completado')
            ->selectRaw('pedido_items.nombre_producto as nombre, SUM(pedido_items.cantidad) as cantidad')
            ->groupBy('pedido_items.nombre_producto')
            ->orderByDesc('cantidad')
            ->limit(5)
            ->get();

        // Mensajes sugeridos (reglas)
        $productoFav = $topProductos->first()->nombre ?? null;

        $sugerencias = [];
        if ($riesgo === 'alto') {
            $sugerencias[] = "Hola {$cliente->name} 👋 ¡Te extrañamos! Tenemos una promo especial para que vuelvas hoy. ¿Te la comparto?";
        } elseif ($riesgo === 'medio') {
            $sugerencias[] = "Hola {$cliente->name} 👋 Tenemos una promo limitada esta semana. ¿Te interesa aprovecharla?";
        } else {
            $sugerencias[] = "Hola {$cliente->name} 🙌 Gracias por tu preferencia. Te comparto una promo exclusiva por ser cliente frecuente.";
        }

        if ($productoFav) {
            $sugerencias[] = "Vimos que te gusta **{$productoFav}** 😋 Hoy tenemos promo relacionada. ¿Te la mando?";
        }

        $sugerencias[] = "Promo rápida: 10% OFF en tu próxima compra usando el cupón: GATERI10 (válido 48h).";

        // logs recientes con este cliente
        $logs = PromoLog::where('cliente_id', $cliente->id)
            ->orderByDesc('created_at')
            ->limit(10)
            ->get();

        return view('vendedor.clientes.show', compact(
            'cliente',
            'kpis',
            'dias',
            'riesgo',
            'historial',
            'topProductos',
            'sugerencias',
            'logs'
        ));
    }

    public function logPromo(Request $request)
    {
        $request->validate([
            'cliente_id' => ['required', 'integer', 'exists:users,id'],
            'canal' => ['required', 'in:whatsapp,email'],
            'asunto' => ['nullable', 'string', 'max:190'],
            'mensaje' => ['required', 'string', 'max:4000'],
        ]);

        PromoLog::create([
            'vendedor_id' => $request->user()->id,
            'cliente_id' => (int)$request->cliente_id,
            'canal' => $request->canal,
            'asunto' => $request->asunto,
            'mensaje' => $request->mensaje,
            'opened_at' => now(),
        ]);

        return response()->json(['ok' => true]);
    }
}
