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

        // ✅ Redirección por rol (rutas reales)
        if (method_exists($user, 'hasRole')) {
            if ($user->hasRole('administrador')) return redirect()->route('admin.dashboard');
            if ($user->hasRole('vendedor'))      return redirect()->route('vendedor.dashboard');
            if ($user->hasRole('cliente'))       return redirect()->route('public.index');
        }

        return redirect()->route('public.index');
    }

    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('public.index');
    }
}
