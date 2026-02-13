<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class MiCuentaController extends Controller
{
    public function edit(Request $request)
    {
        $user = $request->user();

        return view('administrador.usuarios.mi-cuenta', compact('user'));
    }

    public function update(Request $request)
    {
        $user = $request->user();

        $request->validate([
            'name' => 'required|string|max:120',
            'email' => 'required|email|max:190|unique:users,email,' . $user->id,
            'telefono' => 'nullable|string|max:30',
            'avatar' => 'nullable|image|max:2048',
        ]);

        DB::transaction(function () use ($request, $user) {
            if ($request->hasFile('avatar')) {
                $file = $request->file('avatar');
                $name = uniqid() . '_' . $file->getClientOriginalName();

                // crea carpeta si no existe
                if (!file_exists(public_path('uploads/avatars'))) {
                    mkdir(public_path('uploads/avatars'), 0777, true);
                }

                $file->move(public_path('uploads/avatars'), $name);

                $user->avatar = 'uploads/avatars/' . $name; // se guarda así en BD
            }


            $user->name = $request->name;
            $user->email = $request->email;
            $user->telefono = $request->telefono;
            $user->save();
        });

        return back()->with('ok', 'Datos actualizados.');
    }

    public function password(Request $request)
    {
        $user = $request->user();

        $request->validate([
            'current_password' => 'required|string',
            'password' => 'required|string|min:8|confirmed',
        ]);

        if (!Hash::check($request->current_password, $user->password)) {
            return back()->withErrors(['current_password' => 'La contraseña actual no es correcta.']);
        }

        $user->password = Hash::make($request->password);
        $user->save();

        return back()->with('ok', 'Contraseña actualizada.');
    }

    public function destroy(Request $request)
    {
        $user = $request->user();

        $request->validate([
            'password' => 'required|string',
        ]);

        if (!Hash::check($request->password, $user->password)) {
            return back()->withErrors(['password' => 'La contraseña no es correcta.']);
        }

        DB::transaction(function () use ($user) {
            Auth::logout();
            $user->delete();
        });

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/')->with('ok', 'Cuenta eliminada.');
    }
}
