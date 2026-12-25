@extends('layout.adminmain')

@section('titulo')
    Productos
@endsection

@section('contenido')
    <div class="container py-4 py-lg-5">

        <!-- Sección Inventario de Platos -->
        <section class="inventory-section">

            <!-- Encabezado y Filtros -->
            <div
                class="d-flex flex-column flex-lg-row justify-content-between align-items-lg-center gap-4 pb-4 mb-4 border-bottom-soft">
                <div>
                    <h2 class="section-title font-serif mb-2">Inventario de Platos de<br>Temporada</h2>
                    <p class="header-desc text-muted mb-0">Disponibilidad en vivo de cocina y carta de vinos ecológicos</p>
                </div>

                <div class="category-filters d-flex flex-wrap gap-2">
                    <button type="button" class="btn btn-filter active">Todos (32)</button>
                    @foreach ($categorias as $item)
                        <button type="button" class="btn btn-filter">{{ $item->nombrecategoria }}</button>
                    @endforeach
                </div>
            </div>

            <!-- Contenedor de Tabla Redondeada -->
            <div class="inventory-card overflow-hidden">
                <div class="d-flex justify-content-end p-4">
                    <button type="button"
                        class="btn btn-lime rounded-pill px-4 py-3 fw-semibold d-inline-flex align-items-center gap-2"
                        data-bs-toggle="modal" data-bs-target="#agregarproducto">
                        <i class="bi bi-plus-lg"></i> Agregar Nuevo Producto
                    </button>
                </div>
                <div class="table-responsive">
                    <table class="table inventory-table align-middle mb-0">
                        <thead>
                            <tr>
                                <th scope="col" class="ps-4">Producto </th>
                                <th scope="col">Categoría</th>
                                <th scope="col">Precio</th>
                                <th scope="col" class="pe-4 text-center">Vista principal</th>
                                <th scope="col" class="pe-4">Disponibilidad</th>
                                <th scope="col" class="pe-4 text-center">Acciones</th>
                            </tr>
                        </thead>
                        <tbody>

                            @foreach ($productos as $item)
                                <!-- Fila dinamicas-->
                                <tr>
                                    <td class="ps-4 py-3">
                                        <div class="d-flex align-items-center gap-3">
                                            <div class="avatar-dish position-relative">
                                                <img src="/imagenes/{{ $item->imagen }}" alt="Risotto de Setas Silvestres">
                                            </div>
                                            <div class="dish-info">
                                                <h3 class="h6 fw-bold mb-1 text-dark">{{ $item->nombre }}</h3>
                                                <p class="text-muted small mb-0 text-truncate dish-subtitle">
                                                    {{ $item->descripcion }}
                                                </p>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="text-muted">{{ $item->categoria->nombrecategoria }}</td>
                                    <td class="fw-bold fs-6 text-dark">{{ number_format($item->precio, 2) }}</td>
                                    <td class="pe-4 text-center">
                                        <span class="status-pill status-available">
                                            @if ($item->vistaprincipal == 'si')
                                                Si
                                            @else
                                                No
                                            @endif
                                        </span>

                                    </td>
                                    <td class="pe-4">
                                        <span class="status-pill {{ $item->activo ? 'status-available' : 'text-muted' }}">
                                            <span class="status-dot"></span>
                                            {{ $item->activo ? 'Activa' : 'Inactiva' }}
                                        </span>
                                    </td>
                                    <td>
                                        <div class="d-inline-flex align-items-center justify-content-end gap-2">

                                            <button type="button"
                                                class="btn btn-action-square btn-action-edit d-inline-flex align-items-center justify-content-center p-0"
                                                data-bs-toggle="modal" data-bs-target="#editarproducto"
                                                data-id="{{ $item->id }}" data-nombre="{{ $item->nombre }}"
                                                data-descripcion="{{ $item->descripcion }}"
                                                data-categoriaid="{{ $item->categoriaid }}"
                                                data-precio="{{ $item->precio }}"
                                                data-vistaprincipal="{{ $item->vistaprincipal }}" title="Editar Producto"
                                                aria-label="Editar {{ $item->nombre }}">
                                                <i class="bi bi-pencil"></i>
                                            </button>

                                            <form action="{{ route('admin.productos.disponibilidad', $item->id) }}"
                                                method="POST">
                                                @csrf
                                                @method('PUT')
                                                <button type="submit"
                                                    class="btn btn-action-square btn-action-edit d-inline-flex align-items-center justify-content-center p-0"
                                                    title="{{ $item->activo ? 'Desactivar disponibilidad' : 'Activar disponibilidad' }}">
                                                    @if ($item->activo)
                                                        <i class="bi bi-eye"></i>
                                                    @else
                                                        <i class="bi bi-eye-slash"></i>
                                                    @endif
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach

                        </tbody>
                    </table>
                </div>

                <!-- Pie de Tabla / Paginación -->
                <div
                    class="inventory-footer d-flex flex-column flex-sm-row justify-content-between align-items-center gap-3 px-4 py-3">
                    <span class="text-muted small">Mostrando 4 de 32 preparaciones</span>

                    <nav aria-label="Paginación de inventario">
                        <ul class="pagination-custom list-unstyled d-flex align-items-center gap-2 mb-0">
                            <li><a href="#" class="page-btn page-nav">Anterior</a></li>
                            <li><a href="#" class="page-btn page-num active">1</a></li>
                            <li><a href="#" class="page-btn page-num">2</a></li>
                            <li><a href="#" class="page-btn page-nav">Siguiente</a></li>
                        </ul>
                    </nav>
                </div>

            </div>
        </section>

    </div>

    <!--Modal Crear Producto-->
    <div class="modal fade" id="agregarproducto" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1"
        aria-labelledby="staticBackdropLabel" aria-hidden="true">
        <form action="/administrador/productos" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h1 class="modal-title fs-5" id="staticBackdropLabel">Crear Producto</h1>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-3">
                            <label for="nombre" class="form-label">Nombre del producto</label>
                            <input type="text" class="form-control" name="nombre" id="nombre"
                                placeholder="Ingrese su nombre" required minlength="4">
                        </div>

                        <div class="mb-3">
                            <label for="descripcion" class="form-label">Descripcion del producto</label>
                            <textarea class="form-control" name="descripcion" id="descripcion" rows="3"
                                placeholder="Describe tu producto" required minlength="10"></textarea>
                        </div>

                        <div class="mb-3">
                            <label for="precio" class="form-label">Precio del producto</label>
                            <input type="number" class="form-control" name="precio" id="precio"
                                placeholder="Precio del producto en pesos mexicanos" required>
                        </div>

                        <div class="mb-3">
                            <label for="categoriaid" class="form-label">Categoria del producto</label>
                            <select class="form-select" id="categoriaid" name="categoriaid" required>
                                <option value="" selected disabled>Selecciona una categoría</option>
                                @foreach ($categorias as $categoria)
                                    <option value="{{ $categoria->id }}">{{ $categoria->nombrecategoria }}</option>
                                @endforeach
                            </select>
                        </div>

                        @if ($extras->isNotEmpty())
                            {
                            <div class="mb-3">
                                <label class="form-label">Extras disponibles</label>
                                @foreach ($extras as $extra)
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" name="extras[]"
                                            value="{{ $extra->id }}" id="extra-{{ $extra->id }}">
                                        <label class="form-check-label" for="extra-{{ $extra->id }}">
                                            {{ $extra->nombre }} (+${{ number_format($extra->precio, 2) }})
                                        </label>
                                    </div>
                                @endforeach
                            </div>
                            }
                        @endif

                        <div class="mb-3">
                            <label for="imagen" class="form-label">Imagen del producto</label>
                            <input type="file" class="form-control" id="imagen" name="imagen" accept="image/*">
                        </div>

                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
                        <button type="submit" class="btn btn-primary">Guardar</button>
                    </div>
                </div>
            </div>
        </form>
    </div>

    <!--Modal Editar Producto-->
    <div class="modal fade" id="editarproducto" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1"
        aria-labelledby="staticBackdropLabel" aria-hidden="true">
        <form id="editarProductoForm" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h1 class="modal-title fs-5" id="staticBackdropLabel">Editar producto</h1>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-3">
                            <label for="editar-nombre" class="form-label">Nombre del producto</label>
                            <input type="text" class="form-control" name="nombre" id="editar-nombre"
                                placeholder="Ingrese su nombre" required minlength="4">
                        </div>

                        <div class="mb-3">
                            <label for="editar-descripcion" class="form-label">Descripcion del producto</label>
                            <textarea class="form-control" name="descripcion" id="editar-descripcion" rows="3"
                                placeholder="Describe tu producto" required minlength="10"></textarea>
                        </div>

                        <div class="mb-3">
                            <label for="editar-precio" class="form-label">Precio del producto</label>
                            <input type="number" class="form-control" name="precio" id="editar-precio"
                                placeholder="Precio del producto en pesos mexicanos" required>
                        </div>

                        <div class="mb-3">
                            <label for="editar-categoriaid" class="form-label">Categoria del producto</label>
                            <select class="form-select" id="editar-categoriaid" name="categoriaid" required>
                                <option value="" selected disabled>Selecciona una categoría</option>
                                @foreach ($categorias as $categoria)
                                    <option value="{{ $categoria->id }}">{{ $categoria->nombrecategoria }}</option>
                                @endforeach
                            </select>
                        </div>

                        @if ($extras->isNotEmpty())
                            {
                            <div class="mb-3">
                                <label class="form-label">Extras disponibles</label>
                                @foreach ($extras as $extra)
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" name="extras[]"
                                            value="{{ $extra->id }}" id="extra-{{ $extra->id }}">
                                        <label class="form-check-label" for="extra-{{ $extra->id }}">
                                            {{ $extra->nombre }} (+${{ number_format($extra->precio, 2) }})
                                        </label>
                                    </div>
                                @endforeach
                            </div>
                            }
                        @endif

                        <div class="mb-3">
                            <label for="editar-vistaprincipal" class="form-label">Mostrar en recomendacion pagina
                                principal</label>
                            <select class="form-select" id="editar-vistaprincipal" name="vistaprincipal" required>
                                <option value="" selected disabled>Selecciona si quieres mostrarlo....</option>
                                <option value="si">Si</option>
                                <option value="no">No</option>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label for="editar-imagen" class="form-label">Cambiar imagen (opcional)</label>
                            <input type="file" class="form-control" name="imagen" id="editar-imagen"
                                accept="image/*">
                        </div>

                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
                        <button type="submit" class="btn btn-primary">Guardar</button>
                    </div>
                </div>
            </div>
        </form>
    </div>
@endsection

@push('js')
    @vite('resources/js/productos.js')
@endpush
