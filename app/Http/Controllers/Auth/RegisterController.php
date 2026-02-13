<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Notification;
use Spatie\Permission\Models\Role;

class RegisterController extends Controller
{
    public function show()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email:rfc,dns', 'max:150', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8', 'max:64', 'confirmed'],
            'rol_solicitado' => ['required', 'in:cliente,vendedor,administrador'],
            'telefono' => ['nullable', 'string', 'max:20'],
        ]);

        $status = $data['rol_solicitado'] === 'cliente' ? 'active' : 'pending';

        $user = User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => Hash::make($data['password']),
            'account_status' => $status,
            'telefono' => $data['telefono'] ?? null,
        ]);

        Role::firstOrCreate(['name' => $data['rol_solicitado']]);
        $user->assignRole($data['rol_solicitado']);

        // ✅ SIEMPRE a login
        return redirect()->route('login')
            ->with(
                'ok',
                $status === 'active'
                    ? 'Cuenta creada. Ahora inicia sesión.'
                    : 'Solicitud enviada. Un administrador debe aprobar tu cuenta.'
            );
    }
}
