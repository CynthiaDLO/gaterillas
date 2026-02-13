@extends('cliente.layouts.cliente')

@section('title','Registro')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center g-4">
        <div class="col-12 col-lg-10">
            <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
                <div class="row g-0">
                    {{-- Lado info --}}
                    <div class="col-lg-5 d-none d-lg-block">
                        <div class="h-100 p-5 text-white"
                            style="background:linear-gradient(135deg,#c51f2a,#8f1520);min-height:540px;">
                            <div class="d-flex align-items-center gap-3 mb-4">
                                <img src="{{ asset('img/logo.png') }}" alt="Gaterillas" style="width:54px;height:54px;" class="rounded-circle bg-white p-1">
                                <div>
                                    <div class="text-uppercase small opacity-75">Gaterillas</div>
                                    <div class="h4 mb-0" style="font-weight:900;">Crear cuenta</div>
                                </div>
                            </div>

                            <div class="mb-3">
                                <div class="fw-semibold">¿Usted es?</div>
                                <div class="small opacity-75">
                                    Elige tu perfil. Cliente tiene acceso inmediato. Vendedor/Administrador requieren aprobación.
                                </div>
                            </div>

                            <div class="bg-white bg-opacity-10 rounded-4 p-3">
                                <ul class="mb-0 small">
                                    <li><strong>Cliente:</strong> compra y seguimiento de pedidos.</li>
                                    <li><strong>Vendedor:</strong> gestión y seguimiento de clientes (aprobación requerida).</li>
                                    <li><strong>Administrador:</strong> control total del sistema (aprobación requerida).</li>
                                </ul>
                            </div>
                        </div>
                    </div>

                    {{-- Form --}}
                    <div class="col-12 col-lg-7">
                        <div class="card-body p-4 p-lg-5">
                            <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-3">
                                <h1 class="h4 mb-0" style="font-weight:900;">Registro</h1>
                                <a href="{{ route('login') }}" class="btn btn-outline-dark rounded-pill">Ya tengo cuenta</a>
                            </div>

                            @if($errors->any())
                            <div class="alert alert-danger">
                                <ul class="mb-0">
                                    @foreach($errors->all() as $e) <li>{{ $e }}</li> @endforeach
                                </ul>
                            </div>
                            @endif

                            <form method="POST" action="{{ route('register.post') }}">
                                @csrf

                                <div class="row g-3">
                                    <div class="col-12">
                                        <label class="form-label">Usted es</label>
                                        <select name="rol_solicitado" class="form-select form-select-lg" required>
                                            <option value="" disabled @selected(old('rol_solicitado')===null)>Seleccione…</option>
                                            <option value="cliente" @selected(old('rol_solicitado')==='cliente' )>Cliente</option>
                                            <option value="vendedor" @selected(old('rol_solicitado')==='vendedor' )>Vendedor</option>
                                            <option value="administrador" @selected(old('rol_solicitado')==='administrador' )>Administrador</option>
                                        </select>
                                        <div class="form-text">
                                            Cliente: acceso inmediato. Vendedor/Administrador: requiere aprobación del administrador.
                                        </div>
                                    </div>

                                    <div class="col-12 col-md-6">
                                        <label class="form-label">Nombre completo</label>
                                        <input name="name" value="{{ old('name') }}" class="form-control form-control-lg"
                                            required maxlength="120" placeholder="Tu nombre">
                                    </div>

                                    <div class="col-12 col-md-6">
                                        <label class="form-label">Teléfono (WhatsApp)</label>
                                        <input name="telefono" value="{{ old('telefono') }}" class="form-control form-control-lg"
                                            maxlength="20" placeholder="4491234567">
                                    </div>

                                    <div class="col-12">
                                        <label class="form-label">Correo</label>
                                        <input type="email" name="email" value="{{ old('email') }}"
                                            class="form-control form-control-lg" required maxlength="150"
                                            placeholder="tucorreo@gmail.com">
                                        <div class="form-text">Usa un correo real: ahí llegarán avisos y recuperación de contraseña.</div>
                                    </div>

                                    <div class="col-12 col-md-6">
                                        <label class="form-label">Contraseña</label>
                                        <input type="password" name="password" class="form-control form-control-lg"
                                            required minlength="8" maxlength="64" placeholder="Mínimo 8 caracteres">
                                    </div>

                                    <div class="col-12 col-md-6">
                                        <label class="form-label">Confirmar contraseña</label>
                                        <input type="password" name="password_confirmation" class="form-control form-control-lg"
                                            required minlength="8" maxlength="64" placeholder="Repite tu contraseña">
                                    </div>

                                    <div class="col-12">
                                        <button class="btn btn-lg w-100 rounded-pill text-white"
                                            style="background:#c51f2a;border-color:#c51f2a;">
                                            Crear cuenta
                                        </button>
                                    </div>
                                </div>
                            </form>

                            <div class="alert alert-secondary rounded-4 mt-4 mb-0">
                                <div class="small">
                                    Al registrarte como <strong>vendedor</strong> o <strong>administrador</strong>,
                                    tu cuenta quedará <strong>pendiente</strong> hasta ser aprobada.
                                </div>
                            </div>

                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>
</div>
@endsection