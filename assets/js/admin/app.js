// =========================================================================
// 1. PRODUCTOS
// =========================================================================
class Productos {
    constructor() {
        this.lista = [];
        this.categorias = [];
    }

    obtenerDatos() {
        const adminSesion = JSON.parse(sessionStorage.getItem('admin_sesion'));
        const orden = document.getElementById('ordenProductos').value;

        fetch('index.php?controller=admin&action=api&recurso=productos&orden=' + orden, {
            headers: { 'rol': adminSesion.rol }
        })
        .then(res => res.json())
        .then(datos => {
            this.lista = datos.productos;
            this.categorias = datos.categorias;
            this.cargarSelectorCategorias();
            this.renderizarTabla();
        });
    }

    cargarSelectorCategorias() {
        const selectForm = document.getElementById('prodCat');
        const selectFiltro = document.getElementById('filtroProdCat');
        const valorFiltroAntes = selectFiltro.value;

        selectForm.innerHTML = '';
        selectFiltro.innerHTML = '<option value="todas">Categoría: Todas</option>';

        this.categorias.forEach(c => {
            selectForm.innerHTML += '<option value="' + c.id + '">' + c.id + ' - ' + c.nombre + '</option>';
            selectFiltro.innerHTML += '<option value="' + c.id + '">' + c.nombre + '</option>';
        });

        if (valorFiltroAntes != '') {
            selectFiltro.value = valorFiltroAntes;
        }
    }

    renderizarTabla() {
        const tabla = document.getElementById('tablaProductos');

        const fId = document.getElementById('filtroProdId').value;
        const fNombre = document.getElementById('filtroProdNombre').value.toLowerCase();
        const fCat = document.getElementById('filtroProdCat').value;
        const fPrecioMax = document.getElementById('filtroProdPrecioMax').value;
        const fEstado = document.getElementById('filtroActivoProd').value;

        const filtrados = this.lista.filter(p => {
            if (fId != '' && p.id != fId) return false;
            if (fNombre != '' && !p.nombre.toLowerCase().includes(fNombre)) return false;
            if (fCat != 'todas' && p.categoria_id != fCat) return false;
            if (fPrecioMax != '' && parseFloat(p.precio) > parseFloat(fPrecioMax)) return false;
            if (fEstado != 'todos' && p.activo != fEstado) return false;
            return true;
        });

        tabla.innerHTML = '';

        filtrados.forEach(p => {
            const esActivo = p.activo == 1;
            const textoEstado = esActivo ? 'Activo' : 'Oculto';
            const colorEstado = esActivo ? 'text-success fw-bold' : 'text-secondary';
            const textoBoton = esActivo ? 'Ocultar' : 'Activar';
            const claseBoton = esActivo ? 'btn-outline-secondary' : 'btn-outline-success';
            const nuevoEstado = esActivo ? 0 : 1;

            let textoTipo = 'Plato';
            if (p.tipo_id == 2) textoTipo = 'Postre';
            if (p.tipo_id == 3) textoTipo = 'Bebida';

            const tr = document.createElement('tr');
            tr.innerHTML =
                '<td>' + p.id + '</td>' +
                '<td>' + p.nombre + '</td>' +
                '<td>' + p.categoria_nombre + '</td>' +
                '<td>' + textoTipo + '</td>' +
                '<td>' + p.precio + ' €</td>' +
                '<td class="' + colorEstado + '">' + textoEstado + '</td>' +
                '<td>' +
                    '<button type="button" class="btn btn-warning btn-sm me-1 btn-editar">Editar</button>' +
                    '<button type="button" class="btn ' + claseBoton + ' btn-sm me-1 btn-estado">' + textoBoton + '</button>' +
                    '<button type="button" class="btn btn-danger btn-sm btn-borrar">Eliminar</button>' +
                '</td>';

            tr.querySelector('.btn-editar').addEventListener('click', () => {
                document.getElementById('prodId').value = p.id;
                document.getElementById('prodNombre').value = p.nombre;
                document.getElementById('prodCat').value = p.categoria_id;
                document.getElementById('prodTipo').value = p.tipo_id || 1;
                document.getElementById('prodPrecio').value = p.precio;
                document.getElementById('prodImagen').value = p.imagen || '';
                document.getElementById('prodDesc').value = p.descripcion || '';
                document.getElementById('prodActivo').value = p.activo;
                document.getElementById('prodNombre').focus();
            });

            tr.querySelector('.btn-estado').addEventListener('click', () => {
                this.editar({
                    id: p.id,
                    nombre: p.nombre,
                    categoria_id: p.categoria_id,
                    tipo_id: p.tipo_id || 1,
                    precio: p.precio,
                    imagen: p.imagen,
                    descripcion: p.descripcion,
                    activo: nuevoEstado
                });
            });

            tr.querySelector('.btn-borrar').addEventListener('click', () => {
                if (confirm('¿Seguro que quieres eliminar ' + p.nombre + '?')) {
                    this.borrar(p.id);
                }
            });

            tabla.append(tr);
        });
    }

    crear(datos) {
        const adminSesion = JSON.parse(sessionStorage.getItem('admin_sesion'));
        fetch('index.php?controller=admin&action=api&recurso=productos', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json', 'rol': adminSesion.rol },
            body: JSON.stringify(datos)
        })
        .then(res => res.json())
        .then(() => {
            mostrarAviso('Producto creado');
            document.getElementById('formProducto').reset();
            this.obtenerDatos();
        });
    }

    editar(datos) {
        const adminSesion = JSON.parse(sessionStorage.getItem('admin_sesion'));
        fetch('index.php?controller=admin&action=api&recurso=productos', {
            method: 'PUT',
            headers: { 'Content-Type': 'application/json', 'rol': adminSesion.rol },
            body: JSON.stringify(datos)
        })
        .then(res => res.json())
        .then(() => {
            mostrarAviso('Producto actualizado');
            document.getElementById('formProducto').reset();
            document.getElementById('prodId').value = '';
            this.obtenerDatos();
        });
    }

    borrar(id) {
        const adminSesion = JSON.parse(sessionStorage.getItem('admin_sesion'));
        fetch('index.php?controller=admin&action=api&recurso=productos', {
            method: 'DELETE',
            headers: { 'Content-Type': 'application/json', 'rol': adminSesion.rol },
            body: JSON.stringify({ id: id })
        })
        .then(res => res.json())
        .then(() => {
            mostrarAviso('Producto eliminado');
            this.obtenerDatos();
        });
    }
}

