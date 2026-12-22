@extends('layout.adminmain')

@section('titulo')
    Ventas de Hoy
@endsection

@section('contenido')
    <div class="container py-4 py-lg-5">

        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show rounded-4 mb-4" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Cerrar"></button>
            </div>
        @endif

        <section class="inventory-section">
            <!-- Encabezado -->
            <div
                class="d-flex flex-column flex-lg-row justify-content-between align-items-lg-center gap-4 pb-4 mb-4 border-bottom-soft">
                <div>
                    <h2 class="section-title font-serif mb-2">Ventas del Día</h2>
                    <p class="header-desc text-muted mb-0">
                        Listado de pedidos registrados el día de hoy
                    </p>
                </div>
            </div>

            <!-- Tabla de Pedidos -->
            <div class="inventory-card overflow-hidden">
                <div class="table-responsive">
                    <table class="table inventory-table align-middle mb-0">
                        <thead>
                            <tr>
                                <th scope="col" class="ps-4">Pedido</th>
                                <th scope="col">Cliente / Entrega</th>
                                <th scope="col">Total</th>
                                <th scope="col">Estado</th>
                                <th scope="col" class="pe-4 text-end">Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($pedidos as $pedido)
                                <tr>
                                    <td class="ps-4 py-3">
                                        <div class="fw-bold text-dark">#{{ $pedido->id }}</div>
                                        <div class="text-muted small">
                                            {{ $pedido->created_at?->format('d/m/Y H:i') }}
                                        </div>
                                    </td>
                                    <td>
                                        <div class="fw-semibold text-dark">
                                            {{ $pedido->nombre_cliente ?: 'Cliente' }}
                                        </div>
                                        <div class="text-muted small">
                                            @if ($pedido->tipo_entrega === 'llevar')
                                                <i class="bi bi-bicycle me-1"></i>Para llevar
                                                @if ($pedido->direccion)
                                                    — {{ $pedido->direccion }}
                                                @endif
                                            @else
                                                <i class="bi bi-bag me-1"></i>Pasar a recoger
                                            @endif
                                        </div>
                                        @if ($pedido->nota)
                                            <div class="text-muted small fst-italic">
                                                Nota: {{ $pedido->nota }}
                                            </div>
                                        @endif
                                    </td>
                                    <td class="fw-bold fs-6 text-dark text-nowrap">
                                        ${{ number_format($pedido->total, 2) }} MXN
                                    </td>
                                    <td>
                                        @if ($pedido->estado === 'vendido')
                                            <span class="status-pill status-available">
                                                <span class="status-dot"></span> Vendido
                                            </span>
                                        @else
                                            <span class="badge rounded-pill text-bg-danger px-3 py-2 fw-medium">
                                                Cancelado
                                            </span>
                                        @endif
                                    </td>
                                    <td class="pe-4 text-end">
                                        <div class="d-inline-flex align-items-center justify-content-end gap-2">
                                            @if ($pedido->estado !== 'cancelado')
                                                <form action="{{ route('admin.ventas.estado', $pedido->id) }}"
                                                    method="POST">
                                                    @csrf
                                                    @method('PUT')
                                                    <input type="hidden" name="estado" value="cancelado">
                                                    <button type="submit"
                                                        class="btn btn-action-square btn-action-edit d-inline-flex align-items-center justify-content-center p-0 text-danger"
                                                        title="Cancelar pedido"
                                                        aria-label="Cancelar pedido #{{ $pedido->id }}">
                                                        <i class="bi bi-x-lg"></i>
                                                    </button>
                                                </form>
                                            @else
                                                <span class="badge rounded-pill text-bg-secondary px-2 py-1">
                                                    <i class="bi bi-x-octagon me-1"></i>Sin opc.
                                                </span>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center text-muted py-5">
                                        No hay pedidos registrados el día de hoy.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div
                    class="inventory-footer d-flex flex-column flex-sm-row justify-content-between align-items-center gap-3 px-4 py-3">
                    <span class="text-muted small">
                        Mostrando {{ $pedidos->count() }} {{ $pedidos->count() === 1 ? 'pedido' : 'pedidos' }}
                    </span>
                </div>
            </div>
        </section>

    </div>
@endsection
