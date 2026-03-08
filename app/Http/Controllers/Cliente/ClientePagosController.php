<?php

namespace App\Http\Controllers\Cliente;

use App\Http\Controllers\Controller;
use App\Models\PaymentMethod;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ClientePagosController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();

        // Asegura que exista cash_pickup
        $cash = PaymentMethod::firstOrCreate(
            ['user_id' => $user->id, 'type' => 'cash_pickup'],
            ['label' => 'Efectivo al recoger', 'active' => true, 'is_default' => true]
        );

        // Si no hay ningún default, pon cash como default
        $hasDefault = PaymentMethod::where('user_id', $user->id)->where('is_default', true)->exists();
        if (!$hasDefault) {
            PaymentMethod::where('user_id', $user->id)->update(['is_default' => false]);
            $cash->update(['is_default' => true]);
        }

        $default = PaymentMethod::where('user_id', $user->id)->where('is_default', true)->first();

        // Solo tarjetas activas para listado (tu UI muestra cash separado)
        $cards = PaymentMethod::where('user_id', $user->id)
            ->where('type', 'card')
            ->where('active', true)
            ->orderByDesc('is_default')
            ->latest()
            ->get();

        // Formato que tu vista esperaba
        $defaultPayload = [
            'type' => $default?->type === 'card' ? 'card' : 'cash',
            'id'   => $default?->type === 'card' ? $default?->id : null,
        ];

        return view('cliente.pagos.index', [
            'default' => $defaultPayload,
            'cards'   => $cards,
        ]);
    }

    public function setDefault(Request $request)
    {
        $user = $request->user();

        $data = $request->validate([
            'type' => 'required|in:cash,card',
            'id'   => 'nullable|integer',
        ]);

        DB::transaction(function () use ($user, $data) {
            // reset default
            PaymentMethod::where('user_id', $user->id)->update(['is_default' => false]);

            if ($data['type'] === 'cash') {
                PaymentMethod::where('user_id', $user->id)
                    ->where('type', 'cash_pickup')
                    ->update(['is_default' => true, 'active' => true]);
                return;
            }

            // card
            $pm = PaymentMethod::where('user_id', $user->id)
                ->where('type', 'card')
                ->where('active', true)
                ->findOrFail($data['id']);

            $pm->update(['is_default' => true]);
        });

        return back()->with('ok', 'Método predeterminado actualizado.');
    }

    public function destroy(Request $request, int $id)
    {
        $user = $request->user();

        $pm = PaymentMethod::where('user_id', $user->id)
            ->where('type', 'card')
            ->findOrFail($id);

        DB::transaction(function () use ($user, $pm) {
            $wasDefault = $pm->is_default;

            // soft-disable (mejor que borrar si luego quieres auditoría)
            $pm->update(['active' => false, 'is_default' => false]);

            if ($wasDefault) {
                // fallback: cash_pickup default
                PaymentMethod::where('user_id', $user->id)
                    ->where('type', 'cash_pickup')
                    ->update(['is_default' => true]);
            }
        });

        return back()->with('ok', 'Método eliminado.');
    }

    // Opcional (si luego agregas tarjetas)
    public function create()
    {
        return view('cliente.pagos.create');
    }

    public function store(Request $request)
    {
        // Aquí irá integración real (Stripe/MercadoPago) o captura de token
        // Por ahora podríamos simular guardado de tarjeta (sin datos sensibles)
        $user = $request->user();

        $data = $request->validate([
            'brand' => 'required|string|max:30',
            'last4' => 'required|digits:4',
            'exp_month' => 'required|integer|min:1|max:12',
            'exp_year' => 'required|integer|min:' . (int)date('y'),
            'label' => 'nullable|string|max:60',
        ]);

        PaymentMethod::create([
            'user_id' => $user->id,
            'type' => 'card',
            'brand' => strtolower($data['brand']),
            'last4' => $data['last4'],
            'exp_month' => $data['exp_month'],
            'exp_year' => $data['exp_year'],
            'label' => $data['label'] ?? null,
            'active' => true,
            'is_default' => false,
        ]);

        return redirect()->route('cliente.pagos.index')->with('ok', 'Tarjeta guardada.');
    }
}
