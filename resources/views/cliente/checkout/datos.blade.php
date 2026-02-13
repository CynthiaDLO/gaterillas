@extends('cliente.layouts.cliente')

@section('title', 'Checkout | Datos')

@section('content')
<section class="py-4 py-lg-5 bg-light">
    <div class="container" style="max-width: 1100px;">

        {{-- Encabezado --}}
        <div class="d-flex flex-column flex-lg-row align-items-lg-end justify-content-between gap-2 mb-4">
            <div>
                <h1 class="h3 text-uppercase mb-1" style="font-weight:900;">Finalizar pedido</h1>
                <p class="text-muted mb-0">
                    No necesitas cuenta para navegar. Tu cuenta se crea automáticamente al pagar.
                </p>
            </div>

            <a href="{{ route('public.carrito') }}" class="btn btn-outline-dark rounded-pill px-4">
                <i class="bi bi-arrow-left"></i> Volver al carrito
            </a>
        </div>

        {{-- Errores --}}
        @if ($errors->any())
        <div class="alert alert-danger">
            <strong>Revisa los datos:</strong>
            <ul class="mb-0">
                @foreach ($errors->all() as $e)
                <li>{{ $e }}</li>
                @endforeach
            </ul>
        </div>
        @endif

        <div class="row g-4">
            {{-- Formulario --}}
            <div class="col-12 col-lg-7">
                <div class="card border-0 shadow-sm" style="border-radius: 22px;">
                    <div class="card-body p-4 p-lg-4">
                        <h2 class="h5 text-uppercase mb-3" style="font-weight:900;">Datos del cliente</h2>

                        <form method="POST" action="{{ route('public.checkout.pagar') }}" novalidate>
                            @csrf

                            <div class="row g-3">
                                {{-- Nombre --}}
                                <div class="col-12">
                                    <label class="form-label">Nombre completo</label>
                                    <input
                                        type="text"
                                        name="nombre"
                                        value="{{ old('nombre') }}"
                                        class="form-control form-control-lg @error('nombre') is-invalid @enderror"
                                        placeholder="Ej. Juan Pérez"
                                        maxlength="120"
                                        required>
                                    @error('nombre') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                </div>

                                {{-- Email --}}
                                <div class="col-12 col-md-6">
                                    <label class="form-label">Correo</label>
                                    <input
                                        type="email"
                                        name="email"
                                        value="{{ old('email') }}"
                                        class="form-control form-control-lg @error('email') is-invalid @enderror"
                                        placeholder="correo@ejemplo.com"
                                        maxlength="150"
                                        required>
                                    @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                </div>

                                {{-- Teléfono --}}
                                <div class="col-12 col-md-6">
                                    <label class="form-label">Teléfono</label>
                                    <input
                                        type="tel"
                                        name="telefono"
                                        value="{{ old('telefono') }}"
                                        class="form-control form-control-lg @error('telefono') is-invalid @enderror"
                                        placeholder="Ej. 4491234567"
                                        maxlength="20"
                                        required>
                                    @error('telefono') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                </div>

                                {{-- Sucursal --}}
                                <div class="col-12 col-md-6">
                                    <label class="form-label">Sucursal</label>
                                    <select
                                        name="sucursal_id"
                                        class="form-select form-select-lg @error('sucursal_id') is-invalid @enderror"
                                        required>
                                        <option value="">Selecciona</option>
                                        <option value="1" @selected(old('sucursal_id')==1)>Gaterillas Centro</option>
                                        <option value="2" @selected(old('sucursal_id')==2)>Gaterillas Norte</option>
                                    </select>
                                    @error('sucursal_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                </div>

                                {{-- Tipo entrega --}}
                                <div class="col-12 col-md-6">
                                    <label class="form-label">Entrega</label>
                                    <select
                                        name="tipo_entrega"
                                        id="tipo_entrega"
                                        class="form-select form-select-lg @error('tipo_entrega') is-invalid @enderror"
                                        required>
                                        <option value="recoleccion" @selected(old('tipo_entrega','recoleccion')==='recoleccion' )>
                                            Recolección en sucursal
                                        </option>
                                        <option value="envio" @selected(old('tipo_entrega')==='envio' )>
                                            Envío a domicilio
                                        </option>
                                    </select>
                                    @error('tipo_entrega') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                </div>

                                {{-- Caja Dirección --}}
                                <div class="col-12" id="direccion_box" style="display:none;">
                                    <div class="border rounded-4 p-3 p-lg-4 bg-white">
                                        <div class="d-flex align-items-center justify-content-between mb-3">
                                            <h3 class="h6 text-uppercase mb-0" style="font-weight:900;">
                                                Dirección de entrega
                                            </h3>
                                            <span class="badge text-bg-danger rounded-pill">Solo si es envío</span>
                                        </div>

                                        <div class="row g-3">
                                            <div class="col-12 col-md-8">
                                                <label class="form-label">Calle</label>
                                                <input type="text"
                                                    name="calle"
                                                    value="{{ old('calle') }}"
                                                    class="form-control form-control-lg @error('calle') is-invalid @enderror"
                                                    maxlength="160">
                                                @error('calle') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                            </div>

                                            <div class="col-12 col-md-4">
                                                <label class="form-label">Número</label>
                                                <input type="text"
                                                    name="numero"
                                                    value="{{ old('numero') }}"
                                                    class="form-control form-control-lg @error('numero') is-invalid @enderror"
                                                    maxlength="20">
                                                @error('numero') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                            </div>

                                            <div class="col-12 col-md-6">
                                                <label class="form-label">Colonia</label>
                                                <input type="text"
                                                    name="colonia"
                                                    value="{{ old('colonia') }}"
                                                    class="form-control form-control-lg @error('colonia') is-invalid @enderror"
                                                    maxlength="120">
                                                @error('colonia') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                            </div>

                                            <div class="col-12 col-md-3">
                                                <label class="form-label">C.P.</label>
                                                <input type="text"
                                                    name="cp"
                                                    value="{{ old('cp') }}"
                                                    class="form-control form-control-lg @error('cp') is-invalid @enderror"
                                                    maxlength="10">
                                                @error('cp') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                            </div>

                                            <div class="col-12 col-md-3">
                                                <label class="form-label">Ciudad</label>
                                                <input type="text"
                                                    name="ciudad"
                                                    value="{{ old('ciudad','Aguascalientes') }}"
                                                    class="form-control form-control-lg @error('ciudad') is-invalid @enderror"
                                                    maxlength="120">
                                                @error('ciudad') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                            </div>

                                            <div class="col-12">
                                                <label class="form-label">Referencias (opcional)</label>
                                                <textarea
                                                    name="referencias"
                                                    class="form-control @error('referencias') is-invalid @enderror"
                                                    rows="2"
                                                    maxlength="255"
                                                    placeholder="Color de casa, entre calles, indicaciones...">{{ old('referencias') }}</textarea>
                                                @error('referencias') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                {{-- Aviso privacidad --}}
                                <div class="col-12">
                                    <div class="form-check">
                                        <input
                                            class="form-check-input @error('acepta_privacidad') is-invalid @enderror"
                                            type="checkbox"
                                            value="1"
                                            id="acepta_privacidad"
                                            name="acepta_privacidad"
                                            @checked(old('acepta_privacidad'))
                                            required>
                                        <label class="form-check-label" for="acepta_privacidad">
                                            Acepto el <a href="{{ route('public.aviso') }}">aviso de privacidad</a>.
                                        </label>
                                        @error('acepta_privacidad') <div class="invalid-feedback d-block">{{ $message }}</div> @enderror
                                    </div>
                                </div>

                                {{-- Botón --}}
                                <div class="col-12 d-grid mt-2">
                                    <button
                                        class="btn btn-danger btn-lg rounded-pill py-3"
                                        type="submit"
                                        style="background:#c51f2a; border-color:#c51f2a;">
                                        Continuar y pagar
                                    </button>
                                </div>

                                <div class="col-12">
                                    <div class="alert alert-secondary mb-0" role="alert" style="border-radius: 16px;">
                                        <div class="d-flex gap-2">
                                            <i class="bi bi-shield-lock fs-5"></i>
                                            <div>
                                                <strong>Compra segura.</strong>
                                                <div class="small text-muted">
                                                    Tus datos se usan solo para procesar el pedido.
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                            </div>
                        </form>
                    </div>
                </div>
            </div>

            {{-- Resumen --}}
            <div class="col-12 col-lg-5">
                <div class="card border-0 shadow-sm" style="border-radius: 22px;">
                    <div class="card-body p-4">
                        <h2 class="h5 text-uppercase mb-3" style="font-weight:900;">Resumen</h2>

                        {{-- DEMO (luego lo conectamos a carrito en sesión) --}}
                        <div class="d-flex justify-content-between">
                            <span>Subtotal</span>
                            <strong>$0.00</strong>
                        </div>
                        <div class="d-flex justify-content-between mt-2">
                            <span>Envío</span>
                            <strong>$0.00</strong>
                        </div>
                        <hr>
                        <div class="d-flex justify-content-between">
                            <span>Total</span>
                            <strong class="fs-5">$0.00</strong>
                        </div>

                        <div class="mt-3 small text-muted">
                            El resumen se actualizará cuando conectemos el carrito real.
                        </div>

                        <div class="mt-4">
                            <div class="d-flex align-items-center gap-2">
                                <i class="bi bi-clock-history"></i>
                                <span class="small text-muted">Tiempo estimado: 20–35 min</span>
                            </div>
                            <div class="d-flex align-items-center gap-2 mt-2">
                                <i class="bi bi-geo-alt"></i>
                                <span class="small text-muted">Cobertura sujeta a zona</span>
                            </div>
                        </div>

                        <a href="{{ route('public.menu') }}" class="btn btn-outline-dark w-100 rounded-pill mt-4">
                            Seguir comprando
                        </a>
                    </div>
                </div>

                {{-- Banner confianza --}}
                <div class="card border-0 mt-4 shadow-sm" style="border-radius: 22px;">
                    <div class="card-body p-4">
                        <h3 class="h6 text-uppercase mb-2" style="font-weight:900;">Recomendación</h3>
                        <p class="text-muted mb-0 small">
                            Verifica tu teléfono y dirección para evitar retrasos en la entrega.
                        </p>
                    </div>
                </div>

            </div>
        </div>

    </div>
</section>

{{-- JS mínimo embebido (sin archivos) --}}
<script>
    (function() {
        const tipo = document.getElementById('tipo_entrega');
        const box = document.getElementById('direccion_box');

        function toggle() {
            const isEnvio = (tipo && tipo.value === 'envio');
            if (box) box.style.display = isEnvio ? '' : 'none';
        }
        if (tipo) {
            toggle();
            tipo.addEventListener('change', toggle);
        }
    })();
</script>
@endsection