// =========================================================================
// 2. CATEGORÍAS
// =========================================================================
class Categorias {
    constructor() {
        this.lista = [];
    }

    obtenerDatos() {
        const adminSesion = JSON.parse(sessionStorage.getItem('admin_sesion'));
        fetch('index.php?controller=admin&action=api&recurso=categorias', {
            headers: { 'rol': adminSesion.rol }
        })
        .then(res => res.json())
        .then(datos => {
            this.lista = datos.categorias;
            this.renderizarTabla();
        });
    }

    renderizarTabla() {
        const tabla = document.getElementById('tablaCategorias');
        tabla.innerHTML = '';

        this.lista.forEach(c => {
            const esActiva = c.activa == 1;
            const textoEstado = esActiva ? 'Activa' : 'Oculta';
            const colorEstado = esActiva ? 'text-success fw-bold' : 'text-secondary';
            const textoBoton = esActiva ? 'Ocultar' : 'Activar';
            const claseBoton = esActiva ? 'btn-outline-secondary' : 'btn-outline-success';
            const nuevoEstado = esActiva ? 0 : 1;

            const tr = document.createElement('tr');
            tr.innerHTML =
                '<td>' + c.id + '</td>' +
                '<td>' + c.nombre + '</td>' +
                '<td>' + (c.descripcion || '-') + '</td>' +
                '<td>' + (c.precio || 0) + ' €</td>' +
                '<td class="' + colorEstado + '">' + textoEstado + '</td>' +
                '<td>' +
                    '<button type="button" class="btn btn-warning btn-sm me-2 btn-editar">Editar</button>' +
                    '<button type="button" class="btn ' + claseBoton + ' btn-sm btn-estado">' + textoBoton + '</button>' +
                '</td>';

            tr.querySelector('.btn-editar').addEventListener('click', () => {
                document.getElementById('catId').value = c.id;
                document.getElementById('catNombre').value = c.nombre;
                document.getElementById('catDesc').value = c.descripcion || '';
                document.getElementById('catPrecio').value = c.precio || 0;
                document.getElementById('catImagen').value = c.imagen || '';
                document.getElementById('catActiva').value = c.activa;
                document.getElementById('catNombre').focus();
            });

            tr.querySelector('.btn-estado').addEventListener('click', () => {
                this.editar({
                    id: c.id,
                    nombre: c.nombre,
                    descripcion: c.descripcion,
                    precio: c.precio || 0,
                    imagen: c.imagen || '',
                    activa: nuevoEstado
                });
            });

            tabla.append(tr);
        });
    }

    crear(datos) {
        const adminSesion = JSON.parse(sessionStorage.getItem('admin_sesion'));
        fetch('index.php?controller=admin&action=api&recurso=categorias', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json', 'rol': adminSesion.rol },
            body: JSON.stringify(datos)
        })
        .then(res => res.json())
        .then(() => {
            mostrarAviso('Categoría creada');
            document.getElementById('formCategoria').reset();
            this.obtenerDatos();
            admin.productos.obtenerDatos();
        });
    }

    editar(datos) {
        const adminSesion = JSON.parse(sessionStorage.getItem('admin_sesion'));
        fetch('index.php?controller=admin&action=api&recurso=categorias', {
            method: 'PUT',
            headers: { 'Content-Type': 'application/json', 'rol': adminSesion.rol },
            body: JSON.stringify(datos)
        })
        .then(res => res.json())
        .then(() => {
            mostrarAviso('Categoría actualizada');
            document.getElementById('formCategoria').reset();
            document.getElementById('catId').value = '';
            this.obtenerDatos();
            admin.productos.obtenerDatos();
        });
    }
}

// =========================================================================
// 3. PEDIDOS
// =========================================================================
class Pedidos {
    constructor() {
        this.lista = [];
    }

    obtenerDatos(mantenerPedidoId = null) {
        const adminSesion = JSON.parse(sessionStorage.getItem('admin_sesion'));
        const orden = document.getElementById('ordenPedidos').value;

        fetch('index.php?controller=admin&action=api&recurso=pedidos&orden=' + orden, {
            headers: { 'rol': adminSesion.rol }
        })
        .then(res => res.json())
        .then(datos => {
            this.lista = datos.pedidos;
            this.renderizarTabla();

            if (mantenerPedidoId != null) {
                const pedidoActual = this.lista.find(p => p.id == mantenerPedidoId);
                if (pedidoActual) {
                    document.getElementById('pedSubtotal').value = pedidoActual.subtotal;
                    document.getElementById('pedTotal').value = pedidoActual.total;
                }
            }
        });
    }

    renderizarTabla() {
        const tabla = document.getElementById('tablaPedidos');

        const fId = document.getElementById('filtroPedId').value;
        const fCliente = document.getElementById('filtroPedCliente').value.toLowerCase();
        const fEstado = document.getElementById('filtroPedEstado').value;
        const fTotalMin = document.getElementById('filtroPedTotalMin').value;

        const filtrados = this.lista.filter(ped => {
            if (fId != '' && ped.id != fId) return false;
            if (fCliente != '' && !ped.usuario_nombre.toLowerCase().includes(fCliente)) return false;
            if (fEstado != 'todos' && ped.estado != fEstado) return false;
            if (fTotalMin != '' && parseFloat(ped.total) < parseFloat(fTotalMin)) return false;
            return true;
        });

        const sumaTotal = filtrados.reduce((acc, ped) => acc + parseFloat(ped.total || 0), 0);
        const resumenEl = document.getElementById('resumenTotalPedidos');
        if (resumenEl) {
            resumenEl.textContent = 'Mostrando ' + filtrados.length + ' pedidos · Total acumulado: ' + sumaTotal.toFixed(2) + ' €';
        }

        tabla.innerHTML = '';

        filtrados.forEach(ped => {
            const tr = document.createElement('tr');
            tr.innerHTML =
                '<td>' + ped.id + '</td>' +
                '<td>' + ped.usuario_nombre + '</td>' +
                '<td>' + ped.fecha_pedido + '</td>' +
                '<td>' + ped.estado + '</td>' +
                '<td>' + ped.estado_pago + '</td>' +
                '<td>' + ped.total + ' €</td>' +
                '<td><button type="button" class="btn btn-warning btn-sm btn-editar">Editar pedido</button></td>';

            tr.querySelector('.btn-editar').addEventListener('click', () => {
                this.mostrarEdicion(ped);
            });

            tabla.append(tr);
        });
    }

    mostrarEdicion(ped) {
        document.getElementById('tituloEditarPedido').textContent = 'Editando pedido #' + ped.id + ' (' + ped.usuario_nombre + ')';
        document.getElementById('pedId').value = ped.id;
        document.getElementById('pedEstado').value = ped.estado;
        document.getElementById('pedEstadoPago').value = ped.estado_pago;
        document.getElementById('pedSubtotal').value = ped.subtotal;
        document.getElementById('pedDescuento').value = ped.descuento;
        document.getElementById('pedTotal').value = ped.total;

        const selPlatos = document.getElementById('selectPlatoPedido');
        selPlatos.innerHTML = admin.productos.lista
            .map(p => '<option value="' + p.id + '">' + p.nombre + ' (' + p.precio + ' €)</option>')
            .join('');

        document.getElementById('cajaEditarPedido').hidden = false;
        this.obtenerLineas(ped.id);
    }

    obtenerLineas(pedidoId) {
        const adminSesion = JSON.parse(sessionStorage.getItem('admin_sesion'));
        fetch('index.php?controller=admin&action=api&recurso=pedidos&pedido_id=' + pedidoId, {
            headers: { 'rol': adminSesion.rol }
        })
        .then(res => res.json())
        .then(datos => {
            const tabla = document.getElementById('tablaLineasPedido');
            tabla.innerHTML = '';

            if (datos.lineas.length == 0) {
                tabla.innerHTML = '<tr><td colspan="5" class="text-secondary">Este pedido no tiene productos.</td></tr>';
                return;
            }

            datos.lineas.forEach(l => {
                const tr = document.createElement('tr');
                tr.innerHTML =
                    '<td>' + (l.nombre_producto || 'Producto eliminado') + '</td>' +
                    '<td>' + l.cantidad + '</td>' +
                    '<td>' + l.precio_unitario + ' €</td>' +
                    '<td>' + l.subtotal + ' €</td>' +
                    '<td><button type="button" class="btn btn-outline-danger btn-sm btn-quitar-linea">Quitar</button></td>';

                tr.querySelector('.btn-quitar-linea').addEventListener('click', () => {
                    this.eliminarLinea(l.id, pedidoId);
                });

                tabla.append(tr);
            });
        });
    }

    anadirProducto(pedidoId, productoId, cantidad) {
        const adminSesion = JSON.parse(sessionStorage.getItem('admin_sesion'));
        fetch('index.php?controller=admin&action=api&recurso=pedidos', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json', 'rol': adminSesion.rol },
            body: JSON.stringify({ pedido_id: pedidoId, producto_id: productoId, cantidad: cantidad })
        })
        .then(res => res.json())
        .then(() => {
            mostrarAviso('Plato añadido al pedido');
            this.obtenerLineas(pedidoId);
            this.obtenerDatos(pedidoId);
        });
    }

    eliminarLinea(detalleId, pedidoId) {
        const adminSesion = JSON.parse(sessionStorage.getItem('admin_sesion'));
        fetch('index.php?controller=admin&action=api&recurso=pedidos', {
            method: 'DELETE',
            headers: { 'Content-Type': 'application/json', 'rol': adminSesion.rol },
            body: JSON.stringify({ detalle_id: detalleId, pedido_id: pedidoId })
        })
        .then(res => res.json())
        .then(() => {
            mostrarAviso('Plato quitado del pedido');
            this.obtenerLineas(pedidoId);
            this.obtenerDatos(pedidoId);
        });
    }

    actualizarPedido(datos) {
        const adminSesion = JSON.parse(sessionStorage.getItem('admin_sesion'));
        fetch('index.php?controller=admin&action=api&recurso=pedidos', {
            method: 'PUT',
            headers: { 'Content-Type': 'application/json', 'rol': adminSesion.rol },
            body: JSON.stringify(datos)
        })
        .then(res => res.json())
        .then(() => {
            mostrarAviso('Pedido actualizado');
            this.obtenerDatos(datos.id);
        });
    }
}

// =========================================================================
// 4. USUARIOS
// =========================================================================
class Usuarios {
    constructor() {
        this.lista = [];
    }

    obtenerDatos() {
        const adminSesion = JSON.parse(sessionStorage.getItem('admin_sesion'));
        fetch('index.php?controller=admin&action=api&recurso=usuarios', {
            headers: { 'rol': adminSesion.rol }
        })
        .then(res => res.json())
        .then(datos => {
            this.lista = datos.usuarios;
            this.renderizarTabla();
        });
    }

    renderizarTabla() {
        const tabla = document.getElementById('tablaUsuarios');
        tabla.innerHTML = '';

        this.lista.forEach(u => {
            const nombreCompleto = [u.nombre, u.apellido1, u.apellido2].filter(Boolean).join(' ');

            const tr = document.createElement('tr');
            tr.innerHTML =
                '<td>' + u.id + '</td>' +
                '<td>' + nombreCompleto + '</td>' +
                '<td>' + u.email + '</td>' +
                '<td>' + u.rol + '</td>' +
                '<td>' + u.puntos + ' PUNTOS</td>' +
                '<td>' +
                    '<button type="button" class="btn btn-info btn-sm me-2 btn-detalle">Detalle</button>' +
                    '<button type="button" class="btn btn-outline-warning btn-sm btn-pedidos">Ver pedidos</button>' +
                '</td>';

            tr.querySelector('.btn-detalle').addEventListener('click', () => {
                this.mostrarFicha(u);
            });

            tr.querySelector('.btn-pedidos').addEventListener('click', () => {
                this.mostrarHistorialPedidos(u.id, nombreCompleto);
            });

            tabla.append(tr);
        });
    }

    mostrarFicha(u) {
        document.getElementById('tituloDetalleUsuario').textContent = 'Detalle de usuario #' + u.id + ' - ' + u.nombre;
        document.getElementById('usuId').value = u.id;
        document.getElementById('usuNombre').value = u.nombre || '';
        document.getElementById('usuApellido1').value = u.apellido1 || '';
        document.getElementById('usuApellido2').value = u.apellido2 || '';
        document.getElementById('usuEmail').value = u.email || '';
        document.getElementById('usuPassword').value = '';
        document.getElementById('usuTelefono').value = u.telefono || '';
        document.getElementById('usuPuntos').value = u.puntos || 0;
        document.getElementById('usuRol').value = u.rol || 'cliente';
        document.getElementById('usuDireccion').value = u.direccion || '';
        document.getElementById('usuCiudad').value = u.ciudad || '';
        document.getElementById('usuFechaNac').value = u.fecha_nacimiento || '';
        document.getElementById('usuInfoExtra').textContent =
            'Registrado el: ' + (u.fecha_registro || '-') + ' | Hash actual: ' + (u.password || '-');

        document.getElementById('cajaDetalleUsuario').hidden = false;
    }

    actualizarUsuario(datos) {
        const adminSesion = JSON.parse(sessionStorage.getItem('admin_sesion'));
        fetch('index.php?controller=admin&action=api&recurso=usuarios', {
            method: 'PUT',
            headers: { 'Content-Type': 'application/json', 'rol': adminSesion.rol },
            body: JSON.stringify(datos)
        })
        .then(res => res.json())
        .then(() => {
            mostrarAviso('Datos del usuario actualizados');
            document.getElementById('usuPassword').value = '';
            this.obtenerDatos();
        });
    }

    mostrarHistorialPedidos(usuarioId, nombreUsuario) {
        const adminSesion = JSON.parse(sessionStorage.getItem('admin_sesion'));
        fetch('index.php?controller=admin&action=api&recurso=usuarios&usuario_id=' + usuarioId, {
            headers: { 'rol': adminSesion.rol }
        })
        .then(res => res.json())
        .then(datos => {
            const caja = document.getElementById('cajaPedidosUsuario');
            const titulo = document.getElementById('tituloPedidosUsuario');
            const tabla = document.getElementById('tablaPedidosUsuario');

            titulo.textContent = 'Pedidos de ' + nombreUsuario;
            tabla.innerHTML = '';

            if (datos.pedidos.length == 0) {
                tabla.innerHTML = '<tr><td colspan="5">Este usuario no tiene pedidos.</td></tr>';
            } else {
                tabla.innerHTML = datos.pedidos.map(p =>
                    '<tr>' +
                        '<td>#' + p.id + '</td>' +
                        '<td>' + p.fecha_pedido + '</td>' +
                        '<td>' + p.estado + '</td>' +
                        '<td>' + p.estado_pago + '</td>' +
                        '<td>' + p.total + ' €</td>' +
                    '</tr>'
                ).join('');
            }

            caja.hidden = false;
        });
    }
}

// =========================================================================
// 5. INGREDIENTES
// =========================================================================
class Ingredientes {
    constructor() {
        this.lista = [];
    }

    obtenerDatos() {
        const adminSesion = JSON.parse(sessionStorage.getItem('admin_sesion'));
        fetch('index.php?controller=admin&action=api&recurso=ingredientes', {
            headers: { 'rol': adminSesion.rol }
        })
        .then(res => res.json())
        .then(datos => {
            this.lista = datos.ingredientes;
            this.renderizarTabla();
        });
    }

    renderizarTabla() {
        const tabla = document.getElementById('tablaIngredientes');
        const textoFiltro = document.getElementById('buscadorIngredientes').value.toLowerCase();

        const filtrados = this.lista.filter(ing =>
            textoFiltro == '' || ing.nombre.toLowerCase().includes(textoFiltro)
        );

        tabla.innerHTML = '';

        filtrados.forEach(ing => {
            const esActivo = ing.activo == 1;
            const textoEstado = esActivo ? 'Activado' : 'Oculto';
            const colorEstado = esActivo ? 'text-success fw-bold' : 'text-secondary';
            const textoBoton = esActivo ? 'Ocultar' : 'Activar';
            const claseBoton = esActivo ? 'btn-outline-secondary' : 'btn-outline-success';
            const nuevoEstado = esActivo ? 0 : 1;

            const tr = document.createElement('tr');
            tr.innerHTML =
                '<td class="' + colorEstado + '">' + textoEstado + '</td>' +
                '<td>' + ing.id + '</td>' +
                '<td>' + ing.nombre + '</td>' +
                '<td>' + ing.precio_extra + ' €</td>' +
                '<td>' +
                    '<button type="button" class="btn btn-warning btn-sm me-2 btn-editar">Detalle / Editar</button>' +
                    '<button type="button" class="btn ' + claseBoton + ' btn-sm btn-estado">' + textoBoton + '</button>' +
                '</td>';

            tr.querySelector('.btn-editar').addEventListener('click', () => {
                document.getElementById('ingId').value = ing.id;
                document.getElementById('ingNombre').value = ing.nombre;
                document.getElementById('ingPrecio').value = ing.precio_extra;
                document.getElementById('ingActivo').value = ing.activo;
                document.getElementById('ingNombre').focus();
            });

            tr.querySelector('.btn-estado').addEventListener('click', () => {
                this.editar({
                    id: ing.id,
                    nombre: ing.nombre,
                    precio_extra: ing.precio_extra,
                    activo: nuevoEstado
                });
            });

            tabla.append(tr);
        });
    }

    crear(datos) {
        const adminSesion = JSON.parse(sessionStorage.getItem('admin_sesion'));
        fetch('index.php?controller=admin&action=api&recurso=ingredientes', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json', 'rol': adminSesion.rol },
            body: JSON.stringify(datos)
        })
        .then(res => res.json())
        .then(() => {
            mostrarAviso('Ingrediente creado');
            document.getElementById('formIngrediente').reset();
            this.obtenerDatos();
        });
    }

    editar(datos) {
        const adminSesion = JSON.parse(sessionStorage.getItem('admin_sesion'));
        fetch('index.php?controller=admin&action=api&recurso=ingredientes', {
            method: 'PUT',
            headers: { 'Content-Type': 'application/json', 'rol': adminSesion.rol },
            body: JSON.stringify(datos)
        })
        .then(res => res.json())
        .then(() => {
            mostrarAviso('Ingrediente actualizado');
            document.getElementById('formIngrediente').reset();
            document.getElementById('ingId').value = '';
            this.obtenerDatos();
        });
    }
}

// =========================================================================
// 6. INGREDIENTES POR PRODUCTO
// =========================================================================
class ProductoIngredientes {
    constructor() {
        this.asignados = [];
    }

    cargarDesplegables(productos, ingredientes) {
        const selPlato = document.getElementById('selectPlatoIng');
        const selIng = document.getElementById('selectIngredienteAsignar');

        selPlato.innerHTML = productos
            .map(p => '<option value="' + p.id + '">' + p.id + ' - ' + p.nombre + '</option>')
            .join('');

        selIng.innerHTML = ingredientes
            .map(i => '<option value="' + i.id + '">' + i.nombre + ' (+' + i.precio_extra + ' €)</option>')
            .join('');

        if (productos.length > 0) {
            this.obtenerAsignados(productos[0].id);
        }
    }

    obtenerAsignados(productoId) {
        const adminSesion = JSON.parse(sessionStorage.getItem('admin_sesion'));
        fetch('index.php?controller=admin&action=api&recurso=producto_ingredientes&producto_id=' + productoId, {
            headers: { 'rol': adminSesion.rol }
        })
        .then(res => res.json())
        .then(datos => {
            this.asignados = datos.asignados;
            this.renderizarTabla();
        });
    }

    renderizarTabla() {
        const tabla = document.getElementById('tablaProdIng');
        tabla.innerHTML = '';

        if (this.asignados.length == 0) {
            tabla.innerHTML = '<tr><td colspan="7" class="text-secondary">Este plato no tiene ingredientes todavía.</td></tr>';
            return;
        }

        this.asignados.forEach(item => {
            const textoEstado = item.activo == 1 ? 'Visible' : 'Oculto';
            const colorEstado = item.activo == 1 ? 'text-success' : 'text-secondary';

            const tr = document.createElement('tr');
            tr.innerHTML =
                '<td>' + item.ingrediente_id + '</td>' +
                '<td>' + item.nombre + '</td>' +
                '<td><span class="badge bg-secondary">' + item.tipo + '</span></td>' +
                '<td>' + item.precio_extra + ' €</td>' +
                '<td>' + item.cantidad + '</td>' +
                '<td class="' + colorEstado + '">' + textoEstado + '</td>' +
                '<td><button type="button" class="btn btn-outline-danger btn-sm btn-quitar">Quitar</button></td>';

            tr.querySelector('.btn-quitar').addEventListener('click', () => {
                this.quitar(item.producto_id, item.ingrediente_id, item.tipo);
            });

            tabla.append(tr);
        });
    }

    asignar(productoId, ingredienteId, tipo, cantidad) {
        const adminSesion = JSON.parse(sessionStorage.getItem('admin_sesion'));
        fetch('index.php?controller=admin&action=api&recurso=producto_ingredientes', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json', 'rol': adminSesion.rol },
            body: JSON.stringify({ producto_id: productoId, ingrediente_id: ingredienteId, tipo: tipo, cantidad: cantidad })
        })
        .then(res => res.json())
        .then(() => {
            mostrarAviso('Ingrediente añadido al plato');
            this.obtenerAsignados(productoId);
        });
    }

    quitar(productoId, ingredienteId, tipo) {
        const adminSesion = JSON.parse(sessionStorage.getItem('admin_sesion'));
        fetch('index.php?controller=admin&action=api&recurso=producto_ingredientes', {
            method: 'DELETE',
            headers: { 'Content-Type': 'application/json', 'rol': adminSesion.rol },
            body: JSON.stringify({ producto_id: productoId, ingrediente_id: ingredienteId, tipo: tipo })
        })
        .then(res => res.json())
        .then(() => {
            mostrarAviso('Ingrediente quitado del plato');
            this.obtenerAsignados(productoId);
        });
    }
}

// =========================================================================
// 7. OFERTAS Y 8. PRODUCTOS DE OFERTA (SOLO CONSULTA Y EDICIÓN)
// =========================================================================
class Ofertas {
    constructor() {
        this.lista = [];
    }

    obtenerDatos() {
        const adminSesion = JSON.parse(sessionStorage.getItem('admin_sesion'));
        fetch('index.php?controller=admin&action=api&recurso=ofertas', {
            headers: { 'rol': adminSesion.rol }
        })
        .then(res => res.json())
        .then(datos => {
            this.lista = datos.ofertas;
            this.renderizarTabla();
        });
    }

