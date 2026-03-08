<?php

namespace App\Http\Controllers\Cliente;

use App\Http\Controllers\Controller;
use App\Models\Pedido;
use Illuminate\Http\Request;

class ClientePedidosController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();

        $estado = $request->get('estado'); // opcional: completado|pendiente|...

        $pedidos = Pedido::query()
            ->where('user_id', $user->id)
            ->when($estado, fn($q) => $q->where('estado', $estado))
            ->withCount('items')
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('cliente.pedidos.index', compact('pedidos', 'estado'));
    }

    public function show(Request $request, Pedido $pedido)
    {
        abort_unless($pedido->user_id === $request->user()->id, 403);

        $pedido->load([
            'items' => fn($q) => $q->with(['variante.producto']),
        ]);

        return view('cliente.pedidos.show', compact('pedido'));
    }

    public function reordenar(Request $request, Pedido $pedido)
    {
        abort_unless($pedido->user_id === $request->user()->id, 403);

        $pedido->load(['items' => fn($q) => $q->with(['variante.producto'])]);

        // Carrito actual en sesión (misma estructura que tu CartController usa)
        $cart = $request->session()->get('cart', []);

        foreach ($pedido->items as $it) {
            $var = $it->variante;

            // Si la variante ya no existe o no está activa, la saltamos
            if (!$var || !$var->activo || !$var->producto || !$var->producto->activo) {
                continue;
            }

            $id = (string) $var->id;

            if (!isset($cart[$id])) {
                $cart[$id] = [
                    'id'    => $var->id,
                    'name'  => $var->nombre,
                    'price' => (float) $var->precio,
                    'qty'   => 0,
                    'image' => $var->producto->imagen ? asset($var->producto->imagen) : null,
                    'tipo'  => $var->producto->tipo,
                ];
            }

            $cart[$id]['qty'] = min(99, (int)$cart[$id]['qty'] + (int)$it->cantidad);
        }

        $request->session()->put('cart', $cart);

        // Mándalo a menú o directo a checkout (yo lo mando a checkout)
        return redirect()->route('public.checkout.datos')
            ->with('ok', 'Listo: agregamos al carrito lo de tu pedido anterior.');
    }
}
