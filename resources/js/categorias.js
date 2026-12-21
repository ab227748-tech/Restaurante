function categoriaUpdate() {
    const modal = document.getElementById('editarcategoria');
    const formulario = document.getElementById('editarCategoriaForm');

    if (!modal || !formulario) {
        return;
    }

    modal.addEventListener('show.bs.modal', function (event) {
        const boton = event.relatedTarget;

        if (!(boton instanceof HTMLElement) || !boton.dataset.id) {
            return;
        }

        formulario.action = `/administrador/categorias/${encodeURIComponent(boton.dataset.id)}`;
        formulario.elements.namedItem('nombrecategoria').value = boton.dataset.nombrecategoria ?? '';
    });
}

function categoriaFilters() {
    const buttons = document.querySelectorAll('[data-estado-filter]');
    const rows = document.querySelectorAll('tbody tr[data-estado]');

    buttons.forEach((button) => {
        button.addEventListener('click', () => {
            const filter = button.dataset.estadoFilter;

            buttons.forEach((btn) => btn.classList.remove('active'));
            button.classList.add('active');

            rows.forEach((row) => {
                const visible = filter === 'todas' || row.dataset.estado === filter;
                row.classList.toggle('d-none', !visible);
            });
        });
    });
}

categoriaUpdate();
categoriaFilters();