    renderizarTabla() {
        const tabla = document.getElementById('tablaOfertas');
        tabla.innerHTML = '';

        this.lista.forEach(of => {
            const esActiva = of.activa == 1;
            const textoEstado = esActiva ? 'Activa' : 'Oculta';
            const colorEstado = esActiva ? 'text-success fw-bold' : 'text-secondary';
            const textoBoton = esActiva ? 'Ocultar' : 'Activar';
            const claseBoton = esActiva ? 'btn-outline-secondary' : 'btn-outline-success';
            const nuevoEstado = esActiva ? 0 : 1;

            const simbolo = of.tipo == 'descuento' ? '%' : ' PUNTOS';
            const codigoTexto = of.codigo ? of.codigo : 'Sin código';

            const tr = document.createElement('tr');
            tr.innerHTML =
                '<td>' + of.id + '</td>' +
                '<td>' + of.nombre + '</td>' +
                '<td><span class="badge bg-secondary">' + codigoTexto + '</span></td>' +
                '<td>' + (of.valor || 0) + simbolo + '</td>' +
                '<td>' + (of.puntos_necesarios || 0) + ' PUNTOS</td>' +
                '<td class="' + colorEstado + '">' + textoEstado + '</td>' +
                '<td>' +
                    '<button type="button" class="btn btn-info btn-sm me-1 btn-detalle">Detalle</button>' +
                    '<button type="button" class="btn btn-warning btn-sm me-1 btn-editar">Editar</button>' +
                    '<button type="button" class="btn ' + claseBoton + ' btn-sm btn-estado">' + textoBoton + '</button>' +
                '</td>';

            tr.querySelector('.btn-detalle').addEventListener('click', () => {
                this.mostrarDetalle(of);
            });

            tr.querySelector('.btn-editar').addEventListener('click', () => {
                document.getElementById('tituloEditarOferta').textContent = 'Editando oferta #' + of.id + ' - ' + of.nombre;
                document.getElementById('ofId').value = of.id;
                document.getElementById('ofNombre').value = of.nombre;
                document.getElementById('ofTipo').value = (of.tipo == 'puntos') ? 'puntos' : 'descuento';
                document.getElementById('ofValor').value = of.valor || '';
                document.getElementById('ofCodigo').value = of.codigo || '';
                document.getElementById('ofPuntos').value = of.puntos_necesarios || 0;
                document.getElementById('ofActiva').value = of.activa;
                document.getElementById('ofDesc').value = of.descripcion || '';

                if (of.fecha_fin) {
                    let fecha = of.fecha_fin.replace(' ', 'T');
                    fecha = fecha.substring(0, 16);
                    document.getElementById('ofFechaFin').value = fecha;
                } else {
                    document.getElementById('ofFechaFin').value = '';
                }

                document.getElementById('cajaEditarOferta').hidden = false;
                document.getElementById('ofNombre').focus();
            });

            tr.querySelector('.btn-estado').addEventListener('click', () => {
                this.editar({
                    id: of.id,
                    nombre: of.nombre,
                    descripcion: of.descripcion,
                    tipo: of.tipo,
                    valor: of.valor,
                    codigo: of.codigo,
                    puntos_necesarios: of.puntos_necesarios,
                    fecha_fin: of.fecha_fin,
                    activa: nuevoEstado
                });
            });

            tabla.append(tr);
        });
    }

    mostrarDetalle(of) {
        const adminSesion = JSON.parse(sessionStorage.getItem('admin_sesion'));
        document.getElementById('ofProdOfertaId').value = of.id;

        const selProdOferta = document.getElementById('selectPlatoOferta');
        selProdOferta.innerHTML = admin.productos.lista
            .map(p => '<option value="' + p.id + '">' + p.id + ' - ' + p.nombre + '</option>')
            .join('');

        fetch('index.php?controller=admin&action=api&recurso=ofertas&oferta_id=' + of.id, {
            headers: { 'rol': adminSesion.rol }
        })
        .then(res => res.json())
        .then(datos => {
            const caja = document.getElementById('cajaDetalleOferta');
            const titulo = document.getElementById('tituloDetalleOferta');
            const cont = document.getElementById('contenidoDetalleOferta');
            const tablaProd = document.getElementById('tablaProductosOferta');

            titulo.textContent = 'Detalle de oferta #' + of.id + ' - ' + of.nombre;

            const simbolo = of.tipo == 'descuento' ? '%' : ' PUNTOS';

            cont.innerHTML =
                '<p class="mb-1"><strong>Descripción:</strong> ' + (of.descripcion || 'Sin descripción') + '</p>' +
                '<p class="mb-1"><strong>Tipo y Valor:</strong> ' + of.tipo + ' - ' + (of.valor || 0) + simbolo + '</p>' +
                '<p class="mb-1"><strong>Código promocional:</strong> ' + (of.codigo || 'Ninguno') + ' | <strong>Puntos necesarios:</strong> ' + (of.puntos_necesarios || 0) + ' PUNTOS</p>' +
                '<p class="mb-0"><strong>Fecha inicio:</strong> ' + of.fecha_inicio + ' | <strong>Fecha fin:</strong> ' + (of.fecha_fin || 'Sin caducidad') + '</p>';

            tablaProd.innerHTML = '';
            if (!datos.productos || datos.productos.length == 0) {
                tablaProd.innerHTML = '<tr><td colspan="3" class="text-secondary">Aplica a toda la carta (sin productos específicos).</td></tr>';
            } else {
                datos.productos.forEach(p => {
                    const tr = document.createElement('tr');
                    tr.innerHTML =
                        '<td>' + p.id + '</td>' +
                        '<td>' + p.nombre + '</td>' +
                        '<td><button type="button" class="btn btn-outline-danger btn-sm btn-quitar-prod-of">Quitar</button></td>';

                    tr.querySelector('.btn-quitar-prod-of').addEventListener('click', () => {
                        this.quitarProducto(of, p.id);
                    });
                    tablaProd.append(tr);
                });
            }

            caja.hidden = false;
        });
    }

    asignarProducto(ofertaId, productoId) {
        const adminSesion = JSON.parse(sessionStorage.getItem('admin_sesion'));
        fetch('index.php?controller=admin&action=api&recurso=oferta_productos', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json', 'rol': adminSesion.rol },
            body: JSON.stringify({ oferta_id: ofertaId, producto_id: productoId })
        })
        .then(res => res.json())
        .then(() => {
            mostrarAviso('Producto vinculado a la oferta');
            const of = this.lista.find(item => item.id == ofertaId);
            if (of) this.mostrarDetalle(of);
        });
    }

    quitarProducto(of, productoId) {
        const adminSesion = JSON.parse(sessionStorage.getItem('admin_sesion'));
        fetch('index.php?controller=admin&action=api&recurso=oferta_productos', {
            method: 'DELETE',
            headers: { 'Content-Type': 'application/json', 'rol': adminSesion.rol },
            body: JSON.stringify({ oferta_id: of.id, producto_id: productoId })
        })
        .then(res => res.json())
        .then(() => {
            mostrarAviso('Producto quitado de la oferta');
            this.mostrarDetalle(of);
        });
    }

    editar(datos) {
        const adminSesion = JSON.parse(sessionStorage.getItem('admin_sesion'));
        fetch('index.php?controller=admin&action=api&recurso=ofertas', {
            method: 'PUT',
            headers: { 'Content-Type': 'application/json', 'rol': adminSesion.rol },
            body: JSON.stringify(datos)
        })
        .then(res => res.json())
        .then(() => {
            mostrarAviso('Oferta actualizada');
            document.getElementById('formOferta').reset();
            document.getElementById('ofId').value = '';
            document.getElementById('cajaEditarOferta').hidden = true;
            this.obtenerDatos();
        });
    }
}

