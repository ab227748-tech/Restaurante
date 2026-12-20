function ProductoUpdate() {
    const modal = document.getElementById('editarproducto');
    const formulario = document.getElementById('editarProductoForm');

    if (!modal || !formulario) {
        return;
    }

    modal.addEventListener('show.bs.modal', function (event) {
        const boton = event.relatedTarget;

        if (!(boton instanceof HTMLElement) || !boton.dataset.id) {
            return;
        }

        formulario.action = `/administrador/productos/${encodeURIComponent(boton.dataset.id)}`;
        formulario.elements.namedItem('nombre').value = boton.dataset.nombre ?? '';
        formulario.elements.namedItem('descripcion').value = boton.dataset.descripcion ?? '';
        formulario.elements.namedItem('precio').value = boton.dataset.precio ?? '';
        formulario.elements.namedItem('categoriaid').value = boton.dataset.categoriaid ?? '';
        formulario.elements.namedItem('vistaprincipal').value = boton.dataset.vistaprincipal ?? '';
        formulario.elements.namedItem('imagen').value = '';
    });
}
ProductoUpdate();
