<!doctype html>
<html lang="es">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Admin') • Gaterillas</title>

    {{-- Bootstrap + Icons --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    @stack('scripts')

    @stack('head')
</head>

<body class="bg-light">

    {{-- Topbar --}}
    @include('administrador.partials.topbar')

    <div class="container-fluid">
        <div class="row g-0">

            {{-- Sidebar (desktop) --}}
            <aside class="col-lg-2 d-none d-lg-block bg-white border-end" style="min-height: calc(100vh - 72px);">
                @include('administrador.partials.sidebar', ['mode' => 'desktop'])
            </aside>

            {{-- Content --}}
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

    {{-- Sidebar offcanvas (mobile/tablet) --}}
    <div class="offcanvas offcanvas-start" tabindex="-1" id="adminSidebar" aria-labelledby="adminSidebarLabel">
        <div class="offcanvas-header border-bottom">
            <h5 class="offcanvas-title" id="adminSidebarLabel" style="font-weight:900;">
                <img src="{{ asset('img/logo.png') }}" onerror="this.style.display='none'" class="me-2" style="width:28px;height:28px;border-radius:999px;">
                Panel Admin
            </h5>
            <button type="button" class="btn-close" data-bs-dismiss="offcanvas"></button>
        </div>
        <div class="offcanvas-body p-0">
            @include('administrador.partials.sidebar', ['mode' => 'mobile'])
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    {{-- Chart.js para gráficas --}}
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>

    @stack('scripts')
</body>

</html>