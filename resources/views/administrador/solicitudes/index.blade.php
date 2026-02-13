@extends('administrador.layouts.app')

@section('title','Solicitudes')

@section('content')
<div class="container-fluid py-4">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
        <div>
            <h1 class="h3 text-uppercase mb-1" style="font-weight:900;">Solicitudes de acceso</h1>
            <div class="text-muted">Aprueba o rechaza cuentas de vendedor/administrador.</div>
        </div>
        <span class="badge text-bg-dark rounded-pill px-3 py-2">
            Pendientes: {{ $pendientes->count() }}
        </span>
    </div>

    @if(session('ok'))
    <div class="alert alert-success">{{ session('ok') }}</div>
    @endif

    <div class="card border-0 shadow-sm" style="border-radius:18px;">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th class="ps-4">Usuario</th>
                            <th>Rol</th>
                            <th>Correo</th>
                            <th>Teléfono</th>
                            <th>Fecha</th>
                            <th class="text-end pe-4">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($pendientes as $u)
                        <tr>
                            <td class="ps-4">
                                <div class="d-flex align-items-center gap-3">
                                    <div class="rounded-circle bg-dark text-white d-flex align-items-center justify-content-center"
                                        style="width:42px;height:42px;">
                                        {{ strtoupper(substr($u->name,0,1)) }}
                                    </div>
                                    <div>
                                        <div class="fw-semibold">{{ $u->name }}</div>
                                        <div class="text-muted small">ID: {{ $u->id }}</div>
                                    </div>
                                </div>
                            </td>
                            <td>
                                @php
                                $rol = $u->getRoleNames()->first() ?? '—';
                                @endphp
                                <span class="badge rounded-pill text-bg-secondary">{{ $rol }}</span>
                            </td>
                            <td>{{ $u->email }}</td>
                            <td>{{ $u->telefono ?? '—' }}</td>
                            <td class="text-muted">{{ $u->created_at->format('d/m/Y H:i') }}</td>
                            <td class="text-end pe-4">
                                <div class="d-flex flex-wrap gap-2 justify-content-end">
                                    <form method="POST" action="{{ route('admin.solicitudes.approve',$u) }}">
                                        @csrf
                                        <button class="btn btn-success rounded-pill px-3">
                                            Aprobar
                                        </button>
                                    </form>
                                    <form method="POST" action="{{ route('admin.solicitudes.reject',$u) }}"
                                        onsubmit="return confirm('¿Rechazar solicitud?')">
                                        @csrf
                                        <button class="btn btn-outline-danger rounded-pill px-3">
                                            Rechazar
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="text-center py-5 text-muted">
                                No hay solicitudes pendientes.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection