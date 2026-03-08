<?php

namespace App\Http\Controllers\Vendedor;

use App\Http\Controllers\Controller;
use App\Models\MessageLog;
use App\Models\User;
use Illuminate\Http\Request;

class VendedorMensajesController extends Controller
{
    public function index(Request $request)
    {
        $q = trim((string) $request->get('q', ''));

        $logs = MessageLog::query()
            ->where('vendedor_id', $request->user()->id)
            ->with(['cliente'])
            ->when($q !== '', function ($qq) use ($q) {
                $qq->whereHas('cliente', function ($c) use ($q) {
                    $c->where('name', 'like', "%{$q}%")
                        ->orWhere('email', 'like', "%{$q}%")
                        ->orWhere('telefono', 'like', "%{$q}%");
                });
            })
            ->latest()
            ->paginate(12)
            ->withQueryString();

        return view('vendedor.mensajes.index', compact('logs', 'q'));
    }

    public function create(User $user)
    {
        abort_unless($user->hasRole('cliente'), 404);

        return view('vendedor.mensajes.create', compact('user'));
    }

    public function store(Request $request, User $user)
    {
        abort_unless($user->hasRole('cliente'), 404);

        $data = $request->validate([
            'canal'   => ['required', 'in:email,sms,whatsapp'],
            'asunto'  => ['nullable', 'string', 'max:190'],
            'mensaje' => ['required', 'string', 'max:4000'],
        ]);

        $destino = null;
        if ($data['canal'] === 'email') $destino = $user->email;
        if (in_array($data['canal'], ['sms', 'whatsapp'], true)) $destino = $user->telefono;

        // ✅ DEMO: no enviamos real. Guardamos como simulated.
        MessageLog::create([
            'vendedor_id' => $request->user()->id,
            'cliente_id'  => $user->id,
            'canal'       => $data['canal'],
            'destino'     => $destino,
            'asunto'      => $data['asunto'] ?? null,
            'mensaje'     => $data['mensaje'],
            'status'      => 'simulated',
            'error'       => null,
        ]);

        // Link “accionable” para que tu maestra vea que sí se puede abrir el canal
        if ($data['canal'] === 'email') {
            return redirect()
                ->route('vendedor.mensajes.index')
                ->with('ok', 'Mensaje registrado (demo). Se abrirá tu cliente de correo al dar clic en "Enviar".');
        }

        return redirect()
            ->route('vendedor.mensajes.index')
            ->with('ok', 'Mensaje registrado (demo). Puedes abrir WhatsApp/SMS desde el detalle.');
    }
}
