@extends('layout.main')

@section('titulo')
    Avelos - Pedidos
@endsection

@section('contenido')
    <div class="container py-4 py-lg-5">

        <section class="hero-section mb-5 pb-lg-4">
            <div class="row align-items-center g-5">

                <div class="col-lg-7">
                    <h1 class="font-serif hero-title mb-4">Restaurante Avelos</h1>

                    <p class="hero-desc text-muted mb-4 pb-2">
                        ¡Bienvenido a Avelos! aqui ira una pequenia descripcion del restaurante
                    </p>
                </div>

                <div class="col-lg-3">
                    <div class="hero-card position-relative overflow-hidden rounded-4 shadow-sm">
                        <img src="https://images.unsplash.com/photo-1540420773420-3366772f4999?auto=format&fit=crop&w=1200&q=80"
                            alt="Alcachofas bretonas al vapor" class="img-fluid w-100 object-fit-cover">
                    </div>
                </div>

            </div>
        </section>


        <!-- Encabezado Principal -->
        <header class="header-section mb-4">
            <span class="sub-header text-uppercase d-block mb-2">Nuestro Menú</span>
            <h1 class="main-title font-serif mb-3">Menú & Pedidos en Línea</h1>

            <!-- Filtros de Categorías -->
            <div class="category-filters d-flex flex-wrap gap-2 pt-2">
                <button type="button" class="btn btn-filter active">Todos</button>
                @foreach ($categorias as $categoria)
                    <button type="button" class="btn btn-filter">{{ $categoria->nombrecategoria }}</button>
                @endforeach
            </div>
        </header>

        <!-- Contenido: Lista de Productos y Panel de Pedido -->
        <div class="row g-4 align-items-start">

            <!-- Columna Catálogo (2 columnas de cards) -->
            <main class="col-lg-8">
                <div class="row g-4">

                    <!-- Producto dinámicos -->
                    @foreach ($productos as $item)
                        <div class="col-md-6">
                            <article class="card-dish d-flex flex-column h-100" data-product-card
                                data-product-id="{{ $item->id }}" data-product-name="{{ $item->nombre }}"
                                data-product-description="{{ $item->descripcion }}" data-product-price="{{ $item->precio }}">
                                <div class="dish-media position-relative rounded-4 overflow-hidden mb-3">
                                    <span
                                        class="badge-local position-absolute">{{ $item->categoria->nombrecategoria }}</span>
                                    <img src="/imagenes/{{ $item->imagen }}" alt="{{ $item->nombre }}"
                                        class="img-fluid w-100 object-fit-cover">
                                </div>
                                <div class="d-flex justify-content-between align-items-baseline mb-2">
                                    <h2 class="dish-name h6 fw-semibold mb-0 pe-2">{{ $item->nombre }}</h2>
                                    <span class="dish-price fw-bold text-nowrap" data-dish-price>${{ number_format($item->precio, 2) }}
                                        MXN</span>
                                </div>
                                <p class="dish-text text-muted small flex-grow-1 mb-3">
                                    {{ $item->descripcion }}
                                </p>
                                @if ($item->extras->isNotEmpty())
                                    <div class="d-flex flex-wrap gap-2 mb-3" data-product-extras-list>
                                        @foreach ($item->extras as $extra)
                                            <input type="checkbox" class="btn-check"
                                                id="extra-{{ $item->id }}-{{ $extra->id }}"
                                                data-extra-checkbox
                                                data-extra-id="{{ $extra->id }}"
                                                data-extra-name="{{ $extra->nombre }}"
                                                data-extra-price="{{ (float) $extra->precio }}"
                                                autocomplete="off">
                                            <label class="btn btn-sm btn-outline-secondary rounded-pill"
                                                for="extra-{{ $item->id }}-{{ $extra->id }}">
                                                + {{ $extra->nombre }} (+${{ number_format($extra->precio, 2) }})
                                            </label>
                                        @endforeach
                                    </div>
                                @endif
                                <div class="dish-actions d-flex gap-2 align-items-center">
                                    <div
                                        class="quantity-control d-flex align-items-center justify-content-between rounded-pill px-3 py-1">
                                        <button type="button" class="qty-btn" data-quantity-action="decrease"
                                            aria-label="Disminuir">-</button>
                                        <span class="qty-val fw-medium px-2" aria-live="polite">1</span>
                                        <button type="button" class="qty-btn" data-quantity-action="increase"
                                            aria-label="Aumentar">+</button>
                                    </div>
                                    <button type="button"
                                        class="btn btn-add rounded-pill flex-grow-1 d-flex align-items-center justify-content-center gap-2"
                                        data-add-to-order>
                                        <i class="bi bi-cart-plus"></i> Añadir
                                    </button>
                                </div>
                            </article>
                        </div>
                    @endforeach
                </div>
            </main>

            <!-- Columna Lateral: Resumen de Pedido -->
            <aside class="col-lg-4">
                <div class="order-summary-card p-4 rounded-4 shadow-xs sticky-top">

                    <!-- Encabezado del carrito -->
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <h2 class="h5 mb-0 fw-semibold d-flex align-items-center gap-2">
                            <i class="bi bi-basket"></i> Tu Pedido
                        </h2>
                        <span class="text-muted small" data-cart-count aria-live="polite">0 artículos</span>
                    </div>

                    <!-- Lista de Items en el carrito -->
                    <div class="order-items-list mb-4" data-order-items aria-live="polite">
                        <p class="text-muted small mb-0" data-empty-cart>Tu pedido está vacío.</p>
                    </div>

                    <!-- Banner Eco Compostable -->
                    <div class="eco-callout p-3 rounded-3 mb-4 d-flex align-items-start">
                        <textarea id="review" name="review" rows="4" cols="50" placeholder="Escriba algo extra a su pedido"></textarea>
                    </div>

                    <!--Marcador para saber si lo viene a buscar o se le llevara-->
                    <div class="d-flex justify-content-between mb-4">
                        <input type= "radio" name="tipo_entrega" value="buscar" checked> <label for="">Para pasar a
                            buscar</label>
                        <input type= "radio" name="tipo_entrega" value="llevar" data-bs-toggle="modal"
                            data-bs-target="#exampleModal"> <label for="">Para llevar</label>
                    </div>

                    <!-- Total Final -->
                    <div class="d-flex justify-content-between align-items-baseline mb-4">
                        <span class="fw-bold fs-6">Total</span>
                        <span class="total-amount font-serif fw-bold" data-total>$0.00 MXN</span>
                    </div>

                    <!-- Botón de Confirmación -->
                    <button type="button"
                        class="btn btn-confirm w-100 rounded-pill py-3 fw-semibold mb-3 d-flex align-items-center justify-content-center gap-2">
                        Confirmar Pedido <i class="bi bi-arrow-right"></i>
                    </button>
                </div>
            </aside>
        </div>
    </div>


    <!-- Modal -->
    <div class="modal fade" id="exampleModal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1"
        aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h1 class="modal-title fs-5" id="exampleModalLabel">Rellene sus datos</h1>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="nombre" class="form-label">Nombre</label>
                        <input type="text" class="form-control" id="nombre" placeholder="Ingrese su nombre">
                    </div>
                    <div class="mb-3">
                        <label for="direccion" class="form-label">Dirección</label>
                        <input type="text" class="form-control" id="direccion" placeholder="Ingrese su dirección">
                    </div>
                    <div class="mb-3">
                        <label for="referencia" class="form-label">Referencia de la casa</label>
                        <textarea class="form-control" id="referencia" rows="3"
                            placeholder="Ingrese una referencia de su casa para poder ubircarlo"></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-primary" data-bs-dismiss="modal">Guardar direccion</button>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    @vite('resources/js/pedidos.js')
@endpush
