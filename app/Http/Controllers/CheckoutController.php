<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Pedido;
use App\Models\PedidoItem;
use App\Models\ProductoVariante;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Schema;


class CheckoutController extends Controller
{
    public function datos()
    {
        return view('cliente.checkout.datos');
    }

    public function pagar(Request $request)
    {
        // ✅ Carrito obligatorio
        $carrito = session('carrito', []);
        if (empty($carrito)) {
            return back()->withErrors(['carrito' => 'Tu carrito está vacío.'])->withInput();
        }

        // Normalizar
        $request->merge([
            'email' => strtolower(trim((string) $request->input('email'))),
            'nombre' => trim((string) $request->input('nombre')),
            'telefono' => preg_replace('/\D+/', '', (string) $request->input('telefono')),
            'cp' => $request->filled('cp') ? preg_replace('/\D+/', '', (string) $request->input('cp')) : null,
        ]);

        $data = $request->validate([
            'nombre' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:150'],
            'telefono' => ['required', 'regex:/^\d{7,15}$/'],
            'tipo_entrega' => ['required', 'in:recoleccion,envio'],

            'calle' => ['nullable', 'string', 'max:160'],
            'numero' => ['nullable', 'string', 'max:20'],
            'colonia' => ['nullable', 'string', 'max:120'],
            'ciudad' => ['nullable', 'string', 'max:120'],
            'cp' => ['nullable', 'regex:/^\d{5}$/'],

            'referencias' => ['nullable', 'string', 'max:255'],
            'sucursal_id' => ['required', 'integer', 'min:1'],

            'acepta_privacidad' => ['accepted'],
        ], [
            'telefono.regex' => 'El teléfono debe contener solo números (7 a 15 dígitos).',
            'cp.regex' => 'El C.P. debe tener 5 dígitos.',
            'acepta_privacidad.accepted' => 'Debes aceptar el aviso de privacidad para continuar.',
        ]);

        if ($data['tipo_entrega'] === 'envio') {
            $request->validate([
                'calle' => ['required', 'string', 'max:160'],
                'numero' => ['required', 'string', 'max:20'],
                'colonia' => ['required', 'string', 'max:120'],
                'ciudad' => ['required', 'string', 'max:120'],
                'cp' => ['required', 'regex:/^\d{5}$/'],
            ]);
        }

        // Simulación pago
        $pagoExitoso = true;
        if (!$pagoExitoso) {
            return back()->withErrors(['pago' => 'No se pudo procesar el pago.'])->withInput();
        }

        // ✅ Crear/obtener user cliente + login
        $user = User::where('email', $data['email'])->first();

        if ($user && $user->hasRole('administrador')) {
            return back()->withErrors([
                'email' => 'Ese correo está reservado. Usa otro correo para tu pedido.'
            ])->withInput();
        }

        if (!$user) {
            $passwordPlano = Str::random(12);

            $user = User::create([
                'name' => $data['nombre'],
                'email' => $data['email'],
                'password' => Hash::make($passwordPlano),
                'telefono' => $data['telefono'], // ✅ guarda teléfono en users (si ya agregaste la columna)
            ]);

            $user->assignRole('cliente');
        } else {
            // ✅ si existe, actualiza teléfono si viene
            if (!empty($data['telefono'])) {
                $user->telefono = $data['telefono'];
                $user->save();
            }

            if (!$user->hasRole('cliente')) {
                $user->assignRole('cliente');
            }
        }

        auth()->login($user);
        $request->session()->regenerate();

        // ✅ dirección final (string) para guardar en pedidos.direccion
        $direccion = 'Recolección en sucursal #' . $data['sucursal_id'];

        if ($data['tipo_entrega'] === 'envio') {
            $direccion = trim(implode(', ', array_filter([
                ($data['calle'] ?? null) ? ($data['calle'] . ' ' . ($data['numero'] ?? '')) : null,
                $data['colonia'] ?? null,
                $data['ciudad'] ?? null,
                ($data['cp'] ?? null) ? ('CP ' . $data['cp']) : null,
                ($data['referencias'] ?? null) ? ('Ref: ' . $data['referencias']) : null,
            ])));
        }

        // ✅ total desde carrito
        $total = collect($carrito)->sum(function ($item) {
            $precio = (float) ($item['precio'] ?? 0);
            $cantidad = (int) ($item['cantidad'] ?? 0);
            return $precio * $cantidad;
        });

        // ✅ crear pedido + items (transacción)
        DB::transaction(function () use ($user, $data, $direccion, $total, $carrito) {

            $pedido = Pedido::create([
                'user_id' => $user->id,
                'telefono' => $data['telefono'],
                'direccion' => $direccion,
                'total' => $total,
                'estado' => 'completado', // o "pendiente" si luego quieres flujo real de pago
                // 'metodo_pago' => 'paypal', // solo si agregas esa columna
            ]);

            foreach ($carrito as $item) {

                // ✅ ID de variante (aceptamos varias claves por si tu carrito usa otro nombre)
                $varianteId = $item['producto_variante_id']
                    ?? $item['variante_id']
                    ?? null;

                if (!$varianteId) {
                    // si tu carrito NO guarda variante_id, aquí se rompería.
                    // Mejor fallar claro:
                    throw new \Exception('El carrito no contiene variante_id / producto_variante_id.');
                }

                $variante = ProductoVariante::findOrFail($varianteId);

                // snapshots
                $nombre = $variante->nombre;
                $precio = (float) $variante->precio;
                $cantidad = (int) ($item['cantidad'] ?? 1);

                $payload = [
                    'pedido_id' => $pedido->id,
                    'nombre_producto' => $nombre,
                    'precio_unitario' => $precio,
                    'cantidad' => $cantidad,
                ];

                // ✅ SOLO si existe la columna producto_variante_id en pedido_items
                if (Schema::hasColumn('pedido_items', 'producto_variante_id')) {
                    $payload['producto_variante_id'] = $variante->id;
                }

                PedidoItem::create($payload);
            }
        });

        // limpiar sesiones
        session()->forget('checkout');
        session()->forget('carrito');

        return redirect()->route('cliente.pedidos.index')
            ->with('ok', 'Pago registrado. Ya puedes ver tus pedidos.');
    }
}
