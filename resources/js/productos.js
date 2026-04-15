const API_URL = '/api';
const token = localStorage.getItem('jwt_token');
let filtroTimer = null;
let pendingDelete = null;

if (!token) window.location.href = '/';

document.addEventListener('DOMContentLoaded', () => {
    obtenerProductos();
});

function cerrarSesion() {
    localStorage.removeItem('jwt_token');
    window.location.href = '/';
}

function setLoading(isLoading) {
    const btn = document.getElementById('btnRefresh');
    if (!btn) return;
    btn.disabled = isLoading;
    btn.querySelector('.btn-label')?.classList.toggle('d-none', isLoading);
    btn.querySelector('.btn-spinner')?.classList.toggle('d-none', !isLoading);
}

function toast(message, variant = 'dark') {
    const el = document.getElementById('appToast');
    const body = document.getElementById('toastBody');
    if (!el || !body || !window.bootstrap?.Toast) return;

    el.classList.remove('text-bg-dark', 'text-bg-success', 'text-bg-danger', 'text-bg-warning');
    el.classList.add(`text-bg-${variant}`);
    body.textContent = message;

    const t = window.bootstrap.Toast.getOrCreateInstance(el, { delay: 2600 });
    t.show();
}

function onFiltroChange() {
    if (filtroTimer) clearTimeout(filtroTimer);
    filtroTimer = setTimeout(() => obtenerProductos(), 250);
}

function limpiarFiltros() {
    const nombre = document.getElementById('filtroNombre');
    const estado = document.getElementById('filtroEstado');
    if (nombre) nombre.value = '';
    if (estado) estado.value = '';
    obtenerProductos();
}

async function obtenerProductos() {
    const nombre = document.getElementById('filtroNombre')?.value ?? '';
    const estado = document.getElementById('filtroEstado')?.value ?? '';
    let url = `${API_URL}/productos?nombre=${encodeURIComponent(nombre || '')}&estado=${encodeURIComponent(estado || '')}`;

    setLoading(true);
    const response = await fetch(url, { headers: { 'Authorization': `Bearer ${token}` } });
    
    if (response.status === 401 || response.status === 403) {
        toast('Sesión inválida. Vuelve a iniciar sesión.', 'danger');
        setLoading(false);
        return cerrarSesion();
    }

    const json = await response.json().catch(() => ({}));
    const data = Array.isArray(json?.data) ? json.data : [];
    const tbody = document.getElementById('tablaProductos');
    if (tbody) tbody.innerHTML = '';
    
    // Actualizar stats
    const total = data.length;
    const activos = data.filter(p => p.estado === 'activo').length;
    const inactivos = data.filter(p => p.estado === 'inactivo').length;
    
    document.getElementById('totalProd').textContent = total;
    document.getElementById('activos').textContent = activos;
    document.getElementById('inactivos').textContent = inactivos;
    document.getElementById('busquedas').textContent = (nombre || estado) ? total : 0;

    const last = document.getElementById('lastUpdated');
    if (last) {
        const now = new Date();
        last.textContent = `Actualizado ${now.toLocaleTimeString([], { hour: '2-digit', minute: '2-digit' })}`;
    }
    
    // Tabla
    if (tbody) {
        if (data.length === 0) {
            tbody.innerHTML = `
                <tr>
                    <td colspan="5" class="py-5 text-center text-muted">
                        <div class="mb-2"><i class="fas fa-inbox fa-2x"></i></div>
                        <div class="fw-semibold">Sin resultados</div>
                        <div class="small">Intenta cambiar los filtros o crea un nuevo producto.</div>
                    </td>
                </tr>
            `;
        } else {
            data.forEach(p => {
                const badgeClass = p.estado === 'activo' ? 'bg-success' : 'bg-danger';
                tbody.innerHTML += `
                    <tr>
                        <td class="ps-3">
                            <div class="fw-semibold">${p.nombre ?? '-'}</div>
                            <div class="small text-muted">ID #${p.id}</div>
                        </td>
                        <td class="text-muted">${p.descripcion || '-'}</td>
                        <td class="text-nowrap">
                            <span class="fw-bold">$${parseFloat(p.precio || 0).toFixed(2)}</span>
                        </td>
                        <td class="text-nowrap">
                            <span class="badge ${badgeClass}">${p.estado}</span>
                        </td>
                        <td class="text-end pe-3">
                            <div class="btn-group btn-group-sm" role="group">
                                <button class="btn btn-outline-primary btn-modern" onclick='editar(${JSON.stringify(p)})' title="Editar">
                                    <i class="fas fa-pen"></i>
                                </button>
                                <button class="btn btn-outline-danger btn-modern" onclick="eliminar(${p.id})" title="Eliminar">
                                    <i class="fas fa-trash-alt"></i>
                                </button>
                            </div>
                        </td>
                    </tr>`;
            });
        }
    }

    setLoading(false);
}

