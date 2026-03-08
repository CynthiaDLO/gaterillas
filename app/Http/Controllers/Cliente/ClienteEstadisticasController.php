<?php

namespace App\Http\Controllers\Cliente;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ClienteEstadisticasController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();

        // métricas simples
        $totalPedidos = DB::table('pedidos')->where('user_id', $user->id)->count();
        $totalGastado  = DB::table('pedidos')->where('user_id', $user->id)->sum('total');
        $ultimosMeses  = DB::table('pedidos')
            ->selectRaw("DATE_FORMAT(created_at, '%Y-%m') as mes, SUM(total) as total")
            ->where('user_id', $user->id)
            ->groupBy('mes')
            ->orderBy('mes')
            ->limit(6)
            ->pluck('total', 'mes');

        return view('cliente.cuenta.estadisticas', compact('totalPedidos', 'totalGastado', 'ultimosMeses'));
    }
}
