@extends('cliente.layouts.cliente')

@section('title','Restablecer contraseña')

@section('content')
<div class="container py-5" style="max-width:720px;">
    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-body p-4 p-lg-5">
            <h1 class="h4 mb-2" style="font-weight:900;">Restablecer contraseña</h1>
            <p class="text-muted mb-4">Escribe tu nueva contraseña.</p>

            @if($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach($errors->all() as $e) <li>{{ $e }}</li> @endforeach
                </ul>
            </div>
            @endif

            <form method="POST" action="{{ route('password.update') }}">
                @csrf

                <input type="hidden" name="token" value="{{ $token }}">
                <input type="hidden" name="email" value="{{ $email }}">

                <div class="mb-3">
                    <label class="form-label">Nueva contraseña</label>
                    <input type="password" name="password" class="form-control form-control-lg" required minlength="8">
                </div>

                <div class="mb-3">
                    <label class="form-label">Confirmar contraseña</label>
                    <input type="password" name="password_confirmation" class="form-control form-control-lg" required minlength="8">
                </div>

                <button class="btn btn-lg w-100 rounded-pill text-white"
                    style="background:#c51f2a;border-color:#c51f2a;">
                    Guardar contraseña
                </button>
            </form>
        </div>
    </div>
</div>
@endsection