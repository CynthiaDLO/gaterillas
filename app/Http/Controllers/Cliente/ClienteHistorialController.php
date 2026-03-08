<?php

namespace App\Http\Controllers\Cliente;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ClienteHistorialController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();

        // ejemplo: últimos pedidos del usuario
        $pedidos = DB::table('pedidos')
            ->where('user_id', $user->id)
            ->orderByDesc('created_at')
            ->limit(50)
            ->get();

        return view('cliente.cuenta.historial', compact('pedidos'));
    }
}
