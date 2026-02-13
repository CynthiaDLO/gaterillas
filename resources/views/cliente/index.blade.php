@extends('cliente.layouts.cliente')

@section('title', 'Inicio')

@section('content')
{{-- HERO (tipo slider) --}}
{{-- HERO (Slider Bootstrap) --}}
<section class="position-relative">
    <div id="heroCarousel" class="carousel slide" data-bs-ride="carousel" data-bs-interval="2000">
        {{-- Indicadores (puntitos) --}}
        <div class="carousel-indicators">
            <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="0" class="active"></button>
            <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="1"></button>
            <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="2"></button>
        </div>

        <div class="carousel-inner">
            {{-- Slide 1 --}}
            <div class="carousel-item active">
                <div class="w-100" style="
                    min-height: 520px;
                    background-image:
                      linear-gradient(rgba(0,0,0,.30), rgba(0,0,0,.30)),
                      url('{{ asset('img/slider1.jpg') }}');
                    background-size: cover;
                    background-position: center;
                ">
                    <div class="container h-100">
                        <div class="row align-items-center h-100" style="min-height:520px;">
                            <div class="col-lg-7 mx-auto text-center text-white">
                                <h1 class="display-4 text-uppercase" style="font-weight:900;">Promos de Temporada</h1>
                                <p class="lead mb-4">Consulta nuestras ofertas vigentes.</p>
                                <a href="/promos" class="btn btn-danger btn-lg rounded-pill px-4">VER PROMOS</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Slide 2 --}}
            <div class="carousel-item">
                <div class="w-100" style="
                    min-height: 520px;
                    background-image:
                      linear-gradient(rgba(0,0,0,.30), rgba(0,0,0,.30)),
                      url('{{ asset('img/slider2.jpg') }}');
                    background-size: cover;
                    background-position: center;
                ">
                    <div class="container h-100">
                        <div class="row align-items-center h-100" style="min-height:520px;">
                            <div class="col-lg-7 mx-auto text-center text-white">
                                <h2 class="display-5 text-uppercase" style="font-weight:900;">Nuevo Menú</h2>
                                <p class="lead mb-4">Descubre lo más pedido de la casa.</p>
                                <a href="/menu" class="btn btn-danger btn-lg rounded-pill px-4">VER MENÚ</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Slide 3 --}}
            <div class="carousel-item">
                <div class="w-100" style="
                    min-height: 520px;
                    background-image:
                      linear-gradient(rgba(0,0,0,.30), rgba(0,0,0,.30)),
                      url('{{ asset('img/slider3.webp') }}');
                    background-size: cover;
                    background-position: center;
                ">
                    <div class="container h-100">
                        <div class="row align-items-center h-100" style="min-height:520px;">
                            <div class="col-lg-7 mx-auto text-center text-white">
                                <h2 class="display-5 text-uppercase" style="font-weight:900;">Estamos cerca de ti</h2>
                                <p class="lead mb-4">Encuentra tu sucursal más cercana.</p>
                                <a href="/sucursales" class="btn btn-danger btn-lg rounded-pill px-4">SUCURSALES</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Flechas --}}
        <button class="carousel-control-prev" type="button" data-bs-target="#heroCarousel" data-bs-slide="prev">
            <span class="carousel-control-prev-icon"></span>
            <span class="visually-hidden">Anterior</span>
        </button>
        <button class="carousel-control-next" type="button" data-bs-target="#heroCarousel" data-bs-slide="next">
            <span class="carousel-control-next-icon"></span>
            <span class="visually-hidden">Siguiente</span>
        </button>
    </div>
</section>


{{-- TITULO --}}
<section class="py-5 bg-white">
    <div class="container text-center">
        <h2 class="display-6 text-uppercase fw-black" style="font-weight:900;">¡Conoce más de nosotros!</h2>
    </div>
</section>

{{-- 2 TARJETAS GRANDES --}}
<section class="pb-5 bg-white">
    <div class="container">
        <div class="row g-4">
            {{-- Card 1 --}}
            <div class="col-lg-6">
                <div class="card border-0 shadow-sm overflow-hidden" style="border-radius: 22px;">
                    <div class="position-relative">
                        <img src="{{ asset('img/flatra.jpg') }}" class="w-100" alt="Sucursal"
                            style="height: 220px; object-fit: cover;">
                        <a href="/sucursales"
                            class="btn btn-light position-absolute top-0 start-0 m-3 rounded-pill px-4 fw-semibold">
                            CONOCE MÁS
                        </a>
                    </div>
                    <div class="p-4 text-white" style="background:#c51f2a;">
                        <h3 class="text-uppercase fw-black mb-0" style="font-weight:900;">
                            Pide y recoge en sucursal
                        </h3>
                    </div>
                </div>
            </div>

            {{-- Card 2 --}}
            <div class="col-lg-6">
                <div class="card border-0 shadow-sm overflow-hidden" style="border-radius: 22px;">
                    <div class="position-relative">
                        <img src="{{ asset('img/flatra.jpg') }}" class="w-100" alt="Mapa"
                            style="height: 220px; object-fit: cover;">
                        <a href="/sucursales"
                            class="btn btn-light position-absolute top-0 start-0 m-3 rounded-pill px-4 fw-semibold">
                            CONOCE MÁS
                        </a>
                    </div>
                    <div class="p-4 text-white" style="background:#c51f2a;">
                        <h3 class="text-uppercase fw-black mb-0" style="font-weight:900;">
                            ¡Estamos cerca de ti!
                        </h3>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection