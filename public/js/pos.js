/* ─────────────────────────────────────────
   POS — Cart + Checkout Modal logic
   public/js/pos.js
───────────────────────────────────────── */

let cart = [];
let cartTotalValue = 0;

/* ─────────────────────────────────────────
   Add to cart
───────────────────────────────────────── */
function addToCart(presId, nombre, tipo, precio, menuId) {
    const existing = cart.find(i => i.presId === presId);
    if (existing) {
        existing.qty++;
    } else {
        cart.push({ presId, nombre, tipo, precio: parseFloat(precio), menuId, qty: 1, obs: '' });
    }
    renderCart();

    const card = document.querySelector(`.prod-card[data-pres-id="${presId}"]`);
    if (card) {
        card.style.borderColor = 'var(--accent)';
        card.style.boxShadow = '0 0 0 2px var(--accent)';
        setTimeout(() => { card.style.borderColor = ''; card.style.boxShadow = ''; }, 400);
    }
}

/* ─────────────────────────────────────────
   Update quantity
───────────────────────────────────────── */
function updateQty(presId, delta) {
    const item = cart.find(i => i.presId === presId);
    if (!item) return;
    item.qty += delta;
    if (item.qty <= 0) cart = cart.filter(i => i.presId !== presId);
    renderCart();
}

/* ─────────────────────────────────────────
   Render cart
───────────────────────────────────────── */
function renderCart() {
    const list      = document.getElementById('cart-items-list');
    const hiddenC   = document.getElementById('hidden-inputs-container');
    const emptyMsg  = document.getElementById('cart-empty-msg');
    const btnSubmit = document.getElementById('btn-submit-order');
    const countEl   = document.getElementById('cart-count');
    const totalEl   = document.getElementById('cart-total');

    hiddenC.innerHTML = '';
    let total = 0, count = 0;

    if (cart.length === 0) {
        [...list.children].forEach(c => { if (c.id !== 'cart-empty-msg') c.remove(); });
        if (emptyMsg) emptyMsg.style.display = '';
        btnSubmit.disabled  = true;
        countEl.textContent = '0';
        totalEl.textContent = 'Bs. 0.00';
        cartTotalValue = 0;
        return;
    }

    if (emptyMsg) emptyMsg.style.display = 'none';
    [...list.children].forEach(c => { if (c.id !== 'cart-empty-msg') c.remove(); });

    cart.forEach((item, index) => {
        const subtotal = item.qty * item.precio;
        total += subtotal;
        count += item.qty;

        const div = document.createElement('div');
        div.className = 'cart-item';
        div.innerHTML = `
            <div class="ci-info">
                <div class="ci-name">${item.nombre}</div>
                <div class="ci-tipo">${item.tipo}</div>
                <div class="ci-price">Bs. ${item.precio.toFixed(2)} c/u</div>
            </div>
            <div class="ci-controls">
                <button type="button" class="ci-btn" onclick="updateQty(${item.presId}, -1)">−</button>
                <span class="ci-qty">${item.qty}</span>
                <button type="button" class="ci-btn" onclick="updateQty(${item.presId}, 1)">+</button>
            </div>
            <div class="ci-subtotal">${subtotal.toFixed(2)}</div>
        `;
        list.appendChild(div);

        hiddenC.innerHTML += `
            <input type="hidden" name="items[${index}][presentacion_id]" value="${item.presId}">
            <input type="hidden" name="items[${index}][menu_id]"         value="${item.menuId}">
            <input type="hidden" name="items[${index}][precio]"          value="${item.precio}">
            <input type="hidden" name="items[${index}][cantidad]"        value="${item.qty}">
            <input type="hidden" name="items[${index}][observaciones]"   value="${item.obs}">
        `;
    });

    cartTotalValue      = total;
    countEl.textContent = count;
    totalEl.textContent = 'Bs. ' + total.toFixed(2);
    btnSubmit.disabled  = false;
}

/* ─────────────────────────────────────────
   Filtro de búsqueda en catálogo
───────────────────────────────────────── */
function filterProducts(q) {
    const term = q.toLowerCase().trim();
    document.querySelectorAll('.prod-card').forEach(card => {
        card.style.display = (!term || card.dataset.name.includes(term)) ? '' : 'none';
    });
}

/* ─────────────────────────────────────────
   DOMContentLoaded
───────────────────────────────────────── */
document.addEventListener('DOMContentLoaded', function () {
    // Resaltar método de pago al hacer clic
    document.querySelectorAll('.chk-metodo-label').forEach(label => {
        label.addEventListener('click', function () {
            document.querySelectorAll('.chk-metodo-label').forEach(l => l.classList.remove('border-orange-500', 'bg-orange-50'));
            this.classList.add('border-orange-500', 'bg-orange-50');
            this.querySelector('input[type="radio"]').checked = true;
            togglePaymentMethod();
        });
    });

    // Buscar cliente con Enter en campo CI
    const ciInput = document.getElementById('chk-ci');
    if (ciInput) {
        ciInput.addEventListener('keydown', function (e) {
            if (e.key === 'Enter') { e.preventDefault(); buscarCliente(); }
        });
    }
});

