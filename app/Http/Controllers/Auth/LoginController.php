<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    public function show()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email:rfc,dns'],
            'password' => ['required', 'string'],
        ]);

        if (!Auth::attempt($credentials, $request->boolean('remember'))) {
            return back()->withErrors(['email' => 'Credenciales inválidas.'])->withInput();
        }

        $request->session()->regenerate();

        $user = $request->user();

        // Bloqueo por estatus (si lo usas)
        if (($user->account_status ?? 'active') !== 'active') {
            Auth::logout();
            return redirect()->route('login')->withErrors([
                'email' => ($user->account_status === 'pending')
                    ? 'Tu cuenta está pendiente de aprobación.'
                    : 'Tu cuenta fue rechazada.'
            ]);
        }
        // Redirección por rol
        $redirect = route('public.index');

        if (method_exists($user, 'hasRole')) {
            if ($user->hasRole('administrador')) $redirect = route('admin.dashboard');
            elseif ($user->hasRole('vendedor'))  $redirect = route('vendedor.dashboard');
            elseif ($user->hasRole('cliente'))   $redirect = route('cliente.inicio');
        }

        return redirect()->to($redirect);
    }

    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('cliente.inicio');
    }
}
