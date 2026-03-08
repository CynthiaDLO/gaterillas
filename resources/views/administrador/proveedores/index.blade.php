@extends('administrador.layouts.app')

@section('title','Proveedores e Inventario')

@section('content')
@php
$isLow = fn($mp) => (int)($mp->cantidad_actual ?? 0) <= (int)($mp->minimo ?? 0);

    $badgeCat = fn($c) => match($c){
    'tapioca' => 'primary',
    'banderilla' => 'warning',
    'ambos' => 'dark',
    default => 'secondary'
    };

    $badgeEstado = fn($mp) => $isLow($mp) ? 'danger' : 'success';

    $fmtMoney = fn($n) => '$'.number_format((float)($n ?? 0), 2);

    $provName = fn($p) => $p?->nombre ?? '—';
    @endphp

    <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">
        <div>
            <h1 class="h3 mb-1 text-uppercase" style="font-weight:900;">Proveedores e Inventario</h1>
            <div class="text-muted">Administra proveedores + stock de materias primas (tapioca y banderilla).</div>
        </div>

        <div class="d-flex flex-wrap gap-2">
            <a href="{{ route('admin.dashboard') }}" class="btn btn-outline-dark rounded-pill">
                <i class="bi bi-arrow-left"></i> Panel
            </a>
        </div>
    </div>

    <div class="row g-3 mb-3">
        <div class="col-12 col-md-4 col-xl-3">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                <div class="card-body">
                    <div class="text-muted small">Materias primas</div>
                    <div class="h3 mb-0" style="font-weight:900;">{{ $totalMP ?? 0 }}</div>
                    <div class="small text-muted mt-2"><i class="bi bi-box-seam"></i> Insumos registrados</div>
                </div>
            </div>
        </div>

        <div class="col-12 col-md-4 col-xl-3">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                <div class="card-body">
                    <div class="text-muted small">Stock bajo</div>
                    <div class="h3 mb-0" style="font-weight:900;">{{ $bajos ?? 0 }}</div>
                    <div class="small text-muted mt-2"><i class="bi bi-exclamation-triangle"></i> ≤ mínimo</div>
                </div>
            </div>
        </div>

        <div class="col-12 col-md-4 col-xl-3">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                <div class="card-body">
                    <div class="text-muted small">Solicitudes pendientes</div>
                    <div class="h3 mb-0" style="font-weight:900;">{{ $pendientes ?? 0 }}</div>
                    <div class="small text-muted mt-2"><i class="bi bi-clock-history"></i> Reabastecimientos</div>
                </div>
            </div>
        </div>

        <div class="col-12 col-xl-3">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                <div class="card-body">
                    <div class="text-muted small">Acciones rápidas</div>

                    <form method="POST" action="{{ route('admin.materias.autoAsignar') }}" class="mt-2">
                        @csrf
                        <button class="btn btn-outline-dark rounded-pill w-100 mb-2">
                            <i class="bi bi-magic"></i> Auto-asignar proveedor
                        </button>
                    </form>

                    <button class="btn rounded-pill w-100 text-white"
                        style="background:#c51f2a;border-color:#c51f2a;"
                        data-bs-toggle="modal" data-bs-target="#modalProveedorCrear">
                        <i class="bi bi-plus-circle"></i> Nuevo proveedor
                    </button>
                </div>
            </div>
        </div>
    </div>

    <ul class="nav nav-tabs mb-3" role="tablist">
        <li class="nav-item" role="presentation">
            <button class="nav-link active" id="tab-prov-tab" data-bs-toggle="tab" data-bs-target="#tab-prov" type="button" role="tab">
                <i class="bi bi-truck"></i> Proveedores
            </button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link" id="tab-mp-tab" data-bs-toggle="tab" data-bs-target="#tab-mp" type="button" role="tab">
                <i class="bi bi-boxes"></i> Materia prima / Stock
            </button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link" id="tab-metricas-tab" data-bs-toggle="tab" data-bs-target="#tab-metricas" type="button" role="tab">
                <i class="bi bi-graph-up"></i> Reportes y métricas
            </button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link" id="tab-historial-tab" data-bs-toggle="tab" data-bs-target="#tab-historial" type="button" role="tab">
                <i class="bi bi-journal-text"></i> Historial
            </button>
        </li>
    </ul>

    <div class="tab-content">

        <div class="tab-pane fade show active" id="tab-prov" role="tabpanel" aria-labelledby="tab-prov-tab">
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-body">

                    <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">
                        <div>
                            <div class="text-uppercase" style="font-weight:900;">Proveedores</div>
                        </div>

                        <form method="GET" action="{{ route('admin.proveedores.index') }}" class="d-flex gap-2">
                            <input type="text" name="qprov" value="{{ $qProv ?? '' }}" class="form-control rounded-pill"
                                placeholder="Buscar proveedor...">
                            <button class="btn btn-outline-dark rounded-pill">
                                <i class="bi bi-search"></i>
                            </button>
                            <a href="{{ route('admin.proveedores.index') }}" class="btn btn-outline-dark rounded-pill">
                                <i class="bi bi-x-circle"></i>
                            </a>
                        </form>
                    </div>

                    <div class="table-responsive">
                        <table class="table align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>Proveedor</th>
                                    <th>Contacto</th>
                                    <th>Ubicación</th>
                                    <th>Pago / Entrega</th>
                                    <th>Calif.</th>
                                    <th>Estatus</th>
                                    <th class="text-end">Acciones</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($proveedores as $p)
                                <tr>
                                    <td>
                                        <div class="fw-semibold">{{ $p->nombre }}</div>
                                        <div class="text-muted small">
                                            {{ $p->razon_social ?? '—' }}
                                            @if($p->rfc) • RFC: {{ $p->rfc }} @endif
                                        </div>
                                    </td>
                                    <td class="small">
                                        <div><span class="text-muted">Contacto:</span> {{ $p->contacto ?? '—' }}</div>
                                        <div><span class="text-muted">Email:</span> {{ $p->email ?? '—' }}</div>
                                        <div><span class="text-muted">Tel:</span> {{ $p->telefono ?? '—' }}</div>
                                        <div><span class="text-muted">WhatsApp:</span> {{ $p->whatsapp ?? '—' }}</div>
                                    </td>
                                    <td class="small">
                                        <div>{{ $p->ciudad ?? '—' }}{{ $p->estado ? ', '.$p->estado : '' }}</div>
                                        <div class="text-muted">{{ $p->direccion ?? '' }}</div>
                                        @if($p->codigo_postal)
                                        <div class="text-muted">CP: {{ $p->codigo_postal }}</div>
                                        @endif
                                    </td>
                                    <td class="small">
                                        <div><span class="text-muted">Pago:</span> {{ $p->condiciones_pago ?? '—' }}</div>
                                        <div><span class="text-muted">Entrega:</span> {{ (int)$p->tiempo_entrega_dias }} día(s)</div>
                                    </td>
                                    <td>
                                        <span class="badge rounded-pill text-bg-dark">
                                            {{ number_format((float)$p->calificacion, 2) }}/5
                                        </span>
                                    </td>
                                    <td>
                                        @if($p->activo)
                                        <span class="badge rounded-pill text-bg-success">Activo</span>
                                        @else
                                        <span class="badge rounded-pill text-bg-secondary">Inactivo</span>
                                        @endif
                                    </td>
                                    <td class="text-end">
                                        <div class="d-flex gap-2 justify-content-end flex-wrap">
                                            <button class="btn btn-outline-dark btn-sm rounded-pill"
                                                data-bs-toggle="modal" data-bs-target="#modalProveedorEditar-{{ $p->id }}">
                                                <i class="bi bi-pencil-square"></i> Editar
                                            </button>

                                            <form method="POST" action="{{ route('admin.proveedores.destroy', $p) }}"
                                                onsubmit="return confirm('¿Eliminar proveedor?');">
                                                @csrf
                                                @method('DELETE')
                                                <button class="btn btn-danger btn-sm rounded-pill"
                                                    style="background:#c51f2a;border-color:#c51f2a;">
                                                    <i class="bi bi-trash"></i> Eliminar
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>

                                <div class="modal fade" id="modalProveedorEditar-{{ $p->id }}" tabindex="-1" aria-hidden="true">
                                    <div class="modal-dialog modal-lg modal-dialog-scrollable">
                                        <div class="modal-content rounded-4">
                                            <div class="modal-header">
                                                <h5 class="modal-title" style="font-weight:900;">Editar proveedor</h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                            </div>

                                            <form method="POST" action="{{ route('admin.proveedores.update', $p) }}">
                                                @csrf
                                                @method('PUT')
                                                <div class="modal-body">

                                                    <div class="row g-3">
                                                        <div class="col-12 col-md-6">
                                                            <label class="form-label small text-muted">Nombre</label>
                                                            <input name="nombre" class="form-control rounded-pill" value="{{ $p->nombre }}" required>
                                                        </div>
                                                        <div class="col-12 col-md-6">
                                                            <label class="form-label small text-muted">Razón social</label>
                                                            <input name="razon_social" class="form-control rounded-pill" value="{{ $p->razon_social }}">
                                                        </div>

                                                        <div class="col-12 col-md-4">
                                                            <label class="form-label small text-muted">RFC</label>
                                                            <input name="rfc" class="form-control rounded-pill" value="{{ $p->rfc }}">
                                                        </div>
                                                        <div class="col-12 col-md-4">
                                                            <label class="form-label small text-muted">Calificación (0-5)</label>
                                                            <input name="calificacion" type="number" step="0.01" min="0" max="5"
                                                                class="form-control rounded-pill" value="{{ $p->calificacion }}">
                                                        </div>
                                                        <div class="col-12 col-md-4 d-flex align-items-end">
                                                            <div class="form-check">
                                                                <input class="form-check-input" type="checkbox" name="activo" value="1" id="act-{{ $p->id }}" @checked($p->activo)>
                                                                <label class="form-check-label" for="act-{{ $p->id }}">Activo</label>
                                                            </div>
                                                        </div>

                                                        <div class="col-12 col-md-4">
                                                            <label class="form-label small text-muted">Contacto</label>
                                                            <input name="contacto" class="form-control rounded-pill" value="{{ $p->contacto }}">
                                                        </div>
                                                        <div class="col-12 col-md-4">
                                                            <label class="form-label small text-muted">Email</label>
                                                            <input name="email" class="form-control rounded-pill" value="{{ $p->email }}">
                                                        </div>
                                                        <div class="col-12 col-md-4">
                                                            <label class="form-label small text-muted">Teléfono</label>
                                                            <input name="telefono" class="form-control rounded-pill" value="{{ $p->telefono }}">
                                                        </div>

                                                        <div class="col-12 col-md-4">
                                                            <label class="form-label small text-muted">WhatsApp</label>
                                                            <input name="whatsapp" class="form-control rounded-pill" value="{{ $p->whatsapp }}">
                                                        </div>
                                                        <div class="col-12 col-md-8">
                                                            <label class="form-label small text-muted">Dirección</label>
                                                            <input name="direccion" class="form-control rounded-pill" value="{{ $p->direccion }}">
                                                        </div>

                                                        <div class="col-12 col-md-4">
                                                            <label class="form-label small text-muted">Ciudad</label>
                                                            <input name="ciudad" class="form-control rounded-pill" value="{{ $p->ciudad }}">
                                                        </div>
                                                        <div class="col-12 col-md-4">
                                                            <label class="form-label small text-muted">Estado</label>
                                                            <input name="estado" class="form-control rounded-pill" value="{{ $p->estado }}">
                                                        </div>
                                                        <div class="col-12 col-md-4">
                                                            <label class="form-label small text-muted">Código postal</label>
                                                            <input name="codigo_postal" class="form-control rounded-pill" value="{{ $p->codigo_postal }}">
                                                        </div>

                                                        <div class="col-12 col-md-6">
                                                            <label class="form-label small text-muted">Condiciones de pago</label>
                                                            <input name="condiciones_pago" class="form-control rounded-pill" value="{{ $p->condiciones_pago }}" placeholder="Contado, 15 días, 30 días...">
                                                        </div>
                                                        <div class="col-12 col-md-6">
                                                            <label class="form-label small text-muted">Tiempo entrega (días)</label>
                                                            <input name="tiempo_entrega_dias" type="number" min="0" max="30"
                                                                class="form-control rounded-pill" value="{{ $p->tiempo_entrega_dias }}">
                                                        </div>

                                                        <div class="col-12">
                                                            <label class="form-label small text-muted">Notas</label>
                                                            <textarea name="notas" rows="3" class="form-control rounded-4">{{ $p->notas }}</textarea>
                                                        </div>
                                                    </div>

                                                </div>
                                                <div class="modal-footer">
                                                    <button class="btn btn-outline-dark rounded-pill" type="button" data-bs-dismiss="modal">Cancelar</button>
                                                    <button class="btn rounded-pill text-white" style="background:#c51f2a;border-color:#c51f2a;">
                                                        <i class="bi bi-save"></i> Guardar
                                                    </button>
                                                </div>
                                            </form>

                                        </div>
                                    </div>
                                </div>
                                @empty
                                <tr>
                                    <td colspan="7" class="text-center text-muted py-5">No hay proveedores registrados.</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <hr class="my-4">

                    <div class="alert alert-light border rounded-4 mb-0">
                        <div class="fw-semibold mb-1"><i class="bi bi-lightbulb"></i> Consejo</div>
                        <div class="small text-muted mb-0">
                            Mantén “Tiempo de entrega” y “Calificación” actualizados para que la auto-asignación sea más confiable.
                        </div>
                    </div>

                </div>
            </div>
        </div>

        <div class="tab-pane fade" id="tab-mp" role="tabpanel" aria-labelledby="tab-mp-tab">
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-body">

                    <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">
                        <div>
                            <div class="text-uppercase" style="font-weight:900;">Inventario de materia prima</div>
                            <div class="text-muted small">
                                Botón “Pedir” aparece cuando el stock llega al mínimo o menos.
                                <span class="badge rounded-pill text-bg-light">Soporta inmediato y espera 1 minuto</span>
                            </div>
                        </div>

                        <form method="GET" action="{{ route('admin.proveedores.index') }}" class="d-flex flex-wrap gap-2">
                            <input type="text" name="qmp" value="{{ $qMp ?? '' }}" class="form-control rounded-pill"
                                placeholder="Buscar insumo (sku/nombre)...">
                            <select name="categoria" class="form-select rounded-pill">
                                <option value="">Todas</option>
                                <option value="tapioca" @selected(($cat ?? '' )==='tapioca' )>Tapioca</option>
                                <option value="banderilla" @selected(($cat ?? '' )==='banderilla' )>Banderilla</option>
                                <option value="ambos" @selected(($cat ?? '' )==='ambos' )>Ambos</option>
                            </select>

                            <button class="btn btn-outline-dark rounded-pill">
                                <i class="bi bi-search"></i>
                            </button>
                            <a href="{{ route('admin.proveedores.index') }}" class="btn btn-outline-dark rounded-pill">
                                <i class="bi bi-x-circle"></i>
                            </a>
                        </form>
                    </div>

                    <div class="table-responsive">
                        <table class="table align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>Insumo</th>
                                    <th>Categoría</th>
                                    <th>Proveedor</th>
                                    <th class="text-center">Stock</th>
                                    <th class="text-center">Mínimo</th>
                                    <th class="text-center">Máximo</th>
                                    <th class="text-center">Tipo reabastecimiento</th>
                                    <th class="text-end">Acciones</th>
                                </tr>
                            </thead>

                            <tbody>
                                @forelse($materias as $mp)
                                <tr>
                                    <td>
                                        <div class="fw-semibold">{{ $mp->nombre }}</div>
                                        <div class="text-muted small">
                                            SKU: <span class="fw-semibold">{{ $mp->sku }}</span>
                                            • Unidad: {{ $mp->unidad }}
                                            @if(!is_null($mp->costo_unitario))
                                            • Costo: <span class="fw-semibold">{{ $fmtMoney($mp->costo_unitario) }}</span>
                                            @endif
                                            @if($mp->ubicacion)
                                            • Ubicación: {{ $mp->ubicacion }}
                                            @endif
                                            @if($mp->caducidad)
                                            • Cad: {{ $mp->caducidad->format('d/m/Y') }}
                                            @endif
                                        </div>
                                    </td>

                                    <td>
                                        <span class="badge rounded-pill text-bg-{{ $badgeCat($mp->categoria) }}">
                                            {{ strtoupper($mp->categoria) }}
                                        </span>
                                    </td>

                                    <td class="small">
                                        <div class="fw-semibold">{{ $provName($mp->proveedor) }}</div>
                                        <div class="text-muted">
                                            @if($mp->proveedor?->telefono) Tel: {{ $mp->proveedor->telefono }} @else — @endif
                                        </div>
                                    </td>

                                    <td class="text-center">
                                        <span class="badge rounded-pill text-bg-{{ $badgeEstado($mp) }}">
                                            {{ (int)$mp->cantidad_actual }}
                                        </span>
                                    </td>

                                    <td class="text-center text-muted">{{ (int)$mp->minimo }}</td>
                                    <td class="text-center text-muted">{{ (int)$mp->maximo }}</td>

                                    <td class="text-center">
                                        <span class="badge rounded-pill text-bg-dark">
                                            {{ ($mp->tipo_reabastecimiento ?? 'espera_1_minuto') === 'inmediato' ? 'Inmediato' : '1 minuto' }}
                                        </span>
                                    </td>

                                    <td class="text-end">
                                        <div class="d-flex gap-2 justify-content-end flex-wrap">
                                            <button class="btn btn-outline-dark btn-sm rounded-pill"
                                                data-bs-toggle="collapse" data-bs-target="#editMP-{{ $mp->id }}">
                                                <i class="bi bi-pencil-square"></i> Editar
                                            </button>

                                            @if($isLow($mp))
                                            <button class="btn btn-danger btn-sm rounded-pill"
                                                style="background:#c51f2a;border-color:#c51f2a;"
                                                data-bs-toggle="modal"
                                                data-bs-target="#modalPedir-{{ $mp->id }}">
                                                <i class="bi bi-send"></i> Pedir al proveedor
                                            </button>
                                            @else
                                            <button class="btn btn-outline-secondary btn-sm rounded-pill" disabled>
                                                <i class="bi bi-check2-circle"></i> Stock OK
                                            </button>
                                            @endif
                                        </div>
                                    </td>
                                </tr>

                                <tr class="collapse" id="editMP-{{ $mp->id }}">
                                    <td colspan="8">
                                        <div class="card card-body border-0 bg-light rounded-4">
                                            <form method="POST" action="{{ route('admin.materias.update', $mp) }}">
                                                @csrf
                                                @method('PUT')

                                                <div class="row g-2">
                                                    <div class="col-12 col-md-4">
                                                        <label class="form-label small text-muted">Nombre</label>
                                                        <input name="nombre" class="form-control rounded-pill" value="{{ $mp->nombre }}" required>
                                                    </div>

                                                    <div class="col-12 col-md-2">
                                                        <label class="form-label small text-muted">Categoría</label>
                                                        <select name="categoria" class="form-select rounded-pill" required>
                                                            <option value="tapioca" @selected($mp->categoria === 'tapioca')>Tapioca</option>
                                                            <option value="banderilla" @selected($mp->categoria === 'banderilla')>Banderilla</option>
                                                            <option value="ambos" @selected($mp->categoria === 'ambos')>Ambos</option>
                                                        </select>
                                                    </div>

                                                    <div class="col-12 col-md-2">
                                                        <label class="form-label small text-muted">Unidad</label>
                                                        <select name="unidad" class="form-select rounded-pill">
                                                            <option value="pzas" @selected($mp->unidad === 'pzas')>pzas</option>
                                                            <option value="kg" @selected($mp->unidad === 'kg')>kg</option>
                                                            <option value="lt" @selected($mp->unidad === 'lt')>lt</option>
                                                        </select>
                                                    </div>

                                                    <div class="col-12 col-md-2">
                                                        <label class="form-label small text-muted">Stock</label>
                                                        <input name="cantidad_actual" type="number" min="0" max="9999"
                                                            class="form-control rounded-pill" value="{{ (int)$mp->cantidad_actual }}" required>
                                                    </div>

                                                    <div class="col-6 col-md-1">
                                                        <label class="form-label small text-muted">Min</label>
                                                        <input name="minimo" type="number" min="0" max="9999"
                                                            class="form-control rounded-pill" value="{{ (int)$mp->minimo }}" required>
                                                    </div>

                                                    <div class="col-6 col-md-1">
                                                        <label class="form-label small text-muted">Max</label>
                                                        <input name="maximo" type="number" min="1" max="9999"
                                                            class="form-control rounded-pill" value="{{ (int)$mp->maximo }}" required>
                                                    </div>

                                                    <div class="col-12 col-md-3">
                                                        <label class="form-label small text-muted">Costo unitario</label>
                                                        <input name="costo_unitario" type="number" step="0.01" min="0" max="999999"
                                                            class="form-control rounded-pill" value="{{ $mp->costo_unitario }}">
                                                    </div>

                                                    <div class="col-12 col-md-3">
                                                        <label class="form-label small text-muted">Ubicación</label>
                                                        <input name="ubicacion" class="form-control rounded-pill" value="{{ $mp->ubicacion }}" placeholder="Refrigeración / seco">
                                                    </div>

                                                    <div class="col-12 col-md-3">
                                                        <label class="form-label small text-muted">Caducidad</label>
                                                        <input name="caducidad" type="date" class="form-control rounded-pill"
                                                            value="{{ $mp->caducidad?->format('Y-m-d') }}">
                                                    </div>

                                                    <div class="col-12 col-md-3">
                                                        <label class="form-label small text-muted">Proveedor</label>
                                                        <select name="proveedor_id" class="form-select rounded-pill">
                                                            <option value="">— Sin proveedor —</option>
                                                            @foreach($proveedores as $p)
                                                            <option value="{{ $p->id }}" @selected((string)$mp->proveedor_id === (string)$p->id)>
                                                                {{ $p->nombre }}
                                                            </option>
                                                            @endforeach
                                                        </select>
                                                    </div>

                                                    <div class="col-12 col-md-3">
                                                        <label class="form-label small text-muted">Tipo de reabastecimiento</label>
                                                        <select name="tipo_reabastecimiento" class="form-select rounded-pill" required>
                                                            <option value="inmediato" @selected(($mp->tipo_reabastecimiento ?? '') === 'inmediato')>Inmediato</option>
                                                            <option value="espera_1_minuto" @selected(($mp->tipo_reabastecimiento ?? 'espera_1_minuto') === 'espera_1_minuto')>Espera 1 minuto</option>
                                                        </select>
                                                    </div>

                                                    <div class="col-12 col-md-2 d-flex align-items-end">
                                                        <div class="form-check">
                                                            <input class="form-check-input" type="checkbox" name="activo" value="1" id="mpact-{{ $mp->id }}" @checked($mp->activo)>
                                                            <label class="form-check-label" for="mpact-{{ $mp->id }}">Activo</label>
                                                        </div>
                                                    </div>

                                                    <div class="col-12 d-flex justify-content-end gap-2 mt-2">
                                                        <button type="button" class="btn btn-outline-dark rounded-pill" data-bs-toggle="collapse" data-bs-target="#editMP-{{ $mp->id }}">
                                                            Cancelar
                                                        </button>
                                                        <button class="btn rounded-pill text-white" style="background:#c51f2a;border-color:#c51f2a;">
                                                            <i class="bi bi-save"></i> Guardar
                                                        </button>
                                                    </div>
                                                </div>
                                            </form>
                                        </div>
                                    </td>
                                </tr>

                                <div class="modal fade" id="modalPedir-{{ $mp->id }}" tabindex="-1" aria-hidden="true">
                                    <div class="modal-dialog">
                                        <div class="modal-content rounded-4">
                                            <div class="modal-header">
                                                <h5 class="modal-title" style="font-weight:900;">Solicitar reabastecimiento</h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                            </div>

                                            <form method="POST" action="{{ route('admin.materias.pedir', $mp) }}">
                                                @csrf
                                                <div class="modal-body">
                                                    <div class="mb-3">
                                                        <div class="fw-semibold">{{ $mp->nombre }}</div>
                                                        <div class="text-muted small">
                                                            SKU: {{ $mp->sku ?? '—' }} |
                                                            Stock actual: {{ (int)$mp->cantidad_actual }} |
                                                            Máximo: {{ (int)$mp->maximo }}
                                                        </div>
                                                    </div>

                                                    <div class="mb-3">
                                                        <label class="form-label small text-muted">Motivo</label>
                                                        <select name="motivo" class="form-select rounded-pill motivo-select" data-target="motivo-otro-{{ $mp->id }}" required>
                                                            <option value="falta">Falta</option>
                                                            <option value="perdida">Pérdida</option>
                                                            <option value="caducidad">Caducidad</option>
                                                            <option value="dano">Daño</option>
                                                            <option value="otra">Otra</option>
                                                        </select>
                                                    </div>

                                                    <div class="mb-3 d-none" id="motivo-otro-{{ $mp->id }}">
                                                        <label class="form-label small text-muted">Especifica otro motivo</label>
                                                        <input type="text" name="motivo_otro" class="form-control rounded-pill" placeholder="Describe la causa">
                                                    </div>

                                                    <div class="alert alert-light border rounded-4 mb-0">
                                                        <div class="small">
                                                            <strong>Tipo:</strong>
                                                            {{ ($mp->tipo_reabastecimiento ?? 'espera_1_minuto') === 'inmediato' ? 'Inmediato' : 'Espera de 1 minuto' }}
                                                        </div>
                                                    </div>
                                                </div>

                                                <div class="modal-footer">
                                                    <button type="button" class="btn btn-outline-dark rounded-pill" data-bs-dismiss="modal">Cancelar</button>
                                                    <button class="btn rounded-pill text-white" style="background:#c51f2a;border-color:#c51f2a;">
                                                        <i class="bi bi-send"></i> Confirmar solicitud
                                                    </button>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                </div>

                                @empty
                                <tr>
                                    <td colspan="8" class="text-center text-muted py-5">No hay materias primas registradas.</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <hr class="my-4">

                    <div class="card border-0 bg-light rounded-4">
                        <div class="card-body">
                            <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-2">
                                <div>
                                    <div class="text-uppercase" style="font-weight:900;">Alta rápida de materia prima</div>
                                    <div class="text-muted small">Registra insumos y asígnales proveedor.</div>
                                </div>
                            </div>

                            <form method="POST" action="{{ route('admin.materias.store') }}">
                                @csrf
                                <div class="row g-2">
                                    <div class="col-12 col-md-2">
                                        <label class="form-label small text-muted">SKU</label>
                                        <input name="sku" class="form-control rounded-pill" placeholder="MP-001" required>
                                    </div>
                                    <div class="col-12 col-md-3">
                                        <label class="form-label small text-muted">Nombre</label>
                                        <input name="nombre" class="form-control rounded-pill" placeholder="Leche entera 1L" required>
                                    </div>
                                    <div class="col-12 col-md-2">
                                        <label class="form-label small text-muted">Categoría</label>
                                        <select name="categoria" class="form-select rounded-pill" required>
                                            <option value="tapioca">Tapioca</option>
                                            <option value="banderilla">Banderilla</option>
                                            <option value="ambos" selected>Ambos</option>
                                        </select>
                                    </div>
                                    <div class="col-12 col-md-1">
                                        <label class="form-label small text-muted">Unidad</label>
                                        <select name="unidad" class="form-select rounded-pill">
                                            <option value="pzas" selected>pzas</option>
                                            <option value="kg">kg</option>
                                            <option value="lt">lt</option>
                                        </select>
                                    </div>
                                    <div class="col-6 col-md-1">
                                        <label class="form-label small text-muted">Stock</label>
                                        <input name="cantidad_actual" type="number" min="0" max="9999" class="form-control rounded-pill" value="0" required>
                                    </div>
                                    <div class="col-6 col-md-1">
                                        <label class="form-label small text-muted">Min</label>
                                        <input name="minimo" type="number" min="0" max="9999" class="form-control rounded-pill" value="10" required>
                                    </div>
                                    <div class="col-6 col-md-1">
                                        <label class="form-label small text-muted">Max</label>
                                        <input name="maximo" type="number" min="1" max="9999" class="form-control rounded-pill" value="100" required>
                                    </div>
                                    <div class="col-6 col-md-1">
                                        <label class="form-label small text-muted">Costo</label>
                                        <input name="costo_unitario" type="number" step="0.01" min="0" class="form-control rounded-pill" value="0">
                                    </div>

                                    <div class="col-12 col-md-2">
                                        <label class="form-label small text-muted">Ubicación</label>
                                        <input name="ubicacion" class="form-control rounded-pill" placeholder="Refrigeración">
                                    </div>
                                    <div class="col-12 col-md-2">
                                        <label class="form-label small text-muted">Caducidad</label>
                                        <input name="caducidad" type="date" class="form-control rounded-pill">
                                    </div>
                                    <div class="col-12 col-md-3">
                                        <label class="form-label small text-muted">Proveedor</label>
                                        <select name="proveedor_id" class="form-select rounded-pill">
                                            <option value="">— Sin proveedor —</option>
                                            @foreach($proveedores as $p)
                                            <option value="{{ $p->id }}">{{ $p->nombre }}</option>
                                            @endforeach
                                        </select>
                                    </div>

                                    <div class="col-12 col-md-2">
                                        <label class="form-label small text-muted">Tipo reabastecimiento</label>
                                        <select name="tipo_reabastecimiento" class="form-select rounded-pill" required>
                                            <option value="inmediato">Inmediato</option>
                                            <option value="espera_1_minuto" selected>Espera 1 minuto</option>
                                        </select>
                                    </div>

                                    <div class="col-12 col-md-2 d-flex align-items-end">
                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox" name="activo" value="1" id="mpNewAct" checked>
                                            <label class="form-check-label" for="mpNewAct">Activo</label>
                                        </div>
                                    </div>

                                    <div class="col-12 d-flex justify-content-end gap-2 mt-2">
                                        <button class="btn rounded-pill text-white" style="background:#c51f2a;border-color:#c51f2a;">
                                            <i class="bi bi-plus-circle"></i> Crear insumo
                                        </button>
                                    </div>
                                </div>
                            </form>

                            <div class="alert alert-secondary mt-3 mb-0 rounded-4">
                                <div class="small">
                                    <strong>Regla de negocio:</strong> si el stock llega al mínimo o menor,
                                    se habilita “Pedir al proveedor”. El tipo de reabastecimiento puede ser inmediato
                                    o programado a 1 minuto, según la materia prima.
                                </div>
                            </div>

                        </div>
                    </div>

                </div>
            </div>
        </div>

        <div class="tab-pane fade" id="tab-metricas" role="tabpanel" aria-labelledby="tab-metricas-tab">
            <div class="row g-3">
                <div class="col-12 col-xl-6">
                    <div class="card border-0 shadow-sm rounded-4 h-100">
                        <div class="card-body">
                            <div class="text-uppercase mb-2" style="font-weight:900;">Compras/solicitudes por proveedor</div>
                            <div class="text-muted small mb-3">Basado en reabastecimientos generados desde “Pedir al proveedor”.</div>

                            <div class="table-responsive">
                                <table class="table align-middle mb-0">
                                    <thead class="table-light">
                                        <tr>
                                            <th>Proveedor</th>
                                            <th class="text-center">Solicitudes</th>
                                            <th class="text-center">Unidades</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse($comprasPorProveedor as $r)
                                        <tr>
                                            <td class="fw-semibold">{{ $r->proveedor->nombre ?? '—' }}</td>
                                            <td class="text-center"><span class="badge rounded-pill text-bg-dark">{{ (int)$r->solicitudes }}</span></td>
                                            <td class="text-center text-muted">{{ (int)$r->total_unidades }}</td>
                                        </tr>
                                        @empty
                                        <tr>
                                            <td colspan="3" class="text-center text-muted py-4">Aún no hay solicitudes registradas.</td>
                                        </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>

                        </div>
                    </div>
                </div>

                <div class="col-12 col-xl-6">
                    <div class="card border-0 shadow-sm rounded-4 h-100">
                        <div class="card-body">
                            <div class="text-uppercase mb-2" style="font-weight:900;">Rendimiento de proveedores</div>
                            <div class="text-muted small mb-3">
                                Cumplimiento = entregados / total • Tiempo promedio calculado en minutos.
                            </div>

                            <div class="table-responsive">
                                <table class="table align-middle mb-0">
                                    <thead class="table-light">
                                        <tr>
                                            <th>Proveedor</th>
                                            <th class="text-center">Cumplimiento</th>
                                            <th class="text-center">Entregados</th>
                                            <th class="text-center">Tiempo prom.</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse($rendimiento as $r)
                                        <tr>
                                            <td class="fw-semibold">{{ $r->proveedor->nombre ?? '—' }}</td>
                                            <td class="text-center">
                                                <span class="badge rounded-pill text-bg-{{ ($r->cumplimiento ?? 0) >= 80 ? 'success' : 'warning' }}">
                                                    {{ (int)($r->cumplimiento ?? 0) }}%
                                                </span>
                                            </td>
                                            <td class="text-center text-muted">{{ (int)($r->entregados ?? 0) }}/{{ (int)($r->total ?? 0) }}</td>
                                            <td class="text-center text-muted">
                                                {{ is_null($r->tiempo_promedio_min) ? '—' : ((int)$r->tiempo_promedio_min.' min') }}
                                            </td>
                                        </tr>
                                        @empty
                                        <tr>
                                            <td colspan="4" class="text-center text-muted py-4">Sin métricas todavía.</td>
                                        </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>

                            <div class="alert alert-light border rounded-4 mt-3 mb-0"></div>

                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="tab-pane fade" id="tab-historial" role="tabpanel" aria-labelledby="tab-historial-tab">
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-body">
                    <div class="text-uppercase mb-2" style="font-weight:900;">Historial de solicitudes</div>
                    <div class="text-muted small mb-3">Últimos movimientos: solicitudes, estados y entregas.</div>

                    <div class="table-responsive">
                        <table class="table align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>Fecha</th>
                                    <th>Proveedor</th>
                                    <th>Insumo</th>
                                    <th class="text-center">Solicitado</th>
                                    <th class="text-center">Tipo</th>
                                    <th class="text-center">Motivo</th>
                                    <th class="text-center">Estado actual</th>
                                    <th>Bitácora</th>
                                    <th class="text-end">Admin</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($historial as $h)
                                @php
                                $estadoColor = match($h->estado){
                                'pendiente' => 'warning',
                                'en_proceso' => 'info',
                                'entregado' => 'success',
                                'cancelado' => 'secondary',
                                default => 'dark'
                                };

                                $motivoTexto = match($h->motivo){
                                'falta' => 'Falta',
                                'perdida' => 'Pérdida',
                                'caducidad' => 'Caducidad',
                                'dano' => 'Daño',
                                'otra' => 'Otra',
                                default => '—'
                                };
                                @endphp
                                <tr>
                                    <td class="text-muted small">
                                        {{ $h->created_at?->format('d/m/Y H:i') ?? '—' }}
                                    </td>

                                    <td class="fw-semibold">{{ $h->proveedor->nombre ?? '—' }}</td>

                                    <td>
                                        <div class="fw-semibold">{{ $h->materiaPrima->nombre ?? '—' }}</div>
                                        <div class="text-muted small">SKU: {{ $h->materiaPrima->sku ?? '—' }}</div>
                                    </td>

                                    <td class="text-center">{{ (int)$h->cantidad_solicitada }}</td>

                                    <td class="text-center">
                                        <span class="badge rounded-pill text-bg-dark">
                                            {{ $h->tipo_reabastecimiento === 'inmediato' ? 'Inmediato' : '1 minuto' }}
                                        </span>
                                    </td>

                                    <td class="small">
                                        <div>{{ $motivoTexto }}</div>
                                        @if($h->motivo === 'otra' && $h->motivo_otro)
                                        <div class="text-muted">{{ $h->motivo_otro }}</div>
                                        @endif
                                    </td>

                                    <td class="text-center">
                                        <span class="badge rounded-pill text-bg-{{ $estadoColor }}">
                                            {{ strtoupper($h->estado) }}
                                        </span>
                                    </td>

                                    <td class="small">
                                        @forelse($h->eventos as $ev)
                                        @php
                                        $evColor = match($ev->estado){
                                        'pendiente' => 'warning',
                                        'en_proceso' => 'info',
                                        'entregado' => 'success',
                                        'cancelado' => 'secondary',
                                        default => 'dark'
                                        };
                                        @endphp
                                        <div class="mb-2">
                                            <span class="badge text-bg-{{ $evColor }}">{{ strtoupper($ev->estado) }}</span>
                                            <span class="text-muted">{{ $ev->created_at?->format('d/m/Y H:i:s') }}</span>
                                            @if($ev->descripcion)
                                            <div class="text-muted">{{ $ev->descripcion }}</div>
                                            @endif
                                        </div>
                                        @empty
                                        <span class="text-muted">Sin eventos</span>
                                        @endforelse
                                    </td>

                                    <td class="text-end text-muted small">{{ $h->admin->name ?? '—' }}</td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="9" class="text-center text-muted py-5">Sin historial todavía.</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                </div>
            </div>
        </div>

    </div>

    <div class="modal fade" id="modalProveedorCrear" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-scrollable">
            <div class="modal-content rounded-4">
                <div class="modal-header">
                    <h5 class="modal-title" style="font-weight:900;">Nuevo proveedor</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <form method="POST" action="{{ route('admin.proveedores.store') }}">
                    @csrf
                    <div class="modal-body">
                        <div class="row g-3">
                            <div class="col-12 col-md-6">
                                <label class="form-label small text-muted">Nombre</label>
                                <input name="nombre" class="form-control rounded-pill" required>
                            </div>
                            <div class="col-12 col-md-6">
                                <label class="form-label small text-muted">Razón social</label>
                                <input name="razon_social" class="form-control rounded-pill">
                            </div>

                            <div class="col-12 col-md-4">
                                <label class="form-label small text-muted">RFC</label>
                                <input name="rfc" class="form-control rounded-pill">
                            </div>
                            <div class="col-12 col-md-4">
                                <label class="form-label small text-muted">Calificación (0-5)</label>
                                <input name="calificacion" type="number" step="0.01" min="0" max="5"
                                    class="form-control rounded-pill" value="5.00">
                            </div>
                            <div class="col-12 col-md-4 d-flex align-items-end">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="activo" value="1" id="provNewAct" checked>
                                    <label class="form-check-label" for="provNewAct">Activo</label>
                                </div>
                            </div>

                            <div class="col-12 col-md-4">
                                <label class="form-label small text-muted">Contacto</label>
                                <input name="contacto" class="form-control rounded-pill">
                            </div>
                            <div class="col-12 col-md-4">
                                <label class="form-label small text-muted">Email</label>
                                <input name="email" class="form-control rounded-pill">
                            </div>
                            <div class="col-12 col-md-4">
                                <label class="form-label small text-muted">Teléfono</label>
                                <input name="telefono" class="form-control rounded-pill">
                            </div>

                            <div class="col-12 col-md-4">
                                <label class="form-label small text-muted">WhatsApp</label>
                                <input name="whatsapp" class="form-control rounded-pill">
                            </div>
                            <div class="col-12 col-md-8">
                                <label class="form-label small text-muted">Dirección</label>
                                <input name="direccion" class="form-control rounded-pill">
                            </div>

                            <div class="col-12 col-md-4">
                                <label class="form-label small text-muted">Ciudad</label>
                                <input name="ciudad" class="form-control rounded-pill">
                            </div>
                            <div class="col-12 col-md-4">
                                <label class="form-label small text-muted">Estado</label>
                                <input name="estado" class="form-control rounded-pill">
                            </div>
                            <div class="col-12 col-md-4">
                                <label class="form-label small text-muted">Código postal</label>
                                <input name="codigo_postal" class="form-control rounded-pill">
                            </div>

                            <div class="col-12 col-md-6">
                                <label class="form-label small text-muted">Condiciones de pago</label>
                                <input name="condiciones_pago" class="form-control rounded-pill" placeholder="Contado, 15 días, 30 días...">
                            </div>
                            <div class="col-12 col-md-6">
                                <label class="form-label small text-muted">Tiempo entrega (días)</label>
                                <input name="tiempo_entrega_dias" type="number" min="0" max="30"
                                    class="form-control rounded-pill" value="1">
                            </div>

                            <div class="col-12">
                                <label class="form-label small text-muted">Notas</label>
                                <textarea name="notas" rows="3" class="form-control rounded-4"></textarea>
                            </div>
                        </div>
                    </div>

                    <div class="modal-footer">
                        <button class="btn btn-outline-dark rounded-pill" type="button" data-bs-dismiss="modal">Cancelar</button>
                        <button class="btn rounded-pill text-white" style="background:#c51f2a;border-color:#c51f2a;">
                            <i class="bi bi-plus-circle"></i> Crear proveedor
                        </button>
                    </div>
                </form>

            </div>
        </div>
    </div>

    @endsection

    @push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            document.querySelectorAll('.motivo-select').forEach(function(select) {
                const toggleOtro = function() {
                    const targetId = select.dataset.target;
                    const target = document.getElementById(targetId);
                    if (!target) return;

                    if (select.value === 'otra') {
                        target.classList.remove('d-none');
                    } else {
                        target.classList.add('d-none');
                        const input = target.querySelector('input[name="motivo_otro"]');
                        if (input) input.value = '';
                    }
                };

                select.addEventListener('change', toggleOtro);
                toggleOtro();
            });
        });
    </script>
    @endpushs