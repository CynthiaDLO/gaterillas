<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ProductoVariante;

class CartController extends Controller
{
    private function cartKey(): string
    {
        return 'cart';
    }

    private function getCart(Request $request): array
    {
        return $request->session()->get($this->cartKey(), []);
    }

    private function saveCart(Request $request, array $cart): void
    {
        $request->session()->put($this->cartKey(), $cart);
    }

    private function cartSummary(array $cart): array
    {
        $count = 0;
        $total = 0;

        foreach ($cart as $item) {
            $count += (int)$item['qty'];
            $total += ((float)$item['price']) * (int)$item['qty'];
        }

        return [
            'count' => $count,
            'total' => round($total, 2),
        ];
    }

    public function get(Request $request)
    {
        $cart = $this->getCart($request);

        return response()->json([
            'items' => array_values($cart),
            'summary' => $this->cartSummary($cart),
        ]);
    }

    public function add(Request $request)
    {
        $data = $request->validate([
            'variante_id' => ['required', 'integer', 'exists:producto_variantes,id'],
            'qty' => ['nullable', 'integer', 'min:1', 'max:99'],
        ]);

        $qty = $data['qty'] ?? 1;

        $variante = ProductoVariante::with('producto')->findOrFail($data['variante_id']);

        if (!$variante->activo || !$variante->producto || !$variante->producto->activo) {
            return response()->json(['message' => 'Producto no disponible.'], 422);
        }

        $cart = $this->getCart($request);
        $id = (string)$variante->id;

        if (!isset($cart[$id])) {
            $cart[$id] = [
                'id' => $variante->id,
                'name' => $variante->nombre,
                'price' => (float)$variante->precio,
                'qty' => 0,
                'image' => $variante->producto->imagen ? asset($variante->producto->imagen) : null,
                'tipo' => $variante->producto->tipo,
            ];
        }

        $cart[$id]['qty'] = min(99, (int)$cart[$id]['qty'] + $qty);

        $this->saveCart($request, $cart);

        return response()->json([
            'items' => array_values($cart),
            'summary' => $this->cartSummary($cart),
        ]);
    }

    public function updateQty(Request $request, int $variante_id)
    {
        $data = $request->validate([
            'qty' => ['required', 'integer', 'min:0', 'max:99'],
        ]);

        $cart = $this->getCart($request);
        $id = (string)$variante_id;

        if (!isset($cart[$id])) {
            return response()->json(['message' => 'No existe en el carrito.'], 404);
        }

        if ((int)$data['qty'] === 0) {
            unset($cart[$id]);
        } else {
            $cart[$id]['qty'] = (int)$data['qty'];
        }

        $this->saveCart($request, $cart);

        return response()->json([
            'items' => array_values($cart),
            'summary' => $this->cartSummary($cart),
        ]);
    }

    public function remove(Request $request, int $variante_id)
    {
        $cart = $this->getCart($request);
        unset($cart[(string)$variante_id]);
        $this->saveCart($request, $cart);

        return response()->json([
            'items' => array_values($cart),
            'summary' => $this->cartSummary($cart),
        ]);
    }

    public function clear(Request $request)
    {
        $this->saveCart($request, []);

        return response()->json([
            'items' => [],
            'summary' => ['count' => 0, 'total' => 0],
        ]);
    }
}