// =========================================================================
// 9. CONTROLADOR DE PESTAÑAS Y EVENTOS
// =========================================================================
class AdministrarVistas {
    constructor() {
        this.botones = document.querySelectorAll('.btn-vista');
        this.vistas = document.querySelectorAll('.bloque-vista');
        this.productos = new Productos();
        this.categorias = new Categorias();
        this.pedidos = new Pedidos();
        this.usuarios = new Usuarios();
        this.ingredientes = new Ingredientes();
        this.prodIng = new ProductoIngredientes();
        this.ofertas = new Ofertas();
    }

    iniciarEventos() {
        // Recuperar última pestaña activa desde localStorage
        const vistaGuardada = localStorage.getItem('admin_vista_activa');
        if (vistaGuardada) {
            this.botones.forEach(btn =>
                btn.classList.toggle('btn-vueling-activo', btn.dataset.vista === vistaGuardada)
            );
            this.vistas.forEach(vista =>
                vista.hidden = (vista.id !== vistaGuardada)
            );
        }

        // Botones para cambiar de pestaña sin recargar y guardar en localStorage
        this.botones.forEach(b => {
            b.addEventListener('click', () => {
                localStorage.setItem('admin_vista_activa', b.dataset.vista);

                this.botones.forEach(btn => btn.classList.remove('btn-vueling-activo'));
                b.classList.add('btn-vueling-activo');

                this.vistas.forEach(vista => {
                    vista.hidden = (vista.id != b.dataset.vista);
                });

                if (b.dataset.vista == 'secProdIng') {
                    this.prodIng.cargarDesplegables(this.productos.lista, this.ingredientes.lista);
                }
            });
        });

        // Login
        document.getElementById('formLogin').addEventListener('submit', (e) => {
            e.preventDefault();
            fetch('index.php?controller=admin&action=api&recurso=login', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({
                    email: document.getElementById('emailLogin').value,
                    password: document.getElementById('passLogin').value
                })
            })
            .then(res => res.json())
            .then(datos => {
                if (datos.error) {
                    mostrarAviso(datos.error);
                } else {
                    sessionStorage.setItem('admin_sesion', JSON.stringify(datos.admin));
                    this.verificarAcceso();
                }
            });
        });

        // 1. Productos: guardar, ordenar y filtrar
        document.getElementById('formProducto').addEventListener('submit', (e) => {
            e.preventDefault();
            const id = document.getElementById('prodId').value;
            const datos = {
                id: id,
                nombre: document.getElementById('prodNombre').value,
                categoria_id: document.getElementById('prodCat').value,
                tipo_id: document.getElementById('prodTipo').value,
                precio: document.getElementById('prodPrecio').value,
                imagen: document.getElementById('prodImagen').value,
                descripcion: document.getElementById('prodDesc').value,
                activo: document.getElementById('prodActivo').value
            };
            if (id == '') {
                this.productos.crear(datos);
            } else {
                this.productos.editar(datos);
            }
        });

        document.getElementById('btnNuevoProducto').addEventListener('click', () => {
            document.getElementById('formProducto').reset();
            document.getElementById('prodId').value = '';
            document.getElementById('prodNombre').focus();
        });

        document.getElementById('ordenProductos').addEventListener('change', () => this.productos.obtenerDatos());
        document.getElementById('filtroProdId').addEventListener('input', () => this.productos.renderizarTabla());
        document.getElementById('filtroProdNombre').addEventListener('input', () => this.productos.renderizarTabla());
        document.getElementById('filtroProdCat').addEventListener('change', () => this.productos.renderizarTabla());
        document.getElementById('filtroProdPrecioMax').addEventListener('input', () => this.productos.renderizarTabla());
        document.getElementById('filtroActivoProd').addEventListener('change', () => this.productos.renderizarTabla());

        // 2. Categorías: guardar
        document.getElementById('formCategoria').addEventListener('submit', (e) => {
            e.preventDefault();
            const id = document.getElementById('catId').value;
            const datos = {
                id: id,
                nombre: document.getElementById('catNombre').value,
                descripcion: document.getElementById('catDesc').value,
                precio: document.getElementById('catPrecio').value || 0,
                imagen: document.getElementById('catImagen').value,
                activa: document.getElementById('catActiva').value
            };
            if (id == '') {
                this.categorias.crear(datos);
            } else {
                this.categorias.editar(datos);
            }
        });

        document.getElementById('btnNuevaCategoria').addEventListener('click', () => {
            document.getElementById('formCategoria').reset();
            document.getElementById('catId').value = '';
            document.getElementById('catNombre').focus();
        });

        // 3. Pedidos: ordenar, filtrar y editar
        document.getElementById('ordenPedidos').addEventListener('change', () => this.pedidos.obtenerDatos());
        document.getElementById('filtroPedId').addEventListener('input', () => this.pedidos.renderizarTabla());
        document.getElementById('filtroPedCliente').addEventListener('input', () => this.pedidos.renderizarTabla());
        document.getElementById('filtroPedEstado').addEventListener('change', () => this.pedidos.renderizarTabla());
        document.getElementById('filtroPedTotalMin').addEventListener('input', () => this.pedidos.renderizarTabla());

        document.getElementById('formPedido').addEventListener('submit', (e) => {
            e.preventDefault();
            const id = document.getElementById('pedId').value;
            if (id == '') return;
            this.pedidos.actualizarPedido({
                id: id,
                estado: document.getElementById('pedEstado').value,
                estado_pago: document.getElementById('pedEstadoPago').value,
                descuento: document.getElementById('pedDescuento').value
            });
        });

