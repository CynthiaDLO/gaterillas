<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;

class AdminDashboardController extends Controller
{
    public function index()
    {
        $periodo = request('periodo', 'hoy');

        $query = \App\Models\Pedido::where('estado', 'completado');

        // 🎯 Filtro por periodo
        switch ($periodo) {
            case 'semana':
                $query->whereBetween('created_at', [now()->startOfWeek(), now()->endOfWeek()]);
                break;

            case 'mes':
                $query->whereMonth('created_at', now()->month)
                    ->whereYear('created_at', now()->year);
                break;

            case 'anio':
                $query->whereYear('created_at', now()->year);
                break;

            default: // hoy
                $query->whereDate('created_at', today());
        }

        $ventas = $query->sum('total');
        $pedidos = $query->count();

        // 🔹 Clientes recurrentes %
        $clientesTotal = \App\Models\User::role('cliente')->count();

        $clientesRecurrentes = \App\Models\Pedido::select('user_id')
            ->groupBy('user_id')
            ->havingRaw('COUNT(*) > 1')
            ->count();

        $porcentajeRecurrentes = $clientesTotal > 0
            ? round(($clientesRecurrentes / $clientesTotal) * 100)
            : 0;

        // 🔹 Método pago más usado
        $metodoPago = \App\Models\Pedido::select('metodo_pago', \DB::raw('COUNT(*) as total'))
            ->groupBy('metodo_pago')
            ->orderByDesc('total')
            ->first();

        // 🔹 Datos gráfica ventas (últimos 7 días)
        $ventasPorDia = \App\Models\Pedido::selectRaw('DATE(created_at) as fecha, SUM(total) as total')
            ->where('estado', 'completado')
            ->whereBetween('created_at', [now()->subDays(6), now()])
            ->groupBy('fecha')
            ->pluck('total', 'fecha');
        $ventasLabels = $ventasPorDia->keys();
        $ventasData   = $ventasPorDia->values();

        // 🔹 Top productos
        $topProductos = \DB::table('pedido_items')
            ->join('producto_variantes', 'pedido_items.producto_variante_id', '=', 'producto_variantes.id')
            ->select('producto_variantes.nombre', \DB::raw('SUM(pedido_items.cantidad) as total'))
            ->whereNotNull('pedido_items.producto_variante_id')
            ->groupBy('producto_variantes.nombre')
            ->orderByDesc('total')
            ->limit(3)
            ->get();
        $topLabels = $topProductos->pluck('nombre')->values();
        $topData   = $topProductos->pluck('total')->values();



        // 🔹 Clientes con estado dinámico
        $clientes = \App\Models\User::role('cliente')->get()->map(function ($user) {

            $totalPedidos = $user->pedidos()->count();
            $ultimaCompra = $user->pedidos()->latest()->first()?->created_at;

            if ($totalPedidos >= 5) {
                $estado = 'success';
                $nivel = 'recurrente';
            } elseif ($totalPedidos >= 2) {
                $estado = 'warning';
                $nivel = 'regular';
            } else {
                $estado = 'danger';
                $nivel = 'riesgo';
            }

            return [
                'user' => $user,
                'estado' => $estado,
                'nivel' => $nivel,
                'ultimaCompra' => $ultimaCompra
            ];
        });

        return view('administrador.dashboard', compact(
            'ventas',
            'pedidos',
            'porcentajeRecurrentes',
            'metodoPago',
            'ventasPorDia',
            'ventasLabels',
            'ventasData',
            'topProductos',
            'topLabels',
            'topData',
            'clientes',
            'periodo'
        ));
    }
}
