@extends('cliente.layouts.cliente')

@section('title','Recuperar contraseña')

@section('content')
<div class="container py-5" style="max-width:720px;">
    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-body p-4 p-lg-5">
            <h1 class="h4 mb-2" style="font-weight:900;">Recuperar contraseña</h1>
            <p class="text-muted mb-4">Te enviaremos un enlace a tu correo.</p>

            @if(session('ok'))
            <div class="alert alert-success">{{ session('ok') }}</div>
            @endif

            @if($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach($errors->all() as $e) <li>{{ $e }}</li> @endforeach
                </ul>
            </div>
            @endif

            <form method="POST" action="{{ route('password.email') }}">
                @csrf
                <div class="mb-3">
                    <label class="form-label">Correo</label>
                    <input type="email" name="email" class="form-control form-control-lg" required
                        placeholder="tucorreo@gmail.com" value="{{ old('email') }}">
                </div>

                <button class="btn btn-lg w-100 rounded-pill text-white"
                    style="background:#c51f2a;border-color:#c51f2a;">
                    Enviar enlace
                </button>

                <div class="text-center mt-3">
                    <a href="{{ route('login') }}" class="link-secondary">Volver a iniciar sesión</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection