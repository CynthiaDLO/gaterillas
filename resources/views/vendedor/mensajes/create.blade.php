@extends('vendedor.layouts.app')

@section('title','Enviar mensaje')

@section('content')
<div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">
    <div>
        <h1 class="h3 mb-1 text-uppercase" style="font-weight:900;">Enviar mensaje</h1>
        <div class="text-muted">Cliente: {{ $user->name }} • {{ $user->email }}</div>
    </div>
    <a href="{{ route('vendedor.clientes.show',$user) }}" class="btn btn-outline-dark rounded-pill">
        <i class="bi bi-arrow-left"></i> Volver
    </a>
</div>

<div class="row g-3">
    <div class="col-12 col-lg-7">
        <div class="card border-0 shadow-sm rounded-4">
            <div class="card-body">

                <form method="POST" action="{{ route('vendedor.mensajes.store',$user) }}">
                    @csrf

                    <label class="form-label small text-muted">Canal</label>
                    <select name="canal" class="form-select rounded-pill mb-3" required>
                        <option value="email">Email (Gmail)</option>
                        <option value="whatsapp">WhatsApp</option>
                        <option value="sms">SMS</option>
                    </select>

                    <label class="form-label small text-muted">Asunto (solo email)</label>
                    <input name="asunto" class="form-control rounded-pill mb-3" placeholder="Ej. Promo de la semana">

                    <label class="form-label small text-muted">Mensaje</label>
                    <textarea name="mensaje" rows="6" class="form-control rounded-4" required
                        placeholder="Escribe el mensaje..."></textarea>

                    <div class="d-flex justify-content-end gap-2 mt-3">
                        <button class="btn rounded-pill text-white" style="background:#c51f2a;border-color:#c51f2a;">
                            <i class="bi bi-save"></i> Registrar envío (demo)
                        </button>
                    </div>
                </form>

            </div>
        </div>
    </div>

    <div class="col-12 col-lg-5">
        <div class="card border-0 shadow-sm rounded-4">
            <div class="card-body">
                <div class="text-uppercase" style="font-weight:900;">Acciones rápidas</div>
                <div class="text-muted small mb-3">Abren la app del dispositivo (para demo).</div>

                <a class="btn btn-outline-dark w-100 rounded-pill mb-2"
                    href="mailto:{{ $user->email }}?subject={{ urlencode('Gaterillas - Promo') }}&body={{ urlencode('Hola '.$user->name.', ') }}">
                    <i class="bi bi-envelope"></i> Abrir Gmail / Correo
                </a>

                @php
                $tel = preg_replace('/\D+/', '', (string)($user->telefono ?? ''));
                @endphp

                <a class="btn btn-outline-dark w-100 rounded-pill mb-2"
                    href="{{ $tel ? 'https://wa.me/52'.$tel : '#' }}" target="_blank" @if(!$tel) aria-disabled="true" @endif>
                    <i class="bi bi-whatsapp"></i> Abrir WhatsApp
                </a>

                <a class="btn btn-outline-dark w-100 rounded-pill"
                    href="{{ $tel ? 'sms:+52'.$tel : '#' }}" @if(!$tel) aria-disabled="true" @endif>
                    <i class="bi bi-chat-dots"></i> Abrir SMS
                </a>

                <hr>
                <div class="small text-muted">
                    Email: <b>{{ $user->email }}</b><br>
                    Teléfono: <b>{{ $user->telefono ?? '—' }}</b>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection