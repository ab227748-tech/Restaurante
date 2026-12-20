@extends('layout.adminmain')

@section('titulo')
    Administracion
@endsection

@section('contenido')
    <div class="container py-4 py-lg-5">

        <!-- Encabezado de Gestión -->
        <header class="mb-5">
            <div class="d-flex align-items-center gap-2 mb-2">
                <span class="sub-header text-uppercase">Cosecha de hoy &amp; cocina</span>
                <span class="dot-lime"></span>
                <span class="season-label">Temporada Primavera 2025</span>
            </div>

            <div class="row align-items-end justify-content-between g-4">
                <div class="col-lg-7">
                    <h1 class="main-title font-serif mb-3">Gestión del Menú &amp;<br>Pedidos</h1>
                    <p class="header-desc text-muted mb-0">
                        Control botánico de insumos, disponibilidad en tiempo real para salón y pedidos en línea con
                        sincronización de productores locales.
                    </p>
                </div>
            </div>
        </header>

        <!-- Tarjetas de KPI / Estadísticas -->
        <section class="kpi-section mb-5">
            <div class="row g-4">

                <!-- KPI 1: Pedidos del día -->
                <div class="col-md-6 col-lg-4">
                    <div class="kpi-card p-4 rounded-5 h-100 d-flex flex-column justify-content-between">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <span class="kpi-label text-uppercase fw-semibold">Pedidos del día</span>
                            <div class="kpi-icon-circle icon-soft-green">
                                <i class="bi bi-cup-hot"></i>
                            </div>
                        </div>
                        <div>
                            <div class="kpi-value font-serif mb-1">{{ $numeroPedidos }}</div>
                            <div class="kpi-sub small text-muted">
                                <strong class="text-dark">Vendidos el dia de hoy</strong>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- KPI 2: Ventas totales (Destacado) -->
                <div class="col-md-6 col-lg-4">
                    <div class="kpi-card kpi-card-highlight p-4 rounded-5 h-100 d-flex flex-column justify-content-between">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <span class="kpi-label text-uppercase fw-semibold text-dark">Ventas totales</span>
                            <div class="kpi-icon-circle icon-dark-green">
                                <i class="bi bi-cash-stack"></i>
                            </div>
                        </div>
                        <div>
                            <div class="kpi-value font-serif mb-1">${{ number_format($totalVenta, 2) }} mxn</div>
                            <div class="kpi-sub small text-muted">
                                Ganacias del dia de hoy
                            </div>
                        </div>
                    </div>
                </div>

                <!-- KPI 3: Productos activos -->
                <div class="col-md-6 col-lg-4">
                    <div class="kpi-card p-4 rounded-5 h-100 d-flex flex-column justify-content-between">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <span class="kpi-label text-uppercase fw-semibold">Productos activos</span>
                            <div class="kpi-icon-circle icon-light">
                                <!-- Icono de hoja SVG -->
                                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" fill="none"
                                    stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"
                                    viewBox="0 0 24 24">
                                    <path
                                        d="M11 20A7 7 0 0 1 9.8 6.1C15.5 5 17 4.48 19 2c1 2 2 4.18 2 8 0 5.5-4.78 10-10 10Z" />
                                    <path d="M2 21c0-3 1.85-5.36 5.08-6C9.5 14.52 12 13 13 12" />
                                </svg>
                            </div>
                        </div>
                        <div>
                            <div class="kpi-value font-serif mb-1">{{ $productosActivos }} <span
                                    class="fw-normal text-muted">/</span> {{ $cantidadProductos }}</div>
                            <div class="kpi-sub small text-muted d-flex align-items-center gap-2">
                                @if ($productosInactivos != 0)
                                    <span class="status-dot-lime"></span> {{ $productosInactivos }} productos marcados como
                                    no disponible
                                @endif
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </section>

    </div>
@endsection