function abrirModal() {
    const modalEl = document.getElementById('productoModal');
    const modal = window.bootstrap?.Modal?.getInstance(modalEl) || new window.bootstrap.Modal(modalEl);
    document.getElementById('formProducto').reset();
    document.getElementById('productoId').value = '';
    ocultarErrores();
    modal.show();
}

function ocultarErrores() {
    const errores = ['errorNombre', 'errorDescripcion', 'errorSubcategoria', 'errorPrecio', 'errorPrecioxcantidad', 'errorEstado'];
    errores.forEach(id => {
        document.getElementById(id).classList.add('d-none');
    });
    document.getElementById('formErrors').classList.add('d-none');
}

function mostrarError(idError, mensaje) {
    const elemento = document.getElementById(idError);
    elemento.textContent = mensaje;
    elemento.classList.remove('d-none');
}

function validarYGuardar() {
    ocultarErrores();
    let hayErrores = false;

    // Validar nombre
    const nombre = document.getElementById('nombre').value.trim();
    if (!nombre) {
        mostrarError('errorNombre', 'El nombre del producto es requerido.');
        hayErrores = true;
    } else if (nombre.length > 100) {
        mostrarError('errorNombre', 'El nombre no puede exceder 100 caracteres.');
        hayErrores = true;
    }

    // Validar descripción
    const descripcion = document.getElementById('descripcion').value.trim();
    if (!descripcion) {
        mostrarError('errorDescripcion', 'La descripción del producto es requerida.');
        hayErrores = true;
    } else if (descripcion.length > 255) {
        mostrarError('errorDescripcion', 'La descripción no puede exceder 255 caracteres.');
        hayErrores = true;
    }

    // Validar subcategoría
    const subcategoria = document.getElementById('subcategoria').value.trim();
    if (!subcategoria) {
        mostrarError('errorSubcategoria', 'La subcategoría es requerida.');
        hayErrores = true;
    } else if (subcategoria.length > 50) {
        mostrarError('errorSubcategoria', 'La subcategoría no puede exceder 50 caracteres.');
        hayErrores = true;
    }

    // Validar precio
    const precio = parseFloat(document.getElementById('precio').value);
    if (isNaN(precio) || precio < 0 || precio > 999999.99) {
        mostrarError('errorPrecio', 'Ingrese un precio válido entre 0 y 999,999.99.');
        hayErrores = true;
    }

    // Validar precio x cantidad
    const precioxcantidad = parseFloat(document.getElementById('precioxcantidad').value);
    if (isNaN(precioxcantidad) || precioxcantidad < 0 || precioxcantidad > 999999.99) {
        mostrarError('errorPrecioxcantidad', 'Ingrese un precio por cantidad válido entre 0 y 999,999.99.');
        hayErrores = true;
    }

    // Validar estado
    const estado = document.getElementById('estado').value;
    if (!estado) {
        mostrarError('errorEstado', 'Debe seleccionar el estado del producto.');
        hayErrores = true;
    }

    if (hayErrores) {
        document.getElementById('formErrors').textContent = 'Por favor, corrija los errores marcados antes de guardar.';
        document.getElementById('formErrors').classList.remove('d-none');
        return;
    }

    // Si todo está bien, guardar
    guardarProducto();
}

function editar(p) {
    const modalEl = document.getElementById('productoModal');
    const modal = window.bootstrap?.Modal?.getInstance(modalEl) || new window.bootstrap.Modal(modalEl);
    document.getElementById('productoId').value = p.id;
    document.getElementById('nombre').value = p.nombre;
    document.getElementById('descripcion').value = p.descripcion;
    document.getElementById('subcategoria').value = p.subcategoria;
    document.getElementById('precio').value = p.precio;
    document.getElementById('precioxcantidad').value = p.precioxcantidad;
    document.getElementById('estado').value = p.estado;
    modal.show();
}

