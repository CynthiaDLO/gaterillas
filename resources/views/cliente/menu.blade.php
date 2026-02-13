@extends('cliente.layouts.cliente')

@section('title','Menú')

@section('content')
<div class="container py-4">

    {{-- Header + buscador --}}
    <div class="d-flex flex-wrap align-items-start justify-content-between gap-3 mb-3">
        <div>
            <div class="text-muted">Elige tu favorito y agrégalo al carrito.</div>
        </div>

        <div class="d-flex gap-2" style="min-width:280px;">
            <div class="input-group">
                <span class="input-group-text bg-white"><i class="bi bi-search"></i></span>
                <input id="searchInput" type="text" class="form-control" placeholder="Buscar producto…">
            </div>
        </div>
    </div>

    @php
    $mapTitulo = [
    'banderilla' => 'Banderillas',
    'tapioca' => 'Bebidas tipo tapioca',
    ];
    @endphp

    {{-- Si no hay productos --}}
    @if(empty($productos) || $productos->count() === 0)
    <div class="alert alert-secondary rounded-4">
        Aún no hay productos activos para mostrar.
    </div>
    @endif

    @foreach($productos as $tipo => $items)

    {{-- Banner categoría --}}
    <div class="card border-0 shadow-sm rounded-4 overflow-hidden mb-3">
        <div class="p-4 text-white"
            style="background: linear-gradient(90deg, #c51f2a, #a31822);">
            <div class="d-flex align-items-center gap-3">
                <div class="bg-white rounded-4 d-flex align-items-center justify-content-center"
                    style="width:58px;height:58px;">
                    <img src="{{ asset('img/icono.png') }}"
                        onerror="this.style.display='none'"
                        style="width:42px;height:42px;border-radius:999px;">
                </div>
                <div>
                    <div class="h3 text-uppercase mb-0" style="font-weight:900;">
                        {{ $mapTitulo[$tipo] ?? ucfirst($tipo) }}
                    </div>
                    <div class="opacity-75">Productos disponibles</div>
                </div>
            </div>
        </div>
    </div>

    {{-- Grid cards --}}
    <div class="row g-3 mb-4">
        @foreach($items as $producto)
        @foreach($producto->variantesActivas as $var)

        @php
        // Imagen en public/img/... -> en BD guardas algo como "img/archivo.jpg" o "img/..."
        $img = $producto->imagen ? asset($producto->imagen) : asset('img/placeholder-food.jpg');
        @endphp

        <div class="col-12 col-sm-6 col-lg-4 col-xl-3 menu-card"
            data-name="{{ strtolower($var->nombre . ' ' . ($mapTitulo[$producto->tipo] ?? $producto->tipo)) }}">

            <div class="card border-0 shadow-sm rounded-4 overflow-hidden h-100 menu-hover">
                {{-- Imagen --}}
                <div class="position-relative" style="height:210px;">
                    <img src="{{ $img }}"
                        onerror="this.src='{{ asset('img/placeholder-food.jpg') }}'"
                        class="w-100 h-100"
                        style="object-fit:cover;"
                        alt="{{ $var->nombre }}">

                    {{-- Etiqueta categoría --}}
                    <div class="position-absolute top-0 start-0 p-3">
                        <span class="badge rounded-pill text-bg-dark"
                            style="background:#2f2f2f !important;">
                            {{ $mapTitulo[$producto->tipo] ?? $producto->tipo }}
                        </span>
                    </div>

                    {{-- Botón agregar --}}
                    <div class="position-absolute bottom-0 end-0 p-3">
                        <button type="button"
                            class="btn rounded-circle text-white btnAddToCart shadow-sm"
                            data-variant="{{ $var->id }}"
                            style="width:54px;height:54px;background:#ff6a00;border-color:#ff6a00;">
                            <i class="bi bi-plus-lg"></i>
                        </button>
                    </div>
                </div>

                {{-- Body --}}
                <div class="card-body p-3">
                    <div class="fw-bold fs-5">{{ $var->nombre }}</div>

                    <div class="mt-2 d-flex align-items-end justify-content-between">
                        <div class="fw-bold" style="color:#ff6a00; font-size:1.35rem;">
                            MX${{ number_format($var->precio, 0) }}
                        </div>

                        <div class="text-muted small">
                            @if(!is_null($var->stock))
                            Stock: {{ $var->stock }}
                            @else
                            Stock: —
                            @endif
                        </div>
                    </div>

                    <div class="small text-muted mt-2">
                        Agrega al carrito para continuar tu compra.
                    </div>

                    {{-- Botón secundario (opcional) --}}
                    <div class="d-grid mt-3">
                        <button type="button"
                            class="btn btn-outline-dark rounded-pill btnAddToCart"
                            data-variant="{{ $var->id }}">
                            <i class="bi bi-cart-plus me-1"></i> Agregar
                        </button>
                    </div>
                </div>
            </div>

        </div>
        @endforeach
        @endforeach
    </div>
    @endforeach

</div>
@endsection

@push('head')
<style>
    .menu-hover {
        transition: transform .15s ease, box-shadow .15s ease;
    }

    .menu-hover:hover {
        transform: translateY(-2px);
        box-shadow: 0 .75rem 1.5rem rgba(0, 0, 0, .08) !important;
    }
</style>
@endpush

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', () => {
        // Buscador (frontend)
        const search = document.getElementById('searchInput');
        if (search) {
            search.addEventListener('input', () => {
                const q = (search.value || '').trim().toLowerCase();
                document.querySelectorAll('.menu-card').forEach(card => {
                    const name = (card.getAttribute('data-name') || '').toLowerCase();
                    card.style.display = name.includes(q) ? '' : 'none';
                });
            });
        }
    });

    // Agregar al carrito (usa el carrito global para que persista en toda la navegación)
    document.addEventListener('click', async (ev) => {
        const btn = ev.target.closest('.btnAddToCart');
        if (!btn) return;

        const varianteId = btn.getAttribute('data-variant');

        try {
            if (!window.GaterillasCart) {
                alert('Carrito no cargado. Revisa que el script global esté en cliente/partials/nav.blade.php.');
                return;
            }

            await window.GaterillasCart.add(varianteId, 1);

            // Opcional: abrir carrito automáticamente al agregar
            // const cartEl = document.getElementById('cartOffcanvas');
            // (bootstrap.Offcanvas.getInstance(cartEl) || new bootstrap.Offcanvas(cartEl)).show();

        } catch (e) {
            alert(e?.message || 'No se pudo agregar al carrito.');
        }
    });
</script>
@endpush