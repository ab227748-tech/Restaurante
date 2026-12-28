@extends('layout.adminmain')

@section('titulo')
    Extras
@endsection

@section('contenido')
    <div class="container py-4 py-lg-5">

        <!-- Sección Gestión de Categorías -->
        <section class="inventory-section">

            <!-- Encabezado y Filtros -->
            <div
                class="d-flex flex-column flex-lg-row justify-content-between align-items-lg-center gap-4 pb-4 mb-4 border-bottom-soft">
                <div>
                    <h2 class="section-title font-serif mb-2">Extras del Menú</h2>
                    <p class="header-desc text-muted mb-0">Organiza las secciones en las que se agregaran a tus productos</p>
                </div>

                <div class="category-filters d-flex flex-wrap gap-2">
                    <button type="button" class="btn btn-filter active" data-estado-filter="todas">
                        Todas ({{ $extras->count() }})
                    </button>
                    <button type="button" class="btn btn-filter" data-estado-filter="activas">
                        Activas ({{ $extras->where('activo', true)->count() }})
                    </button>
                    <button type="button" class="btn btn-filter" data-estado-filter="inactivas">
                        Inactivas ({{ $extras->where('activo', false)->count() }})
                    </button>
                </div>
            </div>

            <!-- Contenedor de Tabla Redondeada -->
            <div class="inventory-card overflow-hidden">
                <div class="d-flex justify-content-end p-4">
                    <button type="button"
                        class="btn btn-lime rounded-pill px-4 py-3 fw-semibold d-inline-flex align-items-center gap-2"
                        data-bs-toggle="modal" data-bs-target="#agregarextra">
                        <i class="bi bi-plus-lg"></i> Agregar Nuevo extra
                    </button>
                </div>

                <div class="table-responsive">
                    <table class="table inventory-table align-middle mb-0">
                        <thead>
                            <tr>
                                <th scope="col" class="ps-4">Extras</th>
                                <th scope="col" class="pe-4">Precio</th>
                                <th scope="col" class="pe-4">Estado</th>
                                <th scope="col" class="pe-4 text-end">Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($extras as $item)
                                <tr data-estado="{{ $item->activo ? 'activas' : 'inactivas' }}">
                                    <td class="ps-4 py-3">
                                        <h3 class="h6 fw-bold mb-0 text-dark">{{ $item->nombre }}</h3>
                                    </td>
                                    <td class="fw-bold fs-6 text-dark">{{ number_format($item->precio, 2) }}</td>
                                    <td class="pe-4">
                                        <span class="status-pill {{ $item->activo ? 'status-available' : 'text-muted' }}">
                                            <span class="status-dot"></span>
                                            {{ $item->activo ? 'Activa' : 'Inactiva' }}
                                        </span>
                                    </td>
                                    <td class="pe-4 text-end">
                                        <div class="d-inline-flex align-items-center justify-content-end gap-2">
                                            <button type="button"
                                                class="btn btn-action-square btn-action-edit d-inline-flex align-items-center justify-content-center p-0"
                                                data-bs-toggle="modal" data-bs-target="#editarextra"
                                                data-id="{{ $item->id }}" data-nombre="{{ $item->nombre }}"
                                                data-precio="{{ $item->precio }}" title="Editar Extra"
                                                aria-label="Editar {{ $item->nombre }}">
                                                <i class="bi bi-pencil"></i>
                                            </button>

                                            <form action="{{ route('admin.extras.estado', $item->id) }}" method="POST">
                                                @csrf
                                                @method('PUT')
                                                <button type="submit"
                                                    class="btn btn-action-square btn-action-edit d-inline-flex align-items-center justify-content-center p-0"
                                                    title="{{ $item->activo ? 'Desactivar extra' : 'Activar extra' }}"
                                                    aria-label="{{ $item->activo ? 'Desactivar' : 'Activar' }} {{ $item->nombre }}">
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
                            @empty
                                <tr>
                                    <td colspan="3" class="text-center text-muted py-4">
                                        Aún no hay extras registradas.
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
                        Mostrando {{ $extras->count() }}
                        {{ $extras->count() === 1 ? 'extra' : 'extras' }}
                    </span>
                </div>
            </div>
        </section>

    </div>

    <!-- Modal Crear Categoría -->
    <div class="modal fade" id="agregarextra" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1"
        aria-labelledby="agregarExtraLabel" aria-hidden="true">
        <form action="{{ route('admin.extras.store') }}" method="POST">
            @csrf
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-header">
                        <h1 class="modal-title fs-5" id="agregarCategoriaLabel">Crear Extras</h1>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-3">
                            <label for="nombre" class="form-label">Nombre del extra</label>
                            <input type="text" class="form-control" name="nombre" id="nombre"
                                placeholder="papas fritas, queso extra, etc..." required minlength="3" maxlength="255">
                        </div>
                        <div class="mb-3">
                            <label for="precio" class="form-label">Precio</label>
                            <input type="number" class="form-control" name="precio" id="precio" placeholder="0.00 "
                                required step="0.01" min="3">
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
    <div class="modal fade" id="editarextra" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1"
        aria-labelledby="editarExtraLabel" aria-hidden="true">
        <form id="editarExtraForm" method="POST">
            @csrf
            @method('PUT')
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-header">
                        <h1 class="modal-title fs-5" id="editarCategoriaLabel">Editar Extra</h1>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-3">
                            <label for="editar-nombre" class="form-label">Nombre del extra</label>
                            <input type="text" class="form-control" name="nombre" id="editar-nombre"
                                placeholder="Ingrese el nombre del extra" required minlength="3" maxlength="255">
                        </div>
                        <div class="mb-3">
                            <label for="editar-precio" class="form-label">Precio</label>
                            <input type="number" class="form-control" name="precio" id="editar-precio"
                                placeholder="0.00" step="0.01" required min="3">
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
    @vite('resources/js/extras.js')
@endpush
