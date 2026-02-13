<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class UserApprovalController extends Controller
{
    public function index()
    {
        $pendientes = User::where('account_status', 'pending')
            ->latest()->get();

        return view('administrador.solicitudes.index', compact('pendientes'));
    }

    public function approve(Request $request, User $user)
    {
        $user->update([
            'account_status' => 'active',
            'approved_at' => now(),
            'approved_by' => $request->user()->id,
        ]);

        return back()->with('ok', 'Usuario aprobado.');
    }

    public function reject(Request $request, User $user)
    {
        $user->update([
            'account_status' => 'rejected',
            'approved_at' => null,
            'approved_by' => $request->user()->id,
        ]);

        return back()->with('ok', 'Usuario rechazado.');
    }
}
