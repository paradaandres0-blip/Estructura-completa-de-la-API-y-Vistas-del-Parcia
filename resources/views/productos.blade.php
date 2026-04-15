<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel de Productos - Admin Pro</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">
    @if (!app()->environment('testing'))
        @vite(['resources/css/productos.css'])
    @endif
</head>
<body class="bg-light">
    <nav class="navbar navbar-expand-lg navbar-dark mb-4">
        <div class="container">
            <a class="navbar-brand fw-bold fs-3" href="#">
                <i class="fas fa-store me-2"></i>AdminPro
            </a>
            <div class="navbar-nav ms-auto">
                <button class="btn btn-outline-light btn-sm me-2 btn-modern" onclick="obtenerProductos()">
                    <i class="fas fa-sync-alt"></i> Actualizar
                </button>
                <button class="btn btn-danger btn-sm btn-modern" onclick="cerrarSesion()">
                    <i class="fas fa-sign-out-alt"></i> Salir
                </button>
            </div>
        </div>
    </nav>

    <div class="container">
        <!-- Header / filtros -->
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-body">
                <div class="d-flex flex-column flex-lg-row gap-3 align-items-lg-center justify-content-between">
                    <div>
                        <h4 class="mb-1 fw-bold">Productos</h4>
                        <div class="text-muted small">Administra el catálogo, precios y estado.</div>
                    </div>
                    <div class="d-flex gap-2">
                        <button type="button" class="btn btn-outline-secondary btn-modern" onclick="limpiarFiltros()">
                            <i class="fas fa-broom me-1"></i> Limpiar
                        </button>
                        <button type="button" class="btn btn-success btn-modern" onclick="abrirModal()">
                            <i class="fas fa-plus me-1"></i> Nuevo producto
                        </button>
                    </div>
                </div>

                <div class="row g-2 mt-3">
                    <div class="col-12 col-lg-6">
                        <div class="input-group input-group-lg">
                            <span class="input-group-text bg-white"><i class="fas fa-search text-muted"></i></span>
                            <input type="text" id="filtroNombre" class="form-control" placeholder="Buscar por nombre..." oninput="onFiltroChange()">
                        </div>
                    </div>
                    <div class="col-12 col-lg-3">
                        <select id="filtroEstado" class="form-select form-select-lg" onchange="onFiltroChange()">
                            <option value="">Todos los estados</option>
                            <option value="activo">Activo</option>
                            <option value="inactivo">Inactivo</option>
                        </select>
                    </div>
                    <div class="col-12 col-lg-3">
                        <button id="btnRefresh" class="btn btn-primary btn-lg w-100 btn-modern" onclick="obtenerProductos()">
                            <span class="btn-label"><i class="fas fa-sync-alt me-1"></i> Actualizar</span>
                            <span class="btn-spinner d-none"><span class="spinner-border spinner-border-sm me-2" aria-hidden="true"></span>Cargando...</span>
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Stats -->
        <div class="row g-3 mb-4" id="statsCards">
            <div class="col-md-3">
                <div class="card card-stat stat-card bg-primary text-white shadow-sm border-0">
                    <div class="card-body">
                        <div class="d-flex align-items-center justify-content-between">
                            <div>
                                <div class="text-white-50 small">Total</div>
                                <div class="display-6 fw-bold mb-0" id="totalProd">0</div>
                            </div>
                        <i class="fas fa-boxes fa-2x mb-2"></i>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card card-stat stat-card bg-success text-white shadow-sm border-0">
                    <div class="card-body">
                        <div class="d-flex align-items-center justify-content-between">
                            <div>
                                <div class="text-white-50 small">Activos</div>
                                <div class="display-6 fw-bold mb-0" id="activos">0</div>
                            </div>
                            <i class="fas fa-check-circle fa-2x"></i>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card card-stat stat-card bg-danger text-white shadow-sm border-0">
                    <div class="card-body">
                        <div class="d-flex align-items-center justify-content-between">
                            <div>
                                <div class="text-white-50 small">Inactivos</div>
                                <div class="display-6 fw-bold mb-0" id="inactivos">0</div>
                            </div>
                            <i class="fas fa-ban fa-2x"></i>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card card-stat stat-card bg-warning text-white shadow-sm border-0">
                    <div class="card-body">
                        <div class="d-flex align-items-center justify-content-between">
                            <div>
                                <div class="text-white-50 small">Resultados filtro</div>
                                <div class="display-6 fw-bold mb-0" id="busquedas">0</div>
                            </div>
                            <i class="fas fa-search fa-2x"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Tabla -->
        <div class="card shadow-sm border-0 overflow-hidden">
            <div class="card-header bg-white border-0 py-3 d-flex align-items-center justify-content-between">
                <div class="fw-bold"><i class="fas fa-table me-2 text-primary"></i>Lista</div>
                <div class="text-muted small" id="lastUpdated"></div>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-dark">
                            <tr>
                                <th class="ps-3"><i class="fas fa-tag me-1"></i>Nombre</th>
                                <th><i class="fas fa-align-left me-1"></i>Descripción</th>
                                <th class="text-nowrap"><i class="fas fa-dollar-sign me-1"></i>Precio</th>
                                <th class="text-nowrap"><i class="fas fa-toggle-on me-1"></i>Estado</th>
                                <th class="text-end pe-3"><i class="fas fa-cogs me-1"></i>Acciones</th>
                            </tr>
                        </thead>
                        <tbody id="tablaProductos" class="table-group-divider"></tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="productoModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="modalTitle">Producto</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div id="formErrors" class="alert alert-danger d-none"></div>
                    <form id="formProducto" novalidate onsubmit="validarYGuardar(); return false;">
                        <input type="hidden" id="productoId">
                        
                        <div class="mb-4">
                            <label class="form-label fw-bold text-primary">
                                <i class="fas fa-tag me-2"></i>Nombre del Producto *
                            </label>
                            <input type="text" id="nombre" class="form-control form-control-lg" placeholder="Ej: Laptop Dell Inspiron 15" maxlength="100" required>
                            <div id="errorNombre" class="text-danger small mt-1 d-none">Este campo es requerido y debe tener máximo 100 caracteres.</div>
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-bold text-primary">
                                <i class="fas fa-align-left me-2"></i>Descripción *
                            </label>
                            <textarea id="descripcion" class="form-control" rows="3" placeholder="Descripción detallada del producto" maxlength="255" required></textarea>
                            <div id="errorDescripcion" class="text-danger small mt-1 d-none">Este campo es requerido y debe tener máximo 255 caracteres.</div>
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-bold text-primary">
                                <i class="fas fa-sitemap me-2"></i>Subcategoría *
                            </label>
                            <input type="text" id="subcategoria" class="form-control" placeholder="Ej: Electrónicos, Ropa, Hogar" maxlength="50" required>
                            <div id="errorSubcategoria" class="text-danger small mt-1 d-none">Este campo es requerido y debe tener máximo 50 caracteres.</div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-4">
                                <label class="form-label fw-bold text-primary">
                                    <i class="fas fa-dollar-sign me-2"></i>Precio Unitario * $
                                </label>
                                <input type="number" id="precio" class="form-control" placeholder="0.00" step="0.01" min="0" max="999999.99" required>
                                <div id="errorPrecio" class="text-danger small mt-1 d-none">Ingrese un precio válido (máximo 999,999.99).</div>
                            </div>
                            <div class="col-md-6 mb-4">
                                <label class="form-label fw-bold text-primary">
                                    <i class="fas fa-calculator me-2"></i>Precio por Cantidad * $
                                </label>
                                <input type="number" id="precioxcantidad" class="form-control" placeholder="0.00" step="0.01" min="0" max="999999.99" required>
                                <div id="errorPrecioxcantidad" class="text-danger small mt-1 d-none">Ingrese un precio válido (máximo 999,999.99).</div>
                            </div>
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-bold text-primary">
                                <i class="fas fa-toggle-on me-2"></i>Estado del Producto *
                            </label>
                            <select id="estado" class="form-select form-select-lg" required>
                                <option value="">Seleccionar estado</option>
                                <option value="activo">🟢 Activo - Disponible para venta</option>
                                <option value="inactivo">🔴 Inactivo - No disponible</option>
                            </select>
                            <div id="errorEstado" class="text-danger small mt-1 d-none">Debe seleccionar un estado para el producto.</div>
                        </div>
                    </form>
                </div>
                <div class="modal-footer border-0">
                    <button type="button" class="btn btn-secondary btn-lg px-4" data-bs-dismiss="modal">
                        <i class="fas fa-times me-2"></i>Cancelar
                    </button>
                    <button type="submit" class="btn btn-success btn-lg px-4" form="formProducto">
                        <i class="fas fa-save me-2"></i>Guardar Producto
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Confirmación eliminar -->
    <div class="modal fade" id="confirmDeleteModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title"><i class="fas fa-triangle-exclamation text-danger me-2"></i>Eliminar producto</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="text-muted">Esta acción no se puede deshacer.</div>
                    <div class="mt-3">
                        <div class="fw-semibold" id="deleteNombre">Producto</div>
                        <div class="small text-muted" id="deleteDescripcion"></div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary btn-modern" data-bs-dismiss="modal">Cancelar</button>
                    <button id="btnConfirmDelete" type="button" class="btn btn-danger btn-modern">
                        <span class="btn-label"><i class="fas fa-trash me-1"></i>Eliminar</span>
                        <span class="btn-spinner d-none"><span class="spinner-border spinner-border-sm me-2" aria-hidden="true"></span>Eliminando...</span>
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Toasts -->
    <div class="toast-container position-fixed top-0 end-0 p-3" style="z-index: 2000;">
        <div id="appToast" class="toast align-items-center text-bg-dark border-0" role="alert" aria-live="assertive" aria-atomic="true">
            <div class="d-flex">
                <div class="toast-body" id="toastBody">Listo</div>
                <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    @if (!app()->environment('testing'))
        @vite(['resources/js/productos.js'])
    @endif
</body>
</html>