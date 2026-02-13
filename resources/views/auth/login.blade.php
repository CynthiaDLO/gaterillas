@extends('cliente.layouts.cliente')

@section('title','Iniciar sesión')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center align-items-stretch g-4">
        {{-- Imagen lateral (solo escritorio) --}}
        <div class="col-lg-6 d-none d-lg-block">
            <div class="h-100 rounded-4 overflow-hidden shadow-sm"
                style="min-height:520px;background:
            linear-gradient(rgba(0,0,0,.25),rgba(0,0,0,.25)),
            url('{{ asset('img/login-hero.jpg') }}') center/cover no-repeat;">
                <div class="h-100 d-flex align-items-end p-4 text-white">
                    <div>
                        <div class="badge rounded-pill text-bg-light text-dark px-3 py-2 mb-2">Gaterillas</div>
                        <h2 class="display-6 text-uppercase" style="font-weight:900;">Bienvenido</h2>
                        <p class="mb-0">Inicia sesión para ver tus pedidos y continuar tu compra.</p>
                    </div>
                </div>
            </div>
        </div>

        {{-- Form --}}
        <div class="col-12 col-lg-6">
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-body p-4 p-lg-5">
                    <div class="d-flex align-items-center gap-3 mb-4">
                        <img src="{{ asset('img/logo.png') }}" alt="Gaterillas" style="width:44px;height:44px;" class="rounded-circle">
                        <div>
                            <div class="text-uppercase small text-muted">Acceso</div>
                            <h1 class="h4 mb-0" style="font-weight:900;">Iniciar sesión</h1>
                        </div>
                    </div>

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

                    <form method="POST" action="{{ route('login.post') }}">
                        @csrf

                        <div class="mb-3">
                            <label class="form-label">Correo</label>
                            <input type="email" name="email" value="{{ old('email') }}"
                                class="form-control form-control-lg" required autocomplete="email"
                                placeholder="tucorreo@gmail.com">
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Contraseña</label>
                            <input type="password" name="password" class="form-control form-control-lg"
                                required autocomplete="current-password" placeholder="********">
                        </div>

                        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="remember" id="remember">
                                <label class="form-check-label" for="remember">Recordarme</label>
                            </div>

                            <a class="link-secondary" href="{{ route('password.request') }}">
                                ¿Olvidaste tu contraseña?
                            </a>

                        </div>

                        <button class="btn btn-lg w-100 rounded-pill text-white"
                            style="background:#c51f2a;border-color:#c51f2a;">
                            Iniciar sesión
                        </button>

                        <div class="text-center mt-3">
                            <span class="text-muted">¿No tienes cuenta?</span>
                            <a href="{{ route('register') }}" class="fw-semibold">Regístrate</a>
                        </div>
                    </form>
                </div>
            </div>

            <div class="alert alert-secondary rounded-4 mt-3 mb-0">
                <div class="small">
                    Si solicitaste <strong>vendedor</strong> o <strong>administrador</strong>, tu cuenta requiere aprobación.
                </div>
            </div>
        </div>
    </div>
</div>
@endsection