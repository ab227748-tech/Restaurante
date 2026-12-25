document.addEventListener('DOMContentLoaded', () => {
    const cart = new Map();
    const cartItems = document.querySelector('[data-order-items]');
    const cartCount = document.querySelector('[data-cart-count]');
    const totalElement = document.querySelector('[data-total]');
    const formatMoney = amount =>
        `$${amount.toLocaleString('es-MX', { minimumFractionDigits: 2, maximumFractionDigits: 2 })} MXN`;

    const renderCart = () => {
        cartItems.replaceChildren();

        if (cart.size === 0) {
            const emptyMessage = document.createElement('p');
            emptyMessage.className = 'text-muted small mb-0';
            emptyMessage.textContent = 'Tu pedido está vacío.';
            cartItems.append(emptyMessage);
        }

        let itemCount = 0;
        let subtotal = 0;

        cart.forEach(item => {
            itemCount += item.quantity;
            subtotal += item.price * item.quantity;

            const orderItem = document.createElement('div');
            orderItem.className = 'order-item pb-3 mb-3 border-bottom';

            const heading = document.createElement('div');
            heading.className = 'd-flex justify-content-between align-items-start';

            const name = document.createElement('h3');
            name.className = 'item-name h6 mb-1 fw-semibold';
            name.textContent = item.name;

            const linePrice = document.createElement('span');
            linePrice.className = 'item-price fw-semibold text-nowrap';
            linePrice.textContent = formatMoney(item.price * item.quantity);
            heading.append(name, linePrice);
            orderItem.append(heading);

            if (item.extras.length > 0) {
                const extrasLine = document.createElement('p');
                extrasLine.className = 'text-success small fw-medium mb-1';
                extrasLine.textContent = `Extras: ${item.extras.map(extra => `${extra.nombre} (+${formatMoney(extra.precio)})`).join(', ')}`;
                orderItem.append(extrasLine);
            }

            const description = document.createElement('p');
            description.className = 'item-notes text-muted small mb-2';
            description.textContent = item.description;
            orderItem.append(description);

            const details = document.createElement('div');
            details.className = 'd-flex justify-content-between align-items-center small';

            const quantity = document.createElement('span');
            quantity.className = 'fw-semibold';
            quantity.textContent = `${item.quantity}x ${formatMoney(item.price)}`;

            const removeButton = document.createElement('button');
            removeButton.type = 'button';
            removeButton.className = 'btn-remove btn btn-link p-0 text-danger text-decoration-none small';
            removeButton.textContent = 'Eliminar';
            removeButton.dataset.removeProduct = item.key;
            details.append(quantity, removeButton);
            orderItem.append(details);
            cartItems.append(orderItem);
        });

        cartCount.textContent = `${itemCount} ${itemCount === 1 ? 'artículo' : 'artículos'}`;
        totalElement.textContent = formatMoney(subtotal);
    };

    document.querySelectorAll('[data-product-card]').forEach(card => {
        const quantityElement = card.querySelector('.qty-val');
        const priceElement = card.querySelector('[data-dish-price]');
        const extraCheckboxes = Array.from(card.querySelectorAll('[data-extra-checkbox]'));
        const basePrice = Number(card.dataset.productPrice);

        const getSelectedExtras = () =>
            extraCheckboxes
                .filter(checkbox => checkbox.checked)
                .map(checkbox => ({
                    id: Number(checkbox.dataset.extraId),
                    nombre: checkbox.dataset.extraName,
                    precio: Number(checkbox.dataset.extraPrice),
                }));

        const updateCardPrice = () => {
            if (!priceElement) {
                return;
            }

            const extrasTotal = getSelectedExtras().reduce((sum, extra) => sum + extra.precio, 0);
            priceElement.textContent = formatMoney(basePrice + extrasTotal);
        };

        extraCheckboxes.forEach(checkbox => {
            checkbox.addEventListener('change', updateCardPrice);
        });

        card.querySelectorAll('[data-quantity-action]').forEach(button => {
            button.addEventListener('click', () => {
                const currentQuantity = Number(quantityElement.textContent);
                const adjustment = button.dataset.quantityAction === 'increase' ? 1 : -1;
                quantityElement.textContent = Math.max(1, currentQuantity + adjustment);
            });
        });

        card.querySelector('[data-add-to-order]').addEventListener('click', () => {
            const id = card.dataset.productId;
            const quantity = Number(quantityElement.textContent);
            const selectedExtras = getSelectedExtras();
            const extraIds = selectedExtras.map(extra => extra.id).sort((a, b) => a - b);
            const cartKey = extraIds.length > 0 ? `${id}|${extraIds.join(',')}` : id;
            const unitPrice = basePrice + selectedExtras.reduce((sum, extra) => sum + extra.precio, 0);
            const existingItem = cart.get(cartKey);

            if (existingItem) {
                existingItem.quantity += quantity;
            } else {
                cart.set(cartKey, {
                    key: cartKey,
                    id,
                    name: card.dataset.productName,
                    description: card.dataset.productDescription,
                    price: unitPrice,
                    extras: selectedExtras,
                    quantity,
                });
            }

            renderCart();
            quantityElement.textContent = '1';
            extraCheckboxes.forEach(checkbox => {
                checkbox.checked = false;
            });
            updateCardPrice();
        });
    });

    cartItems.addEventListener('click', event => {
        const removeButton = event.target.closest('[data-remove-product]');

        if (removeButton) {
            cart.delete(removeButton.dataset.removeProduct);
            renderCart();
        }
    });

    const confirmButton = document.querySelector('.btn-confirm');

    confirmButton.addEventListener('click', async () => {
        if (cart.size === 0) {
            alert('Tu pedido está vacío.');
            return;
        }

        // 1. Productos del carrito (id, cantidad y extras seleccionados)
        const productos = Array.from(cart.values()).map(item => ({
            id: Number(item.id),
            nombre: item.name,
            cantidad: item.quantity,
            precio: item.price,
            subtotal: item.price * item.quantity,
            extras: item.extras.map(extra => extra.id),
        }));

        // 2. Precio total
        const total = productos.reduce((acc, item) => acc + item.subtotal, 0);

        // 3. Notas y tipo de entrega (buscar = pasar a buscar, llevar = para llevar)
        const nota = document.getElementById('review').value.trim();
        const tipoEntrega = document.querySelector('input[name="tipo_entrega"]:checked')?.value ?? 'buscar';

        // 4. Datos del cliente (modal)
        const cliente = {
            nombre: document.getElementById('nombre').value.trim(),
            direccion: document.getElementById('direccion').value.trim(),
            referencia: document.getElementById('referencia').value.trim(),
        };

        // Validación básica si es "Para llevar"
        if (tipoEntrega === 'llevar' && (!cliente.nombre || !cliente.direccion)) {
            alert('Por favor completa tu nombre y dirección.');
            return;
        }

        const payload = {
            productos,
            total,
            nota,
            tipo_entrega: tipoEntrega,
            cliente,
        };

        confirmButton.disabled = true;

        try {
            const response = await fetch('/pedidos', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                },
                body: JSON.stringify(payload),
            });

            const data = await response.json();

            if (!response.ok) {
                console.error(data);
                alert(data.message || 'Error al registrar el pedido.');
                return;
            }

            cart.clear();
            renderCart();
            document.getElementById('review').value = '';
            document.getElementById('nombre').value = '';
            document.getElementById('direccion').value = '';
            document.getElementById('referencia').value = '';

            if (data.whatsapp_url) {
                window.location.href = data.whatsapp_url;
            } else {
                alert('¡Pedido confirmado con éxito!');
            }
        } catch (error) {
            console.error(error);
            alert('Error de conexión al enviar el pedido.');
        } finally {
            confirmButton.disabled = false;
        }
    });
});