        document.getElementById('btnAgregarPlatoPedido').addEventListener('click', () => {
            const pedId = document.getElementById('pedId').value;
            const prodId = document.getElementById('selectPlatoPedido').value;
            const cant = document.getElementById('cantidadPlatoPedido').value;
            if (pedId && prodId && cant > 0) {
                this.pedidos.anadirProducto(pedId, prodId, cant);
            }
        });

        document.getElementById('btnCerrarEditarPedido').addEventListener('click', () => {
            document.getElementById('cajaEditarPedido').hidden = true;
        });

        // 4. Usuarios: ficha e historial
        document.getElementById('formUsuarioDetalle').addEventListener('submit', (e) => {
            e.preventDefault();
            this.usuarios.actualizarUsuario({
                id: document.getElementById('usuId').value,
                nombre: document.getElementById('usuNombre').value,
                apellido1: document.getElementById('usuApellido1').value,
                apellido2: document.getElementById('usuApellido2').value,
                email: document.getElementById('usuEmail').value,
                password: document.getElementById('usuPassword').value,
                telefono: document.getElementById('usuTelefono').value,
                direccion: document.getElementById('usuDireccion').value,
                ciudad: document.getElementById('usuCiudad').value,
                fecha_nacimiento: document.getElementById('usuFechaNac').value,
                puntos: document.getElementById('usuPuntos').value,
                rol: document.getElementById('usuRol').value
            });
        });

        document.getElementById('btnCerrarDetalleUsuario').addEventListener('click', () => {
            document.getElementById('cajaDetalleUsuario').hidden = true;
        });

        document.getElementById('btnCerrarPedidosUsuario').addEventListener('click', () => {
            document.getElementById('cajaPedidosUsuario').hidden = true;
        });

        // 5. Ingredientes: guardar y filtrar
        document.getElementById('formIngrediente').addEventListener('submit', (e) => {
            e.preventDefault();
            const id = document.getElementById('ingId').value;
            const datos = {
                id: id,
                nombre: document.getElementById('ingNombre').value,
                precio_extra: document.getElementById('ingPrecio').value,
                activo: document.getElementById('ingActivo').value
            };
            if (id == '') {
                this.ingredientes.crear(datos);
            } else {
                this.ingredientes.editar(datos);
            }
        });

        document.getElementById('btnNuevoIngrediente').addEventListener('click', () => {
            document.getElementById('formIngrediente').reset();
            document.getElementById('ingId').value = '';
            document.getElementById('ingNombre').focus();
        });

        document.getElementById('buscadorIngredientes').addEventListener('input', () => {
            this.ingredientes.renderizarTabla();
        });

        // 6. Producto-Ingredientes
        document.getElementById('selectPlatoIng').addEventListener('change', (e) => {
            this.prodIng.obtenerAsignados(e.target.value);
        });

        document.getElementById('btnAsignarIngrediente').addEventListener('click', () => {
            const prodId = document.getElementById('selectPlatoIng').value;
            const ingId = document.getElementById('selectIngredienteAsignar').value;
            const tipo = document.getElementById('tipoIngAsignar').value;
            const cant = document.getElementById('cantidadIngAsignar').value;
            if (prodId && ingId) {
                this.prodIng.asignar(prodId, ingId, tipo, cant);
            }
        });

        // 7 y 8. Ofertas y Productos de Oferta (solo edición y detalle)
        document.getElementById('formOferta').addEventListener('submit', (e) => {
            e.preventDefault();
            const id = document.getElementById('ofId').value;
            if (id == '') return;

            this.ofertas.editar({
                id: id,
                nombre: document.getElementById('ofNombre').value,
                descripcion: document.getElementById('ofDesc').value,
                tipo: document.getElementById('ofTipo').value,
                valor: document.getElementById('ofValor').value,
                codigo: document.getElementById('ofCodigo').value,
                puntos_necesarios: document.getElementById('ofPuntos').value,
                fecha_fin: document.getElementById('ofFechaFin').value,
                activa: document.getElementById('ofActiva').value
            });
        });

        document.getElementById('btnCerrarEditarOferta').addEventListener('click', () => {
            document.getElementById('formOferta').reset();
            document.getElementById('ofId').value = '';
            document.getElementById('cajaEditarOferta').hidden = true;
        });

        document.getElementById('btnAsignarProdOferta').addEventListener('click', () => {
            const ofId = document.getElementById('ofProdOfertaId').value;
            const prodId = document.getElementById('selectPlatoOferta').value;
            if (ofId && prodId) {
                this.ofertas.asignarProducto(ofId, prodId);
            }
        });

        document.getElementById('btnCerrarDetalleOferta').addEventListener('click', () => {
            document.getElementById('cajaDetalleOferta').hidden = true;
        });

        this.verificarAcceso();
    }

    verificarAcceso() {
        const sesionId = document.getElementById('sesionId').value;
        const sesionNombre = document.getElementById('sesionNombre').value;
        const sesionRol = document.getElementById('sesionRol').value;

        if (sesionRol == 'admin') {
            sessionStorage.setItem('admin_sesion', JSON.stringify({
                id: sesionId,
                nombre: sesionNombre,
                rol: sesionRol
            }));
        }

        const adminSesion = JSON.parse(sessionStorage.getItem('admin_sesion'));

        if (adminSesion && adminSesion.rol == 'admin') {
            document.getElementById('vistaLogin').hidden = true;
            document.getElementById('vistaPanel').hidden = false;

            this.productos.obtenerDatos();
            this.categorias.obtenerDatos();
            this.pedidos.obtenerDatos();
            this.usuarios.obtenerDatos();
            this.ingredientes.obtenerDatos();
            this.ofertas.obtenerDatos();
        } else {
            document.getElementById('vistaLogin').hidden = false;
            document.getElementById('vistaPanel').hidden = true;
        }
    }
}

function mostrarAviso(texto) {
    const p = document.getElementById('mensaje');
    p.textContent = texto;
    setTimeout(() => p.textContent = '', 3000);
}

let admin = new AdministrarVistas();
admin.iniciarEventos();