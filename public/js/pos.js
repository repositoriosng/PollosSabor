/* ─────────────────────────────────────────
   POS — Cart + Checkout Modal logic
   public/js/pos.js
───────────────────────────────────────── */

let cart = [];
let cartTotalValue = 0;
let tipoOrdenActual = 'DineIn';

/* ─────────────────────────────────────────
   Selector de Tipo de Pedido
───────────────────────────────────────── */
function setTipo(tipo) {
    tipoOrdenActual = tipo;
    document.getElementById('hidden-tipo').value = tipo;

    // Resetear estilos de todos los botones
    ['local','llevar'].forEach(id => {
        const btn = document.getElementById('tipo-' + id);
        if (btn) {
            btn.style.borderColor = 'var(--border)';
            btn.style.background  = 'var(--card-bg)';
            btn.style.color       = 'var(--txt-2)';
        }
    });

    // Resaltar el activo
    const idMap = { 'DineIn': 'local', 'Llevar': 'llevar' };
    const activeBtn = document.getElementById('tipo-' + idMap[tipo]);
    if (activeBtn) {
        activeBtn.style.borderColor = 'var(--accent)';
        activeBtn.style.background  = 'var(--accent)';
        activeBtn.style.color       = '#fff';
    }

    // Mostrar/ocultar campo de mesa solo para DineIn
    const mesaRow = document.getElementById('mesa-row');
    if (mesaRow) {
        mesaRow.style.display = (tipo === 'DineIn') ? 'grid' : 'none';
    }
}

/* ─────────────────────────────────────────
   Botones de Efectivo Rápido
───────────────────────────────────────── */
function setQuickCash(monto) {
    const input = document.getElementById('chk-monto-recibido');
    if (input) {
        input.value = monto;
        calcularCambio();
    }
}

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
        const quickRow = document.getElementById('quick-cash-row');
        if (quickRow) quickRow.style.display = 'none';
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

        // ✅ FIX CRÍTICO: Usar createElement en vez de innerHTML += 
        // El innerHTML += destruye y recrea el DOM, eliminando inputs anteriores
        // del array items[], provocando que solo llegue el último al servidor.
        const fields = [
            ['presentacion_id', item.presId],
            ['menu_id',         item.menuId],
            ['precio',          item.precio],
            ['cantidad',        item.qty],
            ['observaciones',   item.obs],
        ];
        fields.forEach(([key, val]) => {
            const inp = document.createElement('input');
            inp.type  = 'hidden';
            inp.name  = `items[${index}][${key}]`;
            inp.value = val;
            hiddenC.appendChild(inp);
        });
    });

    cartTotalValue      = total;
    countEl.textContent = count;
    totalEl.textContent = 'Bs. ' + total.toFixed(2);
    btnSubmit.disabled  = false;

    // Mostrar botones de efectivo rápido cuando hay items
    const quickRow = document.getElementById('quick-cash-row');
    if (quickRow) quickRow.style.display = 'flex';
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
    // Inicializar tipo de pedido en Local por defecto
    setTipo('DineIn');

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

    // Mostrar botón de efectivo rapido y pre-llenarlo al abrir modal
    document.addEventListener('quick-cash-opened', function(e) {
        const input = document.getElementById('chk-monto-recibido');
        if (input && e.detail) input.value = e.detail;
    });
});

/* ─────────────────────────────────────────
   CHECKOUT MODAL — Apertura / Cierre
───────────────────────────────────────── */
function openCheckoutModal() {
    document.getElementById('checkout-total-display').textContent = 'Bs. ' + cartTotalValue.toFixed(2);
    // document.getElementById('chk-monto-recibido').value  = ''; // No limpiar para permitir efectivo rápido
    document.getElementById('chk-ci').value              = '';
    document.getElementById('chk-nombre').value          = '';
    document.getElementById('chk-nro-transaccion').value = '';
    
    calcularCambio(); // Calcular el cambio basado en si hay o no monto pre-ingresado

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

    // Documento y nombre son opcionales
    if (!ci) document.getElementById('chk-ci').value = '0';
    if (!nombre) document.getElementById('chk-nombre').value = 'S/N';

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

    document.getElementById('hidden-ci_nit').value       = document.getElementById('chk-ci').value || '0';
    document.getElementById('hidden-razon_social').value = document.getElementById('chk-nombre').value || 'S/N';
    document.getElementById('hidden-metodo_pago').value  = metodo;

    // Sincronizar meta-campos de la orden
    document.getElementById('hidden-mesa').value = document.getElementById('meta-mesa').value;

    document.getElementById('pos-form').submit();
}

/* ─────────────────────────────────────────
   MAPA DE MESAS MODAL
───────────────────────────────────────── */
function openMesasModal() {
    document.getElementById('mesas-modal').classList.remove('hidden');
}

function closeMesasModal() {
    document.getElementById('mesas-modal').classList.add('hidden');
}

function liberarMesa(idMesa, nombreMesa) {
    if (!confirm('¿Estás seguro de marcar la ' + nombreMesa + ' como Disponible?')) return;

    fetch('/pos/mesas/' + idMesa + '/liberar', {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': document.querySelector('input[name="_token"]').value,
            'Content-Type': 'application/json'
        }
    })
    .then(r => r.json())
    .then(data => {
        if (data.success) {
            alert('Mesa liberada correctamente.');
            location.reload(); // Recargar para actualizar los estados de las mesas en el grid y select
        } else {
            alert(data.message || 'Error al liberar la mesa.');
        }
    })
    .catch(e => {
        console.error(e);
        alert('Ocurrió un error en la solicitud.');
    });
}

function seleccionarMesa(idMesa, descripcion, capacidad) {
    document.getElementById('meta-mesa').value = idMesa;
    
    let display = descripcion;
    if (capacidad && capacidad > 0) {
        display += ` (${capacidad}p.)`;
    }
    document.getElementById('mesa-display').textContent = display;
    document.getElementById('mesa-display').style.color = 'var(--txt-0)';
    document.getElementById('mesa-display').style.borderColor = 'var(--accent)';
    
    closeMesasModal();
}

/* ─────────────────────────────────────────
   HISTORIAL DE VENTAS MODAL
───────────────────────────────────────── */
function openHistorialModal() {
    document.getElementById('historial-modal').classList.remove('hidden');
}

function closeHistorialModal() {
    document.getElementById('historial-modal').classList.add('hidden');
}

function abrirRecibo(idOrden) {
    window.open('/orden/' + idOrden + '/recibo', 'Recibo', 'width=400,height=600');
}
