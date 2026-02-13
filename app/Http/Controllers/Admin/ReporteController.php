<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ReporteController extends Controller
{
    public function index(Request $request)
    {
        $periodo = $request->get('periodo', 'mes'); // hoy|semana|mes|anio|14d

        // === RANGO DE FECHAS ===
        $from = now()->startOfMonth();
        $to   = now()->endOfDay();

        if ($periodo === 'hoy') {
            $from = now()->startOfDay();
        } elseif ($periodo === 'semana') {
            $from = now()->startOfWeek();
        } elseif ($periodo === 'anio') {
            $from = now()->startOfYear();
        } elseif ($periodo === '14d') {
            $from = now()->subDays(13)->startOfDay();
        }

        // OJO: para métricas de negocio usa pedidos completados (ajusta si quieres incluir "entregado")
        // ✅ FIX: calificar columnas con tabla para evitar "created_at ambiguous" al hacer joins
        $base = DB::table('pedidos')
            ->where('pedidos.estado', 'completado')
            ->whereBetween('pedidos.created_at', [$from, $to]);

        // === KPIs ===
        $ingresos = (clone $base)->sum('pedidos.total');
        $pedidos  = (clone $base)->count();
        $ticketProm = $pedidos > 0 ? ($ingresos / $pedidos) : 0;

        // recompra % (clientes con 2+ pedidos completados en el rango / clientes con 1+ pedido en el rango)
        $clientesConCompra = (clone $base)
            ->select('pedidos.user_id')
            ->whereNotNull('pedidos.user_id')
            ->groupBy('pedidos.user_id')
            ->pluck('user_id')
            ->count();

        $clientesRecurrentes = (clone $base)
            ->select('pedidos.user_id', DB::raw('COUNT(*) as c'))
            ->whereNotNull('pedidos.user_id')
            ->groupBy('pedidos.user_id')
            ->havingRaw('COUNT(*) >= 2')
            ->pluck('user_id')
            ->count();

        $recompra = $clientesConCompra > 0 ? round(($clientesRecurrentes / $clientesConCompra) * 100) : 0;

        $prevFrom = $from->copy()->subDays($to->diffInDays($from) + 1)->startOfDay();
        $prevTo   = $from->copy()->subDay()->endOfDay();

        $ingresosPrev = DB::table('pedidos')
            ->where('pedidos.estado', 'completado')
            ->whereBetween('pedidos.created_at', [$prevFrom, $prevTo])
            ->sum('pedidos.total');

        $variacionIngresos = $ingresosPrev > 0
            ? round((($ingresos - $ingresosPrev) / $ingresosPrev) * 100)
            : null;

        // === 14 días: pedidos por día (line) ===
        $dias = collect(range(0, 13))
            ->map(fn($i) => now()->subDays(13 - $i)->toDateString());

        $pedidosPorDiaRaw = DB::table('pedidos')
            ->where('pedidos.estado', 'completado')
            ->whereBetween('pedidos.created_at', [now()->subDays(13)->startOfDay(), now()->endOfDay()])
            ->selectRaw('DATE(pedidos.created_at) as fecha, COUNT(*) as total')
            ->groupBy('fecha')
            ->pluck('total', 'fecha');

        $pedidosPorDiaLabels = $dias->map(fn($d) => \Carbon\Carbon::parse($d)->format('d M'))->values();
        $pedidosPorDiaData   = $dias->map(fn($d) => (int) ($pedidosPorDiaRaw[$d] ?? 0))->values();

        // === Ventas por sucursal (pie) ===
        $ventasSucursal = (clone $base)
            ->leftJoin('sucursales', 'pedidos.sucursal_id', '=', 'sucursales.id')
            ->selectRaw("COALESCE(sucursales.nombre,'Sin sucursal') as sucursal, SUM(pedidos.total) as total")
            ->groupByRaw("COALESCE(sucursales.nombre,'Sin sucursal')")
            ->orderByDesc('total')
            ->get();


        // === Métodos de pago (doughnut) ===
        $metodosPago = (clone $base)
            ->selectRaw("COALESCE(pedidos.metodo_pago,'Sin método') as metodo, COUNT(*) as total")
            ->groupBy('metodo')
            ->orderByDesc('total')
            ->get();

        // === Navegadores (doughnut) ===
        $navegadores = (clone $base)
            ->selectRaw("COALESCE(pedidos.navegador,'Desconocido') as navegador, COUNT(*) as total")
            ->groupBy('navegador')
            ->orderByDesc('total')
            ->limit(6)
            ->get();

        // === Top productos (variantes) por cantidad (bar) ===
        $topVariantes = DB::table('pedido_items')
            ->join('pedidos', 'pedido_items.pedido_id', '=', 'pedidos.id')
            ->where('pedidos.estado', 'completado')
            ->whereBetween('pedidos.created_at', [$from, $to])
            ->selectRaw("pedido_items.nombre_producto as nombre, SUM(pedido_items.cantidad) as total")
            ->groupBy('nombre')
            ->orderByDesc('total')
            ->limit(8)
            ->get();

        // === Top por tipo (si tienes productos.tipo) ===
        $topPorTipo = collect();
        try {
            $topPorTipo = DB::table('pedido_items')
                ->join('pedidos', 'pedido_items.pedido_id', '=', 'pedidos.id')
                ->join('producto_variantes', 'pedido_items.producto_variante_id', '=', 'producto_variantes.id')
                ->join('productos', 'producto_variantes.producto_id', '=', 'productos.id')
                ->where('pedidos.estado', 'completado')
                ->whereBetween('pedidos.created_at', [$from, $to])
                ->selectRaw("productos.tipo as tipo, SUM(pedido_items.cantidad) as total")
                ->groupBy('tipo')
                ->orderByDesc('total')
                ->get();
        } catch (\Throwable $e) {
            $topPorTipo = collect();
        }

        // === Empaquetar TODO para la vista (evita el problema de "->" en Blade) ===
        $charts = [
            'pedidosPorDia' => [
                'labels' => $pedidosPorDiaLabels,
                'data'   => $pedidosPorDiaData,
            ],
            'ventasSucursal' => [
                'labels' => $ventasSucursal->pluck('sucursal'),
                'data'   => $ventasSucursal->pluck('total'),
            ],
            'metodosPago' => [
                'labels' => $metodosPago->pluck('metodo'),
                'data'   => $metodosPago->pluck('total'),
            ],
            'navegadores' => [
                'labels' => $navegadores->pluck('navegador'),
                'data'   => $navegadores->pluck('total'),
            ],
            'topVariantes' => [
                'labels' => $topVariantes->pluck('nombre'),
                'data'   => $topVariantes->pluck('total'),
            ],
            'topPorTipo' => [
                'labels' => $topPorTipo->pluck('tipo'),
                'data'   => $topPorTipo->pluck('total'),
            ],
        ];

        return view('administrador.reportes', compact(
            'periodo',
            'from',
            'to',
            'ingresos',
            'pedidos',
            'ticketProm',
            'recompra',
            'variacionIngresos',
            'charts'
        ));
    }
}
