@extends('layout.main')

@section('titulo')
    Avelos - Pedidos
@endsection

@section('contenido')
    <div class="container py-4 py-lg-5">

        <!-- Hero editorial -->
        <section class="hero-section mb-5 pb-lg-4">
            <div class="row align-items-center g-4 g-lg-5">

                <div class="col-lg-5">
                    <h1 class="font-serif hero-title mb-3">
                        Cocina a la parrilla, lista cuando llegues.
                    </h1>

                    <p class="hero-desc mb-4">
                        Hamburguesas al carbón, ensaladas frescas y especialidades preparadas al momento. Ordena en línea y
                        recoge en sucursal o recíbelo a domicilio.
                    </p>

                    <div class="d-flex flex-column align-items-start gap-3">
                        <a href="#menu-pedidos" class="btn btn-avelos-primary px-4 py-2">
                            Ordenar ahora
                        </a>
                    </div>
                </div>

                <div class="col-lg-7">
                    <div class="hero-card position-relative overflow-hidden">
                        <img src="https://images.unsplash.com/photo-1550547660-d9450f859349?auto=format&fit=crop&w=1400&q=80"
                            alt="Hamburguesa artesanal a la parrilla de Restaurante Avelos"
                            class="img-fluid w-100 h-100 object-fit-cover">
                    </div>
                </div>

            </div>
        </section>

        <!-- Encabezado -->
        <header id="menu-pedidos" class="header-section mb-4 pt-2">
            <h2 class="main-title font-serif mb-3">Ordena en línea</h2>

            <!-- Filtros de Categorias -->
            <div class="category-filters d-flex flex-nowrap flex-md-wrap overflow-auto gap-2 pb-2">
                <button type="button" class="btn btn-filter active text-nowrap">Todos</button>
                @foreach ($categorias as $categoria)
                    <button type="button" class="btn btn-filter text-nowrap">{{ $categoria->nombrecategoria }}</button>
                @endforeach
            </div>
        </header>

        <!-- Catalogo  -->
        <div class="row g-4 align-items-start">

            <!-- Columna Catalogo -->
            <main class="col-lg-8">
                <div class="row g-4">

                    @foreach ($productos as $item)
                        <div class="col-md-6">
                            <article class="card-dish d-flex flex-column h-100" data-product-card
                                data-product-id="{{ $item->id }}" data-product-name="{{ $item->nombre }}"
                                data-product-description="{{ $item->descripcion }}"
                                data-product-price="{{ $item->precio }}">

                                <div class="dish-media position-relative overflow-hidden mb-3">
                                    <span class="badge-local visually-hidden">{{ $item->categoria->nombrecategoria }}</span>
                                    <img src="/imagenes/{{ $item->imagen }}" alt="{{ $item->nombre }}"
                                        class="img-fluid w-100 h-100 object-fit-cover">
                                </div>

                                <div class="dish-body d-flex flex-column flex-grow-1">
                                    <div class="d-flex justify-content-between align-items-baseline gap-2 mb-2">
                                        <h3 class="dish-name mb-0">{{ $item->nombre }}</h3>
                                        <span class="dish-price text-nowrap price-tabular" data-dish-price>
                                            ${{ number_format($item->precio, 2) }} MXN
                                        </span>
                                    </div>

                                    <p class="dish-text flex-grow-1 mb-3">
                                        {{ $item->descripcion }}
                                    </p>

                                    @if ($item->extras->isNotEmpty())
                                        <div class="d-flex flex-wrap gap-2 mb-3" data-product-extras-list>
                                            @foreach ($item->extras as $extra)
                                                <input type="checkbox" class="btn-check"
                                                    id="extra-{{ $item->id }}-{{ $extra->id }}" data-extra-checkbox
                                                    data-extra-id="{{ $extra->id }}"
                                                    data-extra-name="{{ $extra->nombre }}"
                                                    data-extra-price="{{ (float) $extra->precio }}" autocomplete="off">
                                                <label class="btn btn-extra-chip"
                                                    for="extra-{{ $item->id }}-{{ $extra->id }}">
                                                    + {{ $extra->nombre }} (+${{ number_format($extra->precio, 2) }})
                                                </label>
                                            @endforeach
                                        </div>
                                    @endif

                                    <div class="dish-actions d-flex gap-2 align-items-center pt-1">
                                        <div
                                            class="quantity-control d-flex align-items-center justify-content-between px-2 py-1">
                                            <button type="button" class="qty-btn" data-quantity-action="decrease"
                                                aria-label="Disminuir cantidad">−</button>
                                            <span class="qty-val fw-semibold px-2 price-tabular" aria-live="polite">1</span>
                                            <button type="button" class="qty-btn" data-quantity-action="increase"
                                                aria-label="Aumentar cantidad">+</button>
                                        </div>
                                        <button type="button"
                                            class="btn btn-add flex-grow-1 d-flex align-items-center justify-content-center"
                                            data-add-to-order>
                                            Añadir
                                        </button>
                                    </div>
                                </div>
                            </article>
                        </div>
                    @endforeach

                </div>
            </main>

            <!-- Columna derecha: resumen de Pedido -->
            <aside class="col-lg-4">
                <div class="order-summary-card p-4 sticky-top">

                    <div class="d-flex justify-content-between align-items-baseline mb-3 pb-3 order-divider">
                        <h2 class="h4 font-serif mb-0">Tu Pedido</h2>
                        <span class="order-count price-tabular" data-cart-count aria-live="polite">0 artículos</span>
                    </div>

                    <div class="delivery-toggle mb-4" role="group" aria-label="Tipo de entrega">
                        <input type="radio" class="btn-check" name="tipo_entrega" id="entrega-buscar" value="buscar"
                            checked autocomplete="off">
                        <label class="btn btn-delivery" for="entrega-buscar">Recoger en sucursal</label>

                        <input type="radio" class="btn-check" name="tipo_entrega" id="entrega-llevar" value="llevar"
                            data-bs-toggle="modal" data-bs-target="#exampleModal" autocomplete="off">
                        <label class="btn btn-delivery" for="entrega-llevar">A domicilio</label>
                    </div>

                    <div class="order-items-list mb-3" data-order-items aria-live="polite">
                        <p class="order-empty-state mb-0" data-empty-cart>
                            Selecciona platillos del menú para comenzar tu pedido.
                        </p>
                    </div>

                    <div class="mb-4">
                        <button type="button" class="btn-note-toggle p-0 mb-2" data-bs-toggle="collapse"
                            data-bs-target="#notaCocinaCollapse" aria-expanded="false"
                            aria-controls="notaCocinaCollapse">
                            + Agregar nota para la cocina
                        </button>
                        <div class="collapse" id="notaCocinaCollapse">
                            <div class="eco-callout pt-1">
                                <textarea id="review" name="review" rows="3" class="form-control avelos-textarea"
                                    placeholder="Sin cebolla, salsa aparte, punto de cocción..."></textarea>
                            </div>
                        </div>
                    </div>

                    <div class="d-flex justify-content-between align-items-baseline pt-3 mb-4 order-divider-top">
                        <span class="fw-semibold">Total</span>
                        <span class="total-amount font-serif fw-bold price-tabular" data-total>$0.00 MXN</span>
                    </div>

                    <button type="button"
                        class="btn btn-confirm w-100 py-3 fw-semibold d-flex align-items-center justify-content-center">
                        Confirmar pedido
                    </button>
                </div>
            </aside>

        </div>
    </div>

    <!-- Modal -->
    <div class="modal fade" id="exampleModal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1"
        aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content avelos-modal">
                <div class="modal-header border-0 pb-0">
                    <h1 class="modal-title font-serif fs-4" id="exampleModalLabel">Datos de entrega</h1>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
                </div>
                <div class="modal-body pt-3">
                    <div class="mb-3">
                        <label for="nombre" class="form-label fw-medium">Nombre completo</label>
                        <input type="text" class="form-control avelos-input" id="nombre"
                            placeholder="Ej. Carlos Pérez">
                    </div>
                    <div class="mb-3">
                        <label for="direccion" class="form-label fw-medium">Dirección</label>
                        <input type="text" class="form-control avelos-input" id="direccion"
                            placeholder="Calle, número y colonia">
                    </div>
                    <div class="mb-2">
                        <label for="referencia" class="form-label fw-medium">Referencia del domicilio</label>
                        <textarea class="form-control avelos-input" id="referencia" rows="3"
                            placeholder="Color de fachada, entre qué calles o algún punto de referencia"></textarea>
                    </div>
                </div>
                <div class="modal-footer border-0 pt-0">
                    <button type="button" class="btn btn-avelos-primary w-100 py-2" data-bs-dismiss="modal">
                        Guardar dirección
                    </button>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    @vite('resources/js/pedidos.js')
@endpush
