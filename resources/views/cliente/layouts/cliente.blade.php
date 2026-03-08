<!DOCTYPE html>
<html lang="es">

<head>
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>@yield('title', 'Gaterillas')</title>

    {{-- Bootstrap Icons + Bootstrap --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" />

    {{-- Montserrat --}}
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@600;700;800;900&display=swap" rel="stylesheet" />

    @stack('head')
</head>

<body style="font-family: 'Montserrat', system-ui, -apple-system, Segoe UI, Roboto, Arial, sans-serif;">

    {{-- ✅ NAV público SIEMPRE (así mantienes el menú de arriba en TODO) --}}
    @include('cliente.partials.nav')

    @php
    $isClienteLogueado = auth()->check() && auth()->user()->hasRole('cliente');
    $esRutaCliente = request()->is('cliente*');
    @endphp

    @if($isClienteLogueado && $esRutaCliente)
    {{-- ✅ Zona cliente: NAV arriba + Sidebar + contenido --}}
    <div class="container-fluid">
        <div class="row g-0">
            <aside class="col-lg-2 d-none d-lg-block bg-white border-end"
                style="min-height: calc(100vh - 72px);">
                @include('cliente.partials.sidebar', ['mode' => 'desktop'])
            </aside>

            <main class="col-12 col-lg-10">
                <div class="p-3 p-lg-4">

                    {{-- Alerts --}}
                    @if(session('ok'))
                    <div class="alert alert-success rounded-4">
                        <i class="bi bi-check-circle me-1"></i> {{ session('ok') }}
                    </div>
                    @endif

                    @if(session('error'))
                    <div class="alert alert-danger rounded-4">
                        <i class="bi bi-exclamation-triangle me-1"></i> {{ session('error') }}
                    </div>
                    @endif

                    @if($errors->any())
                    <div class="alert alert-danger rounded-4">
                        <div class="fw-semibold mb-1">Revisa lo siguiente:</div>
                        <ul class="mb-0">
                            @foreach($errors->all() as $e) <li>{{ $e }}</li> @endforeach
                        </ul>
                    </div>
                    @endif

                    @yield('content')
                </div>
            </main>
        </div>
    </div>

    {{-- Sidebar mobile --}}
    <div class="offcanvas offcanvas-start" tabindex="-1" id="clienteSidebar">
        <div class="offcanvas-header border-bottom">
            <h5 class="offcanvas-title" style="font-weight:900;">Mi cuenta</h5>
            <button type="button" class="btn-close" data-bs-dismiss="offcanvas"></button>
        </div>
        <div class="offcanvas-body p-0">
            @include('cliente.partials.sidebar', ['mode' => 'mobile'])
        </div>
    </div>
    @else
    {{-- ✅ Público normal: solo contenido --}}
    <main>
        @yield('content')
    </main>
    @endif

    @include('cliente.partials.footer')

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')
</body>

</html>