@extends('layout.adminmain')

@section('titulo')
    Categorias
@endsection

@section('contenido')
    <div class="container py-4 py-lg-5">

        <!-- Sección Gestión de Categorías -->
        <section class="inventory-section">

            <!-- Encabezado y Filtros -->
            <div
                class="d-flex flex-column flex-lg-row justify-content-between align-items-lg-center gap-4 pb-4 mb-4 border-bottom-soft">
                <div>
                    <h2 class="section-title font-serif mb-2">Categorías del Menú</h2>
                    <p class="header-desc text-muted mb-0">Organiza las secciones en las que se agrupan tus productos</p>
                </div>

                <div class="category-filters d-flex flex-wrap gap-2">
                    <button type="button" class="btn btn-filter active" data-estado-filter="todas">
                        Todas ({{ $categorias->count() }})
                    </button>
                    <button type="button" class="btn btn-filter" data-estado-filter="activas">
                        Activas ({{ $categorias->where('estado', true)->count() }})
                    </button>
                    <button type="button" class="btn btn-filter" data-estado-filter="inactivas">
                        Inactivas ({{ $categorias->where('estado', false)->count() }})
                    </button>
                </div>
            </div>

            <!-- Contenedor de Tabla Redondeada -->
            <div class="inventory-card overflow-hidden">
                <div class="d-flex justify-content-end p-4">
                    <button type="button"
                        class="btn btn-lime rounded-pill px-4 py-3 fw-semibold d-inline-flex align-items-center gap-2"
                        data-bs-toggle="modal" data-bs-target="#agregarcategoria">
                        <i class="bi bi-plus-lg"></i> Agregar Nueva Categoría
                    </button>
                </div>

                <div class="table-responsive">
                    <table class="table inventory-table align-middle mb-0">
                        <thead>
                            <tr>
                                <th scope="col" class="ps-4">Categoría</th>
                                <th scope="col" class="pe-4">Estado</th>
                                <th scope="col" class="pe-4 text-end">Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($categorias as $item)
                                <tr data-estado="{{ $item->estado ? 'activas' : 'inactivas' }}">
                                    <td class="ps-4 py-3">
                                        <h3 class="h6 fw-bold mb-0 text-dark">{{ $item->nombrecategoria }}</h3>
                                    </td>
                                    <td class="pe-4">
                                        <span class="status-pill {{ $item->estado ? 'status-available' : 'text-muted' }}">
                                            <span class="status-dot"></span>
                                            {{ $item->estado ? 'Activa' : 'Inactiva' }}
                                        </span>
                                    </td>
                                    <td class="pe-4 text-end">
                                        <div class="d-inline-flex align-items-center justify-content-end gap-2">
                                            <button type="button"
                                                class="btn btn-action-square btn-action-edit d-inline-flex align-items-center justify-content-center p-0"
                                                data-bs-toggle="modal" data-bs-target="#editarcategoria"
                                                data-id="{{ $item->id }}"
                                                data-nombrecategoria="{{ $item->nombrecategoria }}" title="Editar Categoría"
                                                aria-label="Editar {{ $item->nombrecategoria }}">
                                                <i class="bi bi-pencil"></i>
                                            </button>

                                            <form action="{{ route('admin.categorias.estado', $item->id) }}"
                                                method="POST">
                                                @csrf
                                                @method('PUT')
                                                <button type="submit"
                                                    class="btn btn-action-square btn-action-edit d-inline-flex align-items-center justify-content-center p-0"
                                                    title="{{ $item->estado ? 'Desactivar categoría' : 'Activar categoría' }}"
                                                    aria-label="{{ $item->estado ? 'Desactivar' : 'Activar' }} {{ $item->nombrecategoria }}">
                                                    @if ($item->estado)
                                                        <i class="bi bi-eye"></i>
                                                    @else
                                                        <i class="bi bi-eye-slash"></i>
                                                    @endif
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="3" class="text-center text-muted py-4">
                                        Aún no hay categorías registradas.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <!-- Pie de Tabla -->
                <div
                    class="inventory-footer d-flex flex-column flex-sm-row justify-content-between align-items-center gap-3 px-4 py-3">
                    <span class="text-muted small">
                        Mostrando {{ $categorias->count() }}
                        {{ $categorias->count() === 1 ? 'categoría' : 'categorías' }}
                    </span>
                </div>
            </div>
        </section>

    </div>

    <!-- Modal Crear Categoría -->
    <div class="modal fade" id="agregarcategoria" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1"
        aria-labelledby="agregarCategoriaLabel" aria-hidden="true">
        <form action="{{ route('admin.categorias.store') }}" method="POST">
            @csrf
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-header">
                        <h1 class="modal-title fs-5" id="agregarCategoriaLabel">Crear Categoría</h1>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-3">
                            <label for="nombrecategoria" class="form-label">Nombre de la categoría</label>
                            <input type="text" class="form-control" name="nombrecategoria" id="nombrecategoria"
                                placeholder="Ej. Entradas, Platos Fuertes, Bebidas" required minlength="3" maxlength="255">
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

    <!-- Modal Editar Categoría -->
    <div class="modal fade" id="editarcategoria" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1"
        aria-labelledby="editarCategoriaLabel" aria-hidden="true">
        <form id="editarCategoriaForm" method="POST">
            @csrf
            @method('PUT')
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-header">
                        <h1 class="modal-title fs-5" id="editarCategoriaLabel">Editar Categoría</h1>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-3">
                            <label for="editar-nombrecategoria" class="form-label">Nombre de la categoría</label>
                            <input type="text" class="form-control" name="nombrecategoria"
                                id="editar-nombrecategoria" placeholder="Ingrese el nombre de la categoría" required
                                minlength="3" maxlength="255">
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
    @vite('resources/js/categorias.js')
@endpush
