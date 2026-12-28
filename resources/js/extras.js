function extraUpdate() {
    const modal = document.getElementById('editarextra');
    const formulario = document.getElementById('editarExtraForm');

    if (!modal || !formulario) {
        return;
    }

    modal.addEventListener('show.bs.modal', function (event) {
        const boton = event.relatedTarget;

        if (!(boton instanceof HTMLElement) || !boton.dataset.id) {
            return;
        }

        formulario.action = `/administrador/extras/${encodeURIComponent(boton.dataset.id)}`;
        formulario.elements.namedItem('nombre').value = boton.dataset.nombre ?? '';
        formulario.elements.namedItem('precio').value = boton.dataset.precio ?? '';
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

extraUpdate();
categoriaFilters();