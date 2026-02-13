<?php

namespace App\Http\Controllers;

use App\Models\Producto;
use Illuminate\Http\Request;

class MenuController extends Controller
{
    public function index()
    {
        $productos = Producto::where('activo', true)
            ->with(['variantesActivas' => fn($q) => $q->orderBy('precio')])
            ->orderBy('tipo')
            ->get()
            ->groupBy('tipo');

        return view('cliente.menu', compact('productos'));
    }
}