/* ─────────────────────────────────────────
   CHECKOUT MODAL — Apertura / Cierre
───────────────────────────────────────── */
function openCheckoutModal() {
    document.getElementById('checkout-total-display').textContent = 'Bs. ' + cartTotalValue.toFixed(2);
    document.getElementById('chk-cambio-display').textContent = 'Bs. 0.00';
    document.getElementById('chk-cambio-display').style.color = '';
    document.getElementById('chk-monto-recibido').value  = '';
    document.getElementById('chk-ci').value              = '';
    document.getElementById('chk-nombre').value          = '';
    document.getElementById('chk-nro-transaccion').value = '';

    // Resetear a Efectivo
    const radEfectivo = document.querySelector('input[name="metodo_pago_sel"][value="Efectivo"]');
    if (radEfectivo) radEfectivo.checked = true;
    document.querySelectorAll('.chk-metodo-label').forEach(l => l.classList.remove('border-orange-500', 'bg-orange-50'));
    const lblEfectivo = document.querySelector('.chk-metodo-label[data-metodo="Efectivo"]');
    if (lblEfectivo) lblEfectivo.classList.add('border-orange-500', 'bg-orange-50');
    togglePaymentMethod();

    document.getElementById('checkout-modal').classList.remove('hidden');
    setTimeout(() => document.getElementById('chk-ci').focus(), 100);
}

function closeCheckoutModal() {
    document.getElementById('checkout-modal').classList.add('hidden');
}

/* ─────────────────────────────────────────
   CHECKOUT MODAL — Método de pago
───────────────────────────────────────── */
function togglePaymentMethod() {
    const metodo = document.querySelector('input[name="metodo_pago_sel"]:checked')?.value || 'Efectivo';

    document.getElementById('chk-efectivo-panel').classList.toggle('hidden', metodo !== 'Efectivo');
    document.getElementById('chk-digital-panel').classList.toggle('hidden', metodo === 'Efectivo');

    document.querySelectorAll('.chk-metodo-label').forEach(label => {
        label.classList.toggle('border-orange-500', label.dataset.metodo === metodo);
        label.classList.toggle('bg-orange-50', label.dataset.metodo === metodo);
    });
}

/* ─────────────────────────────────────────
   CHECKOUT MODAL — Calculadora de cambio
───────────────────────────────────────── */
function calcularCambio() {
    const entregado = parseFloat(document.getElementById('chk-monto-recibido').value) || 0;
    const cambio    = entregado - cartTotalValue;
    const display   = document.getElementById('chk-cambio-display');

    if (cambio < 0) {
        display.textContent = '— Faltan Bs. ' + Math.abs(cambio).toFixed(2);
        display.style.color = '#ef4444';
    } else {
        display.textContent = 'Bs. ' + cambio.toFixed(2);
        display.style.color = cambio === 0 ? '#374151' : '#16a34a';
    }
}

/* ─────────────────────────────────────────
   CHECKOUT MODAL — Consumidor Final
───────────────────────────────────────── */
function setConsumidorFinal() {
    document.getElementById('chk-ci').value     = '0';
    document.getElementById('chk-nombre').value = 'Consumidor Final';
}

/* ─────────────────────────────────────────
   CHECKOUT MODAL — Búsqueda AJAX de cliente
───────────────────────────────────────── */
function buscarCliente() {
    const ci = document.getElementById('chk-ci').value.trim();
    if (!ci) return;

    fetch(`/clientes/buscar?ci_nit=${encodeURIComponent(ci)}`)
        .then(r => r.json())
        .then(data => {
            if (data.encontrado) {
                const nombre = [data.nombre, data.paterno, data.materno].filter(Boolean).join(' ');
                document.getElementById('chk-nombre').value = nombre;
            } else {
                document.getElementById('chk-nombre').value = '';
                document.getElementById('chk-nombre').placeholder = 'Cliente nuevo – ingresa el nombre';
                document.getElementById('chk-nombre').focus();
            }
        })
        .catch(() => alert('Error al buscar el cliente.'));
}

/* ─────────────────────────────────────────
   CHECKOUT MODAL — Confirmar y enviar
───────────────────────────────────────── */
function confirmCheckout() {
    const ci     = document.getElementById('chk-ci').value.trim();
    const nombre = document.getElementById('chk-nombre').value.trim();
    const metodo = document.querySelector('input[name="metodo_pago_sel"]:checked')?.value;

    if (!ci) {
        alert('Ingresa el CI o NIT del cliente. Para venta sin nombre, usa "Consumidor Final".');
        return;
    }
    if (!nombre) {
        alert('Ingresa la Razón Social o nombre del cliente.');
        return;
    }

    if (metodo === 'Efectivo') {
        const entregado = parseFloat(document.getElementById('chk-monto-recibido').value) || 0;
        if (entregado < cartTotalValue) {
            alert('El monto entregado es menor al total. No se puede procesar el cobro.');
            return;
        }
        document.getElementById('hidden-monto_recibido').value = entregado;
    } else {
        document.getElementById('hidden-nro_transaccion').value = document.getElementById('chk-nro-transaccion').value;
        document.getElementById('hidden-monto_recibido').value  = cartTotalValue;
    }

    document.getElementById('hidden-ci_nit').value       = ci;
    document.getElementById('hidden-razon_social').value = nombre;
    document.getElementById('hidden-metodo_pago').value  = metodo;

    // Sincronizar meta-campos de la orden
    document.getElementById('hidden-tipo').value         = document.getElementById('meta-tipo').value;
    document.getElementById('hidden-mesa').value         = document.getElementById('meta-mesa').value;
    document.getElementById('hidden-comensales').value   = document.getElementById('meta-comensales').value;

    document.getElementById('pos-form').submit();
}
