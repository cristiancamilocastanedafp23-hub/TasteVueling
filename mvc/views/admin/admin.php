<link rel="stylesheet" href="assets/css/admin.css">

<!-- Inputs ocultos para sincronizar la sesión PHP con sessionStorage -->
<input type="hidden" id="sesionId" value="<?= htmlspecialchars($_SESSION['usuario']['id'] ?? $_SESSION['usuario_id'] ?? '') ?>">
<input type="hidden" id="sesionNombre" value="<?= htmlspecialchars($_SESSION['usuario']['nombre'] ?? $_SESSION['usuario_nombre'] ?? '') ?>">
<input type="hidden" id="sesionRol" value="<?= htmlspecialchars($_SESSION['usuario']['rol'] ?? $_SESSION['usuario_rol'] ?? '') ?>">
<div class="admin-wrapper">
    <div class="admin-header d-flex justify-content-between align-items-center mb-3">
        <div>
            <h1 class="vueling mb-0">PANEL DE ADMINISTRACIÓN · TASTEVUELING</h1>
            <p class="sourceSans text-muted mb-0">Gestión interna de productos, carta, ofertas, pedidos y clientes</p>
        </div>
        <p id="mensaje" class="admin-toast sourceSans fw-bold mb-0"></p>
    </div>

    <!-- ================= LOGIN DEL PANEL ================= -->
    <div id="vistaLogin" class="admin-card mx-auto my-5" style="max-width: 420px;">
        <h3 class="vueling mb-3">ACCESO ADMINISTRADOR</h3>
        <form id="formLogin" class="sourceSans">
            <div class="mb-3">
                <label class="form-label fw-bold">Correo electrónico</label>
                <input type="email" id="emailLogin" class="form-control" required>
            </div>
            <div class="mb-3">
                <label class="form-label fw-bold">Contraseña</label>
                <input type="password" id="passLogin" class="form-control" required>
            </div>
            <button type="submit" class="btn-vueling w-100 vueling">Entrar</button>
        </form>
    </div>

    <!-- ================= PANEL PRINCIPAL ================= -->
    <div id="vistaPanel" hidden>
        <!-- Botonera de pestañas -->
        <div class="d-flex flex-wrap gap-2 mb-4 vueling">
            <button type="button" class="btn-vista btn-vueling-tab btn-vueling-activo" data-vista="secProductos">Productos</button>
            <button type="button" class="btn-vista btn-vueling-tab" data-vista="secCategorias">Categorías</button>
            <button type="button" class="btn-vista btn-vueling-tab" data-vista="secPedidos">Pedidos</button>
            <button type="button" class="btn-vista btn-vueling-tab" data-vista="secUsuarios">Usuarios</button>
            <button type="button" class="btn-vista btn-vueling-tab" data-vista="secIngredientes">Ingredientes</button>
            <button type="button" class="btn-vista btn-vueling-tab" data-vista="secProdIng">Ingredientes por Plato</button>
            <button type="button" class="btn-vista btn-vueling-tab" data-vista="secOfertas">Ofertas</button>
        </div>
        <div class="sourceSans">
            <!-- ================= 1. PRODUCTOS ================= -->
            <section id="secProductos" class="bloque-vista admin-card">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h4 class="vueling mb-0">PRODUCTOS</h4>
                    <button type="button" id="btnNuevoProducto" class="btn-vueling btn-sm">+ Limpiar / Nuevo</button>
                </div>

                <form id="formProducto" class="admin-subform row g-2 mb-4">
                    <input type="hidden" id="prodId">
                    <div class="col-md-3">
                        <label class="form-label fw-bold">Nombre</label>
                        <input type="text" id="prodNombre" class="form-control" required>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label fw-bold">Categoría</label>
                        <select id="prodCat" class="form-select" required></select>
                    </div>
                    <div class="col-md-2">
                        <label class="form-label fw-bold">Tipo</label>
                        <select id="prodTipo" class="form-select">
                            <option value="1">Plato (1)</option>
                            <option value="2">Postre (2)</option>
                            <option value="3">Bebida (3)</option>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <label class="form-label fw-bold">Precio (€)</label>
                        <input type="number" step="0.01" id="prodPrecio" class="form-control" required>
                    </div>
                    <div class="col-md-2">
                        <label class="form-label fw-bold">Estado</label>
                        <select id="prodActivo" class="form-select">
                            <option value="1">Activo</option>
                            <option value="0">Oculto</option>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-bold">Imagen</label>
                        <input type="text" id="prodImagen" class="form-control" placeholder="plato.png">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-bold">Descripción</label>
                        <input type="text" id="prodDesc" class="form-control">
                    </div>
                    <div class="col-md-2 d-flex align-items-end">
                        <button type="submit" class="btn-vueling w-100">Guardar</button>
                    </div>
                </form>

                <!-- Filtros y orden -->
                <div class="row g-2 mb-3">
                    <div class="col-md-1"><input type="number" id="filtroProdId" class="form-control form-control-sm" placeholder="ID"></div>
                    <div class="col-md-3"><input type="text" id="filtroProdNombre" class="form-control form-control-sm" placeholder="Filtrar por nombre..."></div>
                    <div class="col-md-2"><select id="filtroProdCat" class="form-select form-select-sm"></select></div>
                    <div class="col-md-2"><input type="number" step="0.01" id="filtroProdPrecioMax" class="form-control form-control-sm" placeholder="Precio máx €"></div>
                    <div class="col-md-2">
                        <select id="filtroActivoProd" class="form-select form-select-sm">
                            <option value="todos">Estado: Todos</option>
                            <option value="1">Activos</option>
                            <option value="0">Ocultos</option>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <select id="ordenProductos" class="form-select form-select-sm">
                            <option value="id_asc">ID Asc</option>
                            <option value="id_desc">ID Desc</option>
                            <option value="nombre_asc">Nombre A-Z</option>
                            <option value="nombre_desc">Nombre Z-A</option>
                            <option value="precio_asc">Precio Asc</option>
                            <option value="precio_desc">Precio Desc</option>
                            <option value="categoria_asc">Categoría</option>
                        </select>
                    </div>
                </div>

                <div class="table-responsive">
                    <table class="table table-hover align-middle admin-table">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Nombre</th>
                                <th>Categoría</th>
                                <th>Tipo</th>
                                <th>Precio</th>
                                <th>Estado</th>
                                <th>Acciones</th>
                            </tr>
                        </thead>
                        <tbody id="tablaProductos"></tbody>
                    </table>
                </div>
            </section>

            <!-- ================= 2. CATEGORÍAS ================= -->
            <section id="secCategorias" class="bloque-vista admin-card" hidden>
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h4 class="vueling mb-0">CATEGORÍAS</h4>
                    <button type="button" id="btnNuevaCategoria" class="btn-vueling btn-sm">+ Limpiar / Nueva</button>
                </div>

                <form id="formCategoria" class="admin-subform row g-2 mb-4">
                    <input type="hidden" id="catId">
                    <div class="col-md-3">
                        <label class="form-label fw-bold">Nombre</label>
                        <input type="text" id="catNombre" class="form-control" required>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label fw-bold">Descripción</label>
                        <input type="text" id="catDesc" class="form-control">
                    </div>
                    <div class="col-md-2">
                        <label class="form-label fw-bold">Precio (€)</label>
                        <input type="number" step="0.01" id="catPrecio" class="form-control" value="0">
                    </div>
                    <div class="col-md-2">
                        <label class="form-label fw-bold">Imagen</label>
                        <input type="text" id="catImagen" class="form-control">
                    </div>
                    <div class="col-md-1">
                        <label class="form-label fw-bold">Estado</label>
                        <select id="catActiva" class="form-select">
                            <option value="1">Activa</option>
                            <option value="0">Oculta</option>
                        </select>
                    </div>
                    <div class="col-md-1 d-flex align-items-end">
                        <button type="submit" class="btn-vueling w-100">Guardar</button>
                    </div>
                </form>

                <table class="table table-hover align-middle admin-table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Nombre</th>
                            <th>Descripción</th>
                            <th>Precio</th>
                            <th>Estado</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody id="tablaCategorias"></tbody>
                </table>
            </section>

            <!-- ================= 3. INGREDIENTES ================= -->
            <section id="secIngredientes" class="bloque-vista admin-card" hidden>
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h4 class="vueling mb-0">INGREDIENTES</h4>
                    <button type="button" id="btnNuevoIngrediente" class="btn-vueling btn-sm">+ Limpiar / Nuevo</button>
                </div>

                <form id="formIngrediente" class="admin-subform row g-2 mb-3">
                    <input type="hidden" id="ingId">
                    <div class="col-md-5">
                        <label class="form-label fw-bold">Nombre</label>
                        <input type="text" id="ingNombre" class="form-control" required>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label fw-bold">Precio Extra (€)</label>
                        <input type="number" step="0.01" id="ingPrecio" class="form-control" value="0.00" required>
                    </div>
                    <div class="col-md-2">
                        <label class="form-label fw-bold">Estado</label>
                        <select id="ingActivo" class="form-select">
                            <option value="1">Activado</option>
                            <option value="0">Oculto</option>
                        </select>
                    </div>
                    <div class="col-md-2 d-flex align-items-end">
                        <button type="submit" class="btn-vueling w-100">Guardar</button>
                    </div>
                </form>

                <input type="text" id="buscadorIngredientes" class="form-control form-control-sm mb-3" placeholder="Buscar ingrediente por nombre...">

                <table class="table table-hover align-middle admin-table">
                    <thead>
                        <tr>
                            <th>Estado</th>
                            <th>ID</th>
                            <th>Nombre</th>
                            <th>Precio Extra</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody id="tablaIngredientes"></tbody>
                </table>
            </section>

            <!-- ================= 4. INGREDIENTES POR PLATO ================= -->
            <section id="secProdIng" class="bloque-vista admin-card" hidden>
                <h4 class="vueling mb-3">INGREDIENTES POR PLATO</h4>

                <div class="admin-subform row g-2 align-items-end mb-4">
                    <div class="col-md-4">
                        <label class="form-label fw-bold">Seleccionar plato</label>
                        <select id="selectPlatoIng" class="form-select"></select>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label fw-bold">Ingrediente</label>
                        <select id="selectIngredienteAsignar" class="form-select"></select>
                    </div>
                    <div class="col-md-2">
                        <label class="form-label fw-bold">Tipo</label>
                        <select id="tipoIngAsignar" class="form-select">
                            <option value="base">Base</option>
                            <option value="incluido" selected>Incluido</option>
                            <option value="extra">Extra</option>
                        </select>
                    </div>
                    <div class="col-md-1">
                        <label class="form-label fw-bold">Cant.</label>
                        <input type="number" step="0.01" id="cantidadIngAsignar" class="form-control" value="1">
                    </div>
                    <div class="col-md-2">
                        <button type="button" id="btnAsignarIngrediente" class="btn-vueling w-100">Asignar</button>
                    </div>
                </div>

                <table class="table table-hover align-middle admin-table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Ingrediente</th>
                            <th>Tipo</th>
                            <th>Precio Extra</th>
                            <th>Cantidad</th>
                            <th>Estado</th>
                            <th>Acción</th>
                        </tr>
                    </thead>
                    <tbody id="tablaProdIng"></tbody>
                </table>
            </section>

            <!-- ================= 5. PEDIDOS ================= -->
            <section id="secPedidos" class="bloque-vista admin-card" hidden>
                <h4 class="vueling mb-3">PEDIDOS</h4>

                <div class="row g-2 mb-3">
                    <div class="col-md-2"><input type="number" id="filtroPedId" class="form-control form-control-sm" placeholder="ID Pedido"></div>
                    <div class="col-md-3"><input type="text" id="filtroPedCliente" class="form-control form-control-sm" placeholder="Cliente..."></div>
                    <div class="col-md-2">
                        <select id="filtroPedEstado" class="form-select form-select-sm">
                            <option value="todos">Estado: Todos</option>
                            <option value="pendiente">Pendiente</option>
                            <option value="preparando">Preparando</option>
                            <option value="enviado">Enviado</option>
                            <option value="entregado">Entregado</option>
                            <option value="cancelado">Cancelado</option>
                        </select>
                    </div>
                    <div class="col-md-2"><input type="number" step="0.01" id="filtroPedTotalMin" class="form-control form-control-sm" placeholder="Total mín €"></div>
                    <div class="col-md-3">
                        <select id="ordenPedidos" class="form-select form-select-sm">
                            <option value="fecha_desc">Más recientes</option>
                            <option value="fecha_asc">Más antiguos</option>
                            <option value="id_desc">ID Desc</option>
                            <option value="id_asc">ID Asc</option>
                            <option value="total_desc">Total Desc</option>
                            <option value="total_asc">Total Asc</option>
                            <option value="estado_asc">Estado</option>
                            <option value="cliente_asc">Cliente A-Z</option>
                        </select>
                    </div>
                </div>

                <table class="table table-hover align-middle admin-table mb-4">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Cliente</th>
                            <th>Fecha</th>
                            <th>Estado</th>
                            <th>Pago</th>
                            <th>Total</th>
                            <th>Acción</th>
                        </tr>
                    </thead>
                    <tbody id="tablaPedidos"></tbody>
                </table>

                <!-- Caja editar pedido y sus líneas -->
                <div id="cajaEditarPedido" class="admin-subform" hidden>
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h5 id="tituloEditarPedido" class="vueling mb-0"></h5>
                        <button type="button" id="btnCerrarEditarPedido" class="btn btn-outline-secondary btn-sm">Cerrar</button>
                    </div>

                    <form id="formPedido" class="row g-2 align-items-end mb-4">
                        <input type="hidden" id="pedId">
                        <div class="col-md-3">
                            <label class="form-label fw-bold">Estado pedido</label>
                            <select id="pedEstado" class="form-select">
                                <option value="pendiente">Pendiente</option>
                                <option value="preparando">Preparando</option>
                                <option value="enviado">Enviado</option>
                                <option value="entregado">Entregado</option>
                                <option value="cancelado">Cancelado</option>
                            </select>
                        </div>
                        <div class="col-md-2">
                            <label class="form-label fw-bold">Estado pago</label>
                            <select id="pedEstadoPago" class="form-select">
                                <option value="pagado">Pagado</option>
                            </select>
                        </div>
                        <div class="col-md-2">
                            <label class="form-label fw-bold">Subtotal (€)</label>
                            <input type="text" id="pedSubtotal" class="form-control" readonly>
                        </div>
                        <div class="col-md-2">
                            <label class="form-label fw-bold">Descuento (€)</label>
                            <input type="number" step="0.01" id="pedDescuento" class="form-control">
                        </div>
                        <div class="col-md-2">
                            <label class="form-label fw-bold">Total (€)</label>
                            <input type="text" id="pedTotal" class="form-control fw-bold" readonly>
                        </div>
                        <div class="col-md-1">
                            <button type="submit" class="btn-vueling w-100">Guardar</button>
                        </div>
                    </form>

                    <div class="row g-2 align-items-end mb-3">
                        <div class="col-md-7">
                            <label class="form-label fw-bold">Añadir producto al pedido</label>
                            <select id="selectPlatoPedido" class="form-select"></select>
                        </div>
                        <div class="col-md-2">
                            <label class="form-label fw-bold">Cantidad</label>
                            <input type="number" min="1" value="1" id="cantidadPlatoPedido" class="form-control">
                        </div>
                        <div class="col-md-3">
                            <button type="button" id="btnAgregarPlatoPedido" class="btn-vueling w-100">+ Añadir producto</button>
                        </div>
                    </div>

                    <table class="table table-sm admin-table">
                        <thead>
                            <tr>
                                <th>Producto</th>
                                <th>Cantidad</th>
                                <th>Precio Ud.</th>
                                <th>Subtotal</th>
                                <th>Acción</th>
                            </tr>
                        </thead>
                        <tbody id="tablaLineasPedido"></tbody>
                    </table>
                </div>
            </section>

            <!-- ================= 6. USUARIOS ================= -->
            <section id="secUsuarios" class="bloque-vista admin-card" hidden>
                <h4 class="vueling mb-3">USUARIOS</h4>

                <table class="table table-hover align-middle admin-table mb-4">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Nombre completo</th>
                            <th>Email</th>
                            <th>Rol</th>
                            <th>Puntos</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody id="tablaUsuarios"></tbody>
                </table>

                <!-- Ficha detalle usuario -->
                <div id="cajaDetalleUsuario" class="admin-subform mb-4" hidden>
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <h5 id="tituloDetalleUsuario" class="vueling mb-0"></h5>
                        <button type="button" id="btnCerrarDetalleUsuario" class="btn btn-outline-secondary btn-sm">Cerrar</button>
                    </div>
                    <p id="usuInfoExtra" class="text-muted small mb-3"></p>

                    <form id="formUsuarioDetalle" class="row g-2">
                        <input type="hidden" id="usuId">
                        <div class="col-md-4">
                            <label class="form-label fw-bold">Nombre</label>
                            <input type="text" id="usuNombre" class="form-control" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-bold">Primer apellido</label>
                            <input type="text" id="usuApellido1" class="form-control">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-bold">Segundo apellido</label>
                            <input type="text" id="usuApellido2" class="form-control">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-bold">Email</label>
                            <input type="email" id="usuEmail" class="form-control" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-bold">Nueva contraseña (opcional)</label>
                            <input type="password" id="usuPassword" class="form-control" placeholder="Dejar vacío para mantener">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-bold">Teléfono</label>
                            <input type="text" id="usuTelefono" class="form-control">
                        </div>
                        <div class="col-md-5">
                            <label class="form-label fw-bold">Dirección</label>
                            <input type="text" id="usuDireccion" class="form-control">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label fw-bold">Ciudad</label>
                            <input type="text" id="usuCiudad" class="form-control">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-bold">Fecha nacimiento</label>
                            <input type="date" id="usuFechaNac" class="form-control">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label fw-bold">Rol</label>
                            <select id="usuRol" class="form-select">
                                <option value="cliente">Cliente</option>
                                <option value="admin">Admin</option>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label fw-bold">Puntos</label>
                            <input type="number" id="usuPuntos" class="form-control">
                        </div>
                        <div class="col-md-6 d-flex align-items-end">
                            <button type="submit" class="btn-vueling w-100">Guardar cambios del usuario</button>
                        </div>
                    </form>
                </div>

                <!-- Historial de pedidos del usuario -->
                <div id="cajaPedidosUsuario" class="admin-subform" hidden>
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h5 id="tituloPedidosUsuario" class="vueling mb-0"></h5>
                        <button type="button" id="btnCerrarPedidosUsuario" class="btn btn-outline-secondary btn-sm">Cerrar</button>
                    </div>
                    <table class="table table-sm admin-table">
                        <thead>
                            <tr>
                                <th>Pedido</th>
                                <th>Fecha</th>
                                <th>Estado</th>
                                <th>Pago</th>
                                <th>Total</th>
                            </tr>
                        </thead>
                        <tbody id="tablaPedidosUsuario"></tbody>
                    </table>
                </div>
            </section>
        </div>
    </div>

    <!-- ================= 8. OFERTAS (SOLO CONSULTA Y EDICIÓN) ================= -->
            <section id="secOfertas" class="bloque-vista admin-card" hidden>
                <h4 class="vueling mb-3">OFERTAS</h4>

                <!-- Formulario oculto: solo se abre al pulsar Editar en una oferta -->
                <div id="cajaEditarOferta" class="admin-subform mb-4" hidden>
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h5 id="tituloEditarOferta" class="vueling mb-0">Editando oferta</h5>
                        <button type="button" id="btnCerrarEditarOferta" class="btn btn-outline-secondary btn-sm">Cancelar</button>
                    </div>

                    <form id="formOferta" class="row g-2">
                        <input type="hidden" id="ofId">
                        <div class="col-md-3">
                            <label class="form-label fw-bold">Nombre</label>
                            <input type="text" id="ofNombre" class="form-control" required>
                        </div>
                        <div class="col-md-2">
                            <label class="form-label fw-bold">Tipo</label>
                            <select id="ofTipo" class="form-select">
                                <option value="descuento">Descuento (%)</option>
                                <option value="puntos">Puntos</option>
                            </select>
                        </div>
                        <div class="col-md-2">
                            <label class="form-label fw-bold">Valor</label>
                            <input type="number" step="0.01" id="ofValor" class="form-control">
                        </div>
                        <div class="col-md-2">
                            <label class="form-label fw-bold">Código</label>
                            <input type="text" id="ofCodigo" class="form-control">
                        </div>
                        <div class="col-md-2">
                            <label class="form-label fw-bold">Puntos necesarios</label>
                            <input type="number" id="ofPuntos" class="form-control" value="0">
                        </div>
                        <div class="col-md-1">
                            <label class="form-label fw-bold">Estado</label>
                            <select id="ofActiva" class="form-select">
                                <option value="1">Activa</option>
                                <option value="0">Oculta</option>
                            </select>
                        </div>
                        <div class="col-md-7">
                            <label class="form-label fw-bold">Descripción</label>
                            <input type="text" id="ofDesc" class="form-control">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label fw-bold">Fecha fin</label>
                            <input type="datetime-local" id="ofFechaFin" class="form-control">
                        </div>
                        <div class="col-md-2 d-flex align-items-end">
                            <button type="submit" class="btn-vueling w-100">Guardar</button>
                        </div>
                    </form>
                </div>

                <table class="table table-hover align-middle admin-table mb-4">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Nombre</th>
                            <th>Código</th>
                            <th>Valor</th>
                            <th>Puntos</th>
                            <th>Estado</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody id="tablaOfertas"></tbody>
                </table>

                <!-- Detalle de oferta y productos vinculados -->
                <div id="cajaDetalleOferta" class="admin-subform" hidden>
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <h5 id="tituloDetalleOferta" class="vueling mb-0"></h5>
                        <button type="button" id="btnCerrarDetalleOferta" class="btn btn-outline-secondary btn-sm">Cerrar</button>
                    </div>
                    <div id="contenidoDetalleOferta" class="mb-3"></div>

                    <div class="row g-2 align-items-end mb-3">
                        <input type="hidden" id="ofProdOfertaId">
                        <div class="col-md-9">
                            <label class="form-label fw-bold">Vincular producto a esta oferta</label>
                            <select id="selectPlatoOferta" class="form-select"></select>
                        </div>
                        <div class="col-md-3">
                            <button type="button" id="btnAsignarProdOferta" class="btn-vueling w-100">+ Vincular producto</button>
                        </div>
                    </div>

                    <table class="table table-sm admin-table">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Producto vinculado</th>
                                <th>Acción</th>
                            </tr>
                        </thead>
                        <tbody id="tablaProductosOferta"></tbody>
                    </table>
                </div>
            </section>
</div>

<script src="assets/js/admin/app.js"></script>