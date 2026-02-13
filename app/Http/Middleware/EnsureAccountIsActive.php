<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureAccountIsActive
{
    public function handle(Request $request, Closure $next)
    {
        $user = $request->user();

        if ($user && $user->account_status !== 'active') {
            auth()->logout();
            return redirect()->route('login')->withErrors([
                'email' => $user->account_status === 'pending'
                    ? 'Tu cuenta está pendiente de aprobación por el administrador.'
                    : 'Tu cuenta fue rechazada. Contacta al administrador.'
            ]);
        }

        return $next($request);
    }
}
