@extends('administrador.layouts.app')

@section('title','Productos')

@section('content')
<div class="container-fluid py-4">

    <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-4">
        <div>
            <h1 class="h3 text-uppercase mb-1" style="font-weight:900;">Gestión de productos</h1>
            <div class="text-muted">Administra banderillas y tapiocas (variantes/precios).</div>
        </div>
    </div>

    @if(session('ok'))
    <div class="alert alert-success">{{ session('ok') }}</div>
    @endif

    <div class="row g-4">
        {{-- Crear producto --}}
        <div class="col-12 col-lg-4">
            <div class="card border-0 shadow-sm" style="border-radius: 18px;">
                <div class="card-body p-4">
                    <h2 class="h5 text-uppercase mb-3" style="font-weight:900;">Crear producto</h2>

                    <form method="POST" action="{{ route('admin.productos.store') }}">
                        @csrf

                        <label class="form-label">Tipo</label>
                        <select name="tipo" class="form-select form-select-lg mb-3" required>
                            <option value="banderilla">Banderilla</option>
                            <option value="tapioca">Tapioca</option>
                        </select>

                        <label class="form-label">Imagen (ruta en public)</label>
                        <input name="imagen" class="form-control form-control-lg mb-3" placeholder="img/productos/banderilla.jpg">

                        <div class="form-check mb-3">
                            <input class="form-check-input" type="checkbox" name="activo" id="activo" checked>
                            <label class="form-check-label" for="activo">Activo</label>
                        </div>

                        <button class="btn btn-danger btn-lg w-100 rounded-pill"
                            style="background:#c51f2a;border-color:#c51f2a;">
                            Crear
                        </button>
                    </form>
                </div>
            </div>

            <div class="alert alert-secondary mt-3" style="border-radius: 16px;">
                <div class="small">
                    Tip: crea el producto base (Banderilla/Tapioca) y luego agrega sus <strong>variantes</strong> con precios.
                </div>
            </div>
        </div>

        {{-- Lista productos --}}
        <div class="col-12 col-lg-8">
            <div class="card border-0 shadow-sm" style="border-radius: 18px;">
                <div class="card-body p-4">
                    <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-3">
                        <h2 class="h5 text-uppercase mb-0" style="font-weight:900;">Productos existentes</h2>
                        <span class="badge text-bg-dark rounded-pill">{{ $productos->count() }} total</span>
                    </div>

                    <div class="row g-3">
                        @forelse($productos as $p)
                        <div class="col-12">
                            <div class="border rounded-4 p-3 p-lg-4">
                                <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-3">
                                    <div class="d-flex align-items-center gap-3">
                                        <div class="rounded-4 overflow-hidden bg-light" style="width:72px;height:72px;">
                                            @if($p->imagen)
                                            <img src="{{ asset($p->imagen) }}" alt="" style="width:100%;height:100%;object-fit:cover;">
                                            @else
                                            <div class="d-flex align-items-center justify-content-center h-100 text-muted small">
                                                Sin foto
                                            </div>
                                            @endif
                                        </div>

                                        <div>
                                            <div class="text-uppercase" style="font-weight:900;">
                                                {{ $p->tipo }}
                                                @if($p->activo)
                                                <span class="badge text-bg-success rounded-pill ms-2">Activo</span>
                                                @else
                                                <span class="badge text-bg-secondary rounded-pill ms-2">Inactivo</span>
                                                @endif
                                            </div>
                                            <div class="text-muted small">ID: {{ $p->id }} • Variantes: {{ $p->variantes->count() }}</div>
                                        </div>
                                    </div>

                                    <div class="d-flex flex-wrap gap-2">
                                        {{-- Editar producto (modal simple) --}}
                                        <button class="btn btn-outline-dark rounded-pill" data-bs-toggle="collapse" data-bs-target="#edit-{{ $p->id }}">
                                            Editar
                                        </button>

                                        <form method="POST" action="{{ route('admin.productos.destroy',$p) }}"
                                            onsubmit="return confirm('¿Eliminar producto y variantes?')">
                                            @csrf @method('DELETE')
                                            <button class="btn btn-danger rounded-pill"
                                                style="background:#c51f2a;border-color:#c51f2a;">
                                                Eliminar
                                            </button>
                                        </form>
                                    </div>
                                </div>

                                {{-- Form editar producto --}}
                                <div class="collapse mt-3" id="edit-{{ $p->id }}">
                                    <div class="card card-body border-0 bg-light rounded-4">
                                        <form method="POST" action="{{ route('admin.productos.update',$p) }}">
                                            @csrf @method('PUT')

                                            <div class="row g-2">
                                                <div class="col-12 col-md-4">
                                                    <label class="form-label small">Tipo</label>
                                                    <select name="tipo" class="form-select" required>
                                                        <option value="banderilla" @selected($p->tipo==='banderilla')>Banderilla</option>
                                                        <option value="tapioca" @selected($p->tipo==='tapioca')>Tapioca</option>
                                                    </select>
                                                </div>
                                                <div class="col-12 col-md-6">
                                                    <label class="form-label small">Imagen</label>
                                                    <input name="imagen" class="form-control" value="{{ $p->imagen }}">
                                                </div>
                                                <div class="col-12 col-md-2 d-flex align-items-end">
                                                    <div class="form-check">
                                                        <input class="form-check-input" type="checkbox" name="activo" value="1" id="act-{{ $p->id }}" @checked($p->activo)>
                                                        <label class="form-check-label" for="act-{{ $p->id }}">Activo</label>
                                                    </div>
                                                </div>

                                                <div class="col-12 d-grid mt-2">
                                                    <button class="btn btn-dark rounded-pill">Guardar cambios</button>
                                                </div>
                                            </div>
                                        </form>
                                    </div>
                                </div>

                                {{-- Variantes --}}
                                <div class="mt-4">
                                    <div class="d-flex align-items-center justify-content-between mb-2">
                                        <h3 class="h6 text-uppercase mb-0" style="font-weight:900;">Variantes</h3>
                                    </div>

                                    <div class="table-responsive">
                                        <table class="table table-sm align-middle mb-2">
                                            <thead class="table-light">
                                                <tr>
                                                    <th>Nombre</th>
                                                    <th>Precio</th>
                                                    <th>Stock</th>
                                                    <th>Activo</th>
                                                    <th class="text-end">Acciones</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @forelse($p->variantes as $v)
                                                <tr>
                                                    <td>{{ $v->nombre }}</td>
                                                    <td>${{ number_format($v->precio,2) }}</td>
                                                    <td>{{ $v->stock ?? '—' }}</td>
                                                    <td>
                                                        @if($v->activo)
                                                        <span class="badge text-bg-success rounded-pill">Sí</span>
                                                        @else
                                                        <span class="badge text-bg-secondary rounded-pill">No</span>
                                                        @endif
                                                    </td>
                                                    <td class="text-end">
                                                        <button class="btn btn-outline-dark btn-sm rounded-pill" data-bs-toggle="collapse" data-bs-target="#editv-{{ $v->id }}">
                                                            Editar
                                                        </button>
                                                        <form class="d-inline" method="POST" action="{{ route('admin.variantes.destroy',$v) }}"
                                                            onsubmit="return confirm('¿Eliminar variante?')">
                                                            @csrf @method('DELETE')
                                                            <button class="btn btn-danger btn-sm rounded-pill"
                                                                style="background:#c51f2a;border-color:#c51f2a;">
                                                                Eliminar
                                                            </button>
                                                        </form>
                                                    </td>
                                                </tr>

                                                <tr class="collapse" id="editv-{{ $v->id }}">
                                                    <td colspan="5">
                                                        <div class="card card-body border-0 bg-light rounded-4">
                                                            <form method="POST" action="{{ route('admin.variantes.update',$v) }}">
                                                                @csrf @method('PUT')
                                                                <div class="row g-2">
                                                                    <div class="col-12 col-md-5">
                                                                        <label class="form-label small">Nombre</label>
                                                                        <input name="nombre" class="form-control" value="{{ $v->nombre }}" required>
                                                                    </div>
                                                                    <div class="col-12 col-md-3">
                                                                        <label class="form-label small">Precio</label>
                                                                        <input name="precio" type="number" step="0.01" class="form-control" value="{{ $v->precio }}" required>
                                                                    </div>
                                                                    <div class="col-12 col-md-2">
                                                                        <label class="form-label small">Stock</label>
                                                                        <input name="stock" type="number" class="form-control" value="{{ $v->stock }}">
                                                                    </div>
                                                                    <div class="col-12 col-md-2 d-flex align-items-end">
                                                                        <div class="form-check">
                                                                            <input class="form-check-input" type="checkbox" name="activo" value="1" id="vact-{{ $v->id }}" @checked($v->activo)>
                                                                            <label class="form-check-label" for="vact-{{ $v->id }}">Activo</label>
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-12 d-grid mt-2">
                                                                        <button class="btn btn-dark rounded-pill">Guardar variante</button>
                                                                    </div>
                                                                </div>
                                                            </form>
                                                        </div>
                                                    </td>
                                                </tr>

                                                @empty
                                                <tr>
                                                    <td colspan="5" class="text-muted">Sin variantes aún.</td>
                                                </tr>
                                                @endforelse
                                            </tbody>
                                        </table>
                                    </div>

                                    {{-- Crear variante --}}
                                    <form class="mt-2" method="POST" action="{{ route('admin.productos.variantes.store',$p) }}">
                                        @csrf
                                        <div class="row g-2 align-items-end">
                                            <div class="col-12 col-md-5">
                                                <label class="form-label small">Nueva variante</label>
                                                <input name="nombre" class="form-control" placeholder="Ej. Tradicional de queso" required>
                                            </div>
                                            <div class="col-12 col-md-3">
                                                <label class="form-label small">Precio</label>
                                                <input name="precio" type="number" step="0.01" class="form-control" placeholder="0.00" required>
                                            </div>
                                            <div class="col-12 col-md-2">
                                                <label class="form-label small">Stock</label>
                                                <input name="stock" type="number" class="form-control" placeholder="(opcional)">
                                            </div>
                                            <div class="col-12 col-md-2 d-grid">
                                                <button class="btn btn-danger rounded-pill"
                                                    style="background:#c51f2a;border-color:#c51f2a;">
                                                    Agregar
                                                </button>
                                            </div>
                                        </div>
                                    </form>

                                </div>
                            </div>
                        </div>
                        @empty
                        <div class="col-12">
                            <div class="alert alert-secondary mb-0">Aún no hay productos. Crea el primero.</div>
                        </div>
                        @endforelse
                    </div>

                </div>
            </div>
        </div>
    </div>

</div>
@endsection