async function guardarProducto() {
    const id = document.getElementById('productoId').value;
    const payload = {
        nombre: document.getElementById('nombre').value.trim(),
        descripcion: document.getElementById('descripcion').value.trim(),
        subcategoria: document.getElementById('subcategoria').value.trim(),
        precio: parseFloat(document.getElementById('precio').value).toFixed(2),
        precioxcantidad: parseFloat(document.getElementById('precioxcantidad').value).toFixed(2),
        estado: document.getElementById('estado').value
    };

    const url = id ? `${API_URL}/productos/${id}` : `${API_URL}/productos`;
    const method = id ? 'PUT' : 'POST';

    try {
        const response = await fetch(url, {
            method,
            headers: { 'Content-Type': 'application/json', 'Authorization': `Bearer ${token}` },
            body: JSON.stringify(payload)
        });

        if (response.ok) {
            const modalEl = document.getElementById('productoModal');
            const modal = window.bootstrap?.Modal?.getInstance(modalEl);
            if (modal) modal.hide();
            obtenerProductos();
            toast(id ? 'Producto actualizado.' : 'Producto creado.', 'success');
        } else {
            const errorData = await response.json();
            document.getElementById('formErrors').textContent = errorData.message || 'Error al guardar el producto.';
            document.getElementById('formErrors').classList.remove('d-none');
        }
    } catch (error) {
        document.getElementById('formErrors').textContent = 'Error de conexión. Intente nuevamente.';
        document.getElementById('formErrors').classList.remove('d-none');
    }
}

async function eliminar(id) {
    const row = document.querySelector(`button[onclick="eliminar(${id})"]`)?.closest('tr');
    const nombre = row?.querySelector('td .fw-semibold')?.textContent?.trim() || `ID #${id}`;
    const descripcion = row?.querySelector('td.text-muted')?.textContent?.trim() || '';

    pendingDelete = { id, nombre, descripcion };

    const n = document.getElementById('deleteNombre');
    const d = document.getElementById('deleteDescripcion');
    if (n) n.textContent = nombre;
    if (d) d.textContent = descripcion;

    const modalEl = document.getElementById('confirmDeleteModal');
    const modal = window.bootstrap?.Modal?.getInstance(modalEl) || new window.bootstrap.Modal(modalEl);
    modal.show();
}

// Exponer funciones al scope global (Vite carga este archivo como módulo,
// y los onclick="..." del Blade necesitan encontrarlas en window).
window.obtenerProductos = obtenerProductos;
window.cerrarSesion = cerrarSesion;
window.abrirModal = abrirModal;
window.validarYGuardar = validarYGuardar;
window.editar = editar;
window.eliminar = eliminar;
window.onFiltroChange = onFiltroChange;
window.limpiarFiltros = limpiarFiltros;

document.addEventListener('DOMContentLoaded', () => {
    const btn = document.getElementById('btnConfirmDelete');
    if (!btn) return;

    btn.addEventListener('click', async () => {
        if (!pendingDelete) return;

        btn.disabled = true;
        btn.querySelector('.btn-label')?.classList.add('d-none');
        btn.querySelector('.btn-spinner')?.classList.remove('d-none');

        try {
            const res = await fetch(`${API_URL}/productos/${pendingDelete.id}`, {
                method: 'DELETE',
                headers: { 'Authorization': `Bearer ${token}` }
            });
            if (!res.ok) throw new Error('delete_failed');

            const modalEl = document.getElementById('confirmDeleteModal');
            const modal = window.bootstrap?.Modal?.getInstance(modalEl);
            modal?.hide();

            toast('Producto eliminado.', 'success');
            pendingDelete = null;
            obtenerProductos();
        } catch (e) {
            toast('No se pudo eliminar. Intenta de nuevo.', 'danger');
        } finally {
            btn.disabled = false;
            btn.querySelector('.btn-label')?.classList.remove('d-none');
            btn.querySelector('.btn-spinner')?.classList.add('d-none');
        }
    });
});