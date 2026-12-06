// productos
class Productos {
    constructor() {
        this.lista = [];
        this.categorias = [];
    }

    // pido los platos a php (ya ordenados segun el select)
    cargar() {
        const adminSesion = JSON.parse(sessionStorage.getItem('admin_sesion'));
        const orden = document.getElementById('ordenProductos').value;

        fetch('index.php?controller=admin&action=api&recurso=productos&orden=' + orden, {
            headers: { 'rol': adminSesion.rol }
        })
        .then(res => res.json())
        .then(datos => {
            this.lista = datos.productos;
            this.categorias = datos.categorias;
            this.rellenarSelectCategorias();
            this.pintar();
        });
    }

    // meto las categorias en el select del formulario y en el del filtro
    rellenarSelectCategorias() {
        const selectForm = document.getElementById('prodCat');
        const selectFiltro = document.getElementById('filtroProdCat');
        const valorFiltroAntes = selectFiltro.value;

        selectForm.innerHTML = '';
        selectFiltro.innerHTML = '<option value="todas">Categoría: Todas</option>';

        for (let i = 0; i < this.categorias.length; i++) {
            const c = this.categorias[i];
            selectForm.innerHTML += '<option value="' + c.id + '">' + c.id + ' - ' + c.nombre + '</option>';
            selectFiltro.innerHTML += '<option value="' + c.id + '">' + c.nombre + '</option>';
        }

        if (valorFiltroAntes != '') {
            selectFiltro.value = valorFiltroAntes;
        }
    }

    // pinto la tabla de platos mirando los filtros
    pintar() {
        const tabla = document.getElementById('tablaProductos');

        const fId = document.getElementById('filtroProdId').value;
        const fNombre = document.getElementById('filtroProdNombre').value.toLowerCase();
        const fCat = document.getElementById('filtroProdCat').value;
        const fPrecioMax = document.getElementById('filtroProdPrecioMax').value;
        const fEstado = document.getElementById('filtroActivoProd').value;

        tabla.innerHTML = '';

        for (let i = 0; i < this.lista.length; i++) {
            const p = this.lista[i];

            if (fId != '' && p.id != fId) continue;
            if (fNombre != '' && !p.nombre.toLowerCase().includes(fNombre)) continue;
            if (fCat != 'todas' && p.categoria_id != fCat) continue;
            if (fPrecioMax != '' && parseFloat(p.precio) > parseFloat(fPrecioMax)) continue;
            if (fEstado != 'todos' && p.activo != fEstado) continue;

            let textoEstado = 'Oculto';
            let colorEstado = 'text-secondary';
            let textoBoton = 'Activar';
            let claseBoton = 'btn-outline-success';
            let nuevoEstado = 1;

            if (p.activo == 1) {
                textoEstado = 'Activo';
                colorEstado = 'text-success fw-bold';
                textoBoton = 'Ocultar';
                claseBoton = 'btn-outline-secondary';
                nuevoEstado = 0;
            }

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
        }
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
            avisar('Producto creado');
            document.getElementById('formProducto').reset();
            this.cargar();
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
            avisar('Producto actualizado');
            document.getElementById('formProducto').reset();
            document.getElementById('prodId').value = '';
            this.cargar();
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
            avisar('Producto eliminado');
            this.cargar();
        });
    }
}

// categorias
class Categorias {
    constructor() {
        this.lista = [];
    }

    cargar() {
        const adminSesion = JSON.parse(sessionStorage.getItem('admin_sesion'));
        fetch('index.php?controller=admin&action=api&recurso=categorias', {
            headers: { 'rol': adminSesion.rol }
        })
        .then(res => res.json())
        .then(datos => {
            this.lista = datos.categorias;
            this.pintar();
        });
    }

    pintar() {
        const tabla = document.getElementById('tablaCategorias');
        tabla.innerHTML = '';

        for (let i = 0; i < this.lista.length; i++) {
            const c = this.lista[i];

            let textoEstado = 'Oculta';
            let colorEstado = 'text-secondary';
            let textoBoton = 'Activar';
            let claseBoton = 'btn-outline-success';
            let nuevoEstado = 1;

            if (c.activa == 1) {
                textoEstado = 'Activa';
                colorEstado = 'text-success fw-bold';
                textoBoton = 'Ocultar';
                claseBoton = 'btn-outline-secondary';
                nuevoEstado = 0;
            }

            let desc = '-';
            if (c.descripcion) {
                desc = c.descripcion;
            }

            const tr = document.createElement('tr');
            tr.innerHTML =
                '<td>' + c.id + '</td>' +
                '<td>' + c.nombre + '</td>' +
                '<td>' + desc + '</td>' +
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
        }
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
            avisar('Categoría creada');
            document.getElementById('formCategoria').reset();
            this.cargar();
            admin.productos.cargar();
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
            avisar('Categoría actualizada');
            document.getElementById('formCategoria').reset();
            document.getElementById('catId').value = '';
            this.cargar();
            admin.productos.cargar();
        });
    }
}

// ingredientes
class Ingredientes {
    constructor() {
        this.lista = [];
    }

    cargar() {
        const adminSesion = JSON.parse(sessionStorage.getItem('admin_sesion'));
        fetch('index.php?controller=admin&action=api&recurso=ingredientes', {
            headers: { 'rol': adminSesion.rol }
        })
        .then(res => res.json())
        .then(datos => {
            this.lista = datos.ingredientes;
            this.pintar();
        });
    }

    pintar() {
        const tabla = document.getElementById('tablaIngredientes');
        const textoFiltro = document.getElementById('buscadorIngredientes').value.toLowerCase();
        tabla.innerHTML = '';

        for (let i = 0; i < this.lista.length; i++) {
            const ing = this.lista[i];
            if (textoFiltro != '' && !ing.nombre.toLowerCase().includes(textoFiltro)) {
                continue;
            }

            let textoEstado = 'Oculto';
            let colorEstado = 'text-secondary';
            let textoBoton = 'Activar';
            let claseBoton = 'btn-outline-success';
            let nuevoEstado = 1;

            if (ing.activo == 1) {
                textoEstado = 'Activado';
                colorEstado = 'text-success fw-bold';
                textoBoton = 'Ocultar';
                claseBoton = 'btn-outline-secondary';
                nuevoEstado = 0;
            }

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
        }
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
            avisar('Ingrediente creado');
            document.getElementById('formIngrediente').reset();
            this.cargar();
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
            avisar('Ingrediente actualizado');
            document.getElementById('formIngrediente').reset();
            document.getElementById('ingId').value = '';
            this.cargar();
        });
    }
}

// producto-ingredientes
class ProductoIngredientes {
    constructor() {
        this.asignados = [];
    }

    rellenarDesplegables(productos, ingredientes) {
        const selPlato = document.getElementById('selectPlatoIng');
        const selIng = document.getElementById('selectIngredienteAsignar');

        selPlato.innerHTML = '';
        for (let i = 0; i < productos.length; i++) {
            selPlato.innerHTML += '<option value="' + productos[i].id + '">' + productos[i].id + ' - ' + productos[i].nombre + '</option>';
        }

        selIng.innerHTML = '';
        for (let i = 0; i < ingredientes.length; i++) {
            selIng.innerHTML += '<option value="' + ingredientes[i].id + '">' + ingredientes[i].nombre + ' (+' + ingredientes[i].precio_extra + ' €)</option>';
        }

        if (productos.length > 0) {
            this.cargarAsignados(productos[0].id);
        }
    }

    cargarAsignados(productoId) {
        const adminSesion = JSON.parse(sessionStorage.getItem('admin_sesion'));
        fetch('index.php?controller=admin&action=api&recurso=producto_ingredientes&producto_id=' + productoId, {
            headers: { 'rol': adminSesion.rol }
        })
        .then(res => res.json())
        .then(datos => {
            this.asignados = datos.asignados;
            this.pintar();
        });
    }

    pintar() {
        const tabla = document.getElementById('tablaProdIng');
        tabla.innerHTML = '';

        if (this.asignados.length == 0) {
            tabla.innerHTML = '<tr><td colspan="7" class="text-secondary">Este plato no tiene ingredientes todavía.</td></tr>';
            return;
        }

        for (let i = 0; i < this.asignados.length; i++) {
            const item = this.asignados[i];

            let textoEstado = 'Oculto';
            let colorEstado = 'text-secondary';
            if (item.activo == 1) {
                textoEstado = 'Visible';
                colorEstado = 'text-success';
            }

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
        }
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
            avisar('Ingrediente añadido al plato');
            this.cargarAsignados(productoId);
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
            avisar('Ingrediente quitado del plato');
            this.cargarAsignados(productoId);
        });
    }
}

// ofertas
class Ofertas {
    constructor() {
        this.lista = [];
    }

    cargar() {
        const adminSesion = JSON.parse(sessionStorage.getItem('admin_sesion'));
        fetch('index.php?controller=admin&action=api&recurso=ofertas', {
            headers: { 'rol': adminSesion.rol }
        })
        .then(res => res.json())
        .then(datos => {
            this.lista = datos.ofertas;
            this.pintar();
        });
    }

    pintar() {
        const tabla = document.getElementById('tablaOfertas');
        tabla.innerHTML = '';

        for (let i = 0; i < this.lista.length; i++) {
            const of = this.lista[i];

            let textoEstado = 'Oculta';
            let colorEstado = 'text-secondary';
            let textoBoton = 'Activar';
            let claseBoton = 'btn-outline-success';
            let nuevoEstado = 1;

            if (of.activa == 1) {
                textoEstado = 'Activa';
                colorEstado = 'text-success fw-bold';
                textoBoton = 'Ocultar';
                claseBoton = 'btn-outline-secondary';
                nuevoEstado = 0;
            }

            let simbolo = ' €';
            if (of.tipo == 'porcentaje' || of.tipo == 'descuento') {
                simbolo = '%';
            }

            let codigoTexto = 'Sin código';
            if (of.codigo) {
                codigoTexto = of.codigo;
            }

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
                this.verDetalle(of);
            });

            tr.querySelector('.btn-editar').addEventListener('click', () => {
                document.getElementById('ofId').value = of.id;
                document.getElementById('ofNombre').value = of.nombre;
                document.getElementById('ofTipo').value = of.tipo;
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
        }
    }

    verDetalle(of) {
        const adminSesion = JSON.parse(sessionStorage.getItem('admin_sesion'));
        document.getElementById('ofProdOfertaId').value = of.id;

        // relleno desplegable de platos para poder vincularlos a la oferta
        const selProdOferta = document.getElementById('selectPlatoOferta');
        selProdOferta.innerHTML = '';
        for (let i = 0; i < admin.productos.lista.length; i++) {
            const p = admin.productos.lista[i];
            selProdOferta.innerHTML += '<option value="' + p.id + '">' + p.id + ' - ' + p.nombre + '</option>';
        }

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

            let simbolo = ' €';
            if (of.tipo == 'porcentaje' || of.tipo == 'descuento') {
                simbolo = '%';
            }

            cont.innerHTML =
                '<p class="mb-1"><strong>Descripción:</strong> ' + (of.descripcion || 'Sin descripción') + '</p>' +
                '<p class="mb-1"><strong>Tipo y Valor:</strong> ' + of.tipo + ' - ' + (of.valor || 0) + simbolo + '</p>' +
                '<p class="mb-1"><strong>Código promocional:</strong> ' + (of.codigo || 'Ninguno') + ' | <strong>Puntos necesarios:</strong> ' + (of.puntos_necesarios || 0) + ' PUNTOS</p>' +
                '<p class="mb-0"><strong>Fecha inicio:</strong> ' + of.fecha_inicio + ' | <strong>Fecha fin:</strong> ' + (of.fecha_fin || 'Sin caducidad') + '</p>';

            tablaProd.innerHTML = '';
            if (!datos.productos || datos.productos.length == 0) {
                tablaProd.innerHTML = '<tr><td colspan="3" class="text-secondary">Aplica a toda la carta (sin productos específicos).</td></tr>';
            } else {
                for (let i = 0; i < datos.productos.length; i++) {
                    const p = datos.productos[i];
                    const tr = document.createElement('tr');
                    tr.innerHTML =
                        '<td>' + p.id + '</td>' +
                        '<td>' + p.nombre + '</td>' +
                        '<td><button type="button" class="btn btn-outline-danger btn-sm btn-quitar-prod-of">Quitar</button></td>';

                    tr.querySelector('.btn-quitar-prod-of').addEventListener('click', () => {
                        this.quitarProducto(of, p.id);
                    });
                    tablaProd.append(tr);
                }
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
            avisar('Producto vinculado a la oferta');
            const of = this.lista.find(item => item.id == ofertaId);
            if (of) this.verDetalle(of);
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
            avisar('Producto quitado de la oferta');
            this.verDetalle(of);
        });
    }

    crear(datos) {
        const adminSesion = JSON.parse(sessionStorage.getItem('admin_sesion'));
        fetch('index.php?controller=admin&action=api&recurso=ofertas', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json', 'rol': adminSesion.rol },
            body: JSON.stringify(datos)
        })
        .then(res => res.json())
        .then(() => {
            avisar('Oferta creada');
            document.getElementById('formOferta').reset();
            this.cargar();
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
            avisar('Oferta actualizada');
            document.getElementById('formOferta').reset();
            document.getElementById('ofId').value = '';
            this.cargar();
        });
    }
}

// pedidos
class Pedidos {
    constructor() {
        this.lista = [];
    }

    cargar(mantenerPedidoId = null) {
        const adminSesion = JSON.parse(sessionStorage.getItem('admin_sesion'));
        const orden = document.getElementById('ordenPedidos').value;

        fetch('index.php?controller=admin&action=api&recurso=pedidos&orden=' + orden, {
            headers: { 'rol': adminSesion.rol }
        })
        .then(res => res.json())
        .then(datos => {
            this.lista = datos.pedidos;
            this.pintar();

            if (mantenerPedidoId != null) {
                for (let i = 0; i < this.lista.length; i++) {
                    if (this.lista[i].id == mantenerPedidoId) {
                        document.getElementById('pedSubtotal').value = this.lista[i].subtotal;
                        document.getElementById('pedTotal').value = this.lista[i].total;
                    }
                }
            }
        });
    }

    pintar() {
        const tabla = document.getElementById('tablaPedidos');

        const fId = document.getElementById('filtroPedId').value;
        const fCliente = document.getElementById('filtroPedCliente').value.toLowerCase();
        const fEstado = document.getElementById('filtroPedEstado').value;
        const fTotalMin = document.getElementById('filtroPedTotalMin').value;

        tabla.innerHTML = '';

        for (let i = 0; i < this.lista.length; i++) {
            const ped = this.lista[i];

            if (fId != '' && ped.id != fId) continue;
            if (fCliente != '' && !ped.usuario_nombre.toLowerCase().includes(fCliente)) continue;
            if (fEstado != 'todos' && ped.estado != fEstado) continue;
            if (fTotalMin != '' && parseFloat(ped.total) < parseFloat(fTotalMin)) continue;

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
                this.abrirEdicion(ped);
            });

            tabla.append(tr);
        }
    }

    abrirEdicion(ped) {
        document.getElementById('tituloEditarPedido').textContent = 'Editando pedido #' + ped.id + ' (' + ped.usuario_nombre + ')';
        document.getElementById('pedId').value = ped.id;
        document.getElementById('pedEstado').value = ped.estado;
        document.getElementById('pedEstadoPago').value = ped.estado_pago;
        document.getElementById('pedSubtotal').value = ped.subtotal;
        document.getElementById('pedDescuento').value = ped.descuento;
        document.getElementById('pedTotal').value = ped.total;

        const selPlatos = document.getElementById('selectPlatoPedido');
        selPlatos.innerHTML = '';
        for (let i = 0; i < admin.productos.lista.length; i++) {
            const p = admin.productos.lista[i];
            selPlatos.innerHTML += '<option value="' + p.id + '">' + p.nombre + ' (' + p.precio + ' €)</option>';
        }

        document.getElementById('cajaEditarPedido').hidden = false;
        this.cargarLineas(ped.id);
    }

    cargarLineas(pedidoId) {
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

            for (let i = 0; i < datos.lineas.length; i++) {
                const l = datos.lineas[i];
                const tr = document.createElement('tr');
                tr.innerHTML =
                    '<td>' + (l.nombre_producto || 'Producto eliminado') + '</td>' +
                    '<td>' + l.cantidad + '</td>' +
                    '<td>' + l.precio_unitario + ' €</td>' +
                    '<td>' + l.subtotal + ' €</td>' +
                    '<td><button type="button" class="btn btn-outline-danger btn-sm btn-quitar-linea">Quitar</button></td>';

                tr.querySelector('.btn-quitar-linea').addEventListener('click', () => {
                    this.quitarLinea(l.id, pedidoId);
                });

                tabla.append(tr);
            }
        });
    }

    agregarPlato(pedidoId, productoId, cantidad) {
        const adminSesion = JSON.parse(sessionStorage.getItem('admin_sesion'));
        fetch('index.php?controller=admin&action=api&recurso=pedidos', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json', 'rol': adminSesion.rol },
            body: JSON.stringify({ pedido_id: pedidoId, producto_id: productoId, cantidad: cantidad })
        })
        .then(res => res.json())
        .then(() => {
            avisar('Plato añadido al pedido');
            this.cargarLineas(pedidoId);
            this.cargar(pedidoId);
        });
    }

    quitarLinea(detalleId, pedidoId) {
        const adminSesion = JSON.parse(sessionStorage.getItem('admin_sesion'));
        fetch('index.php?controller=admin&action=api&recurso=pedidos', {
            method: 'DELETE',
            headers: { 'Content-Type': 'application/json', 'rol': adminSesion.rol },
            body: JSON.stringify({ detalle_id: detalleId, pedido_id: pedidoId })
        })
        .then(res => res.json())
        .then(() => {
            avisar('Plato quitado del pedido');
            this.cargarLineas(pedidoId);
            this.cargar(pedidoId);
        });
    }

    guardarCambios(datos) {
        const adminSesion = JSON.parse(sessionStorage.getItem('admin_sesion'));
        fetch('index.php?controller=admin&action=api&recurso=pedidos', {
            method: 'PUT',
            headers: { 'Content-Type': 'application/json', 'rol': adminSesion.rol },
            body: JSON.stringify(datos)
        })
        .then(res => res.json())
        .then(() => {
            avisar('Pedido actualizado');
            this.cargar(datos.id);
        });
    }
}

// usuarios
class Usuarios {
    constructor() {
        this.lista = [];
    }

    cargar() {
        const adminSesion = JSON.parse(sessionStorage.getItem('admin_sesion'));
        fetch('index.php?controller=admin&action=api&recurso=usuarios', {
            headers: { 'rol': adminSesion.rol }
        })
        .then(res => res.json())
        .then(datos => {
            this.lista = datos.usuarios;
            this.pintar();
        });
    }

    pintar() {
        const tabla = document.getElementById('tablaUsuarios');
        tabla.innerHTML = '';

        for (let i = 0; i < this.lista.length; i++) {
            const u = this.lista[i];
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
                this.abrirDetalle(u);
            });

            tr.querySelector('.btn-pedidos').addEventListener('click', () => {
                this.verPedidos(u.id, nombreCompleto);
            });

            tabla.append(tr);
        }
    }

    abrirDetalle(u) {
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

    guardarUsuario(datos) {
        const adminSesion = JSON.parse(sessionStorage.getItem('admin_sesion'));
        fetch('index.php?controller=admin&action=api&recurso=usuarios', {
            method: 'PUT',
            headers: { 'Content-Type': 'application/json', 'rol': adminSesion.rol },
            body: JSON.stringify(datos)
        })
        .then(res => res.json())
        .then(() => {
            avisar('Datos del usuario actualizados');
            document.getElementById('usuPassword').value = '';
            this.cargar();
        });
    }

    verPedidos(usuarioId, nombreUsuario) {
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
                for (let i = 0; i < datos.pedidos.length; i++) {
                    const p = datos.pedidos[i];
                    tabla.innerHTML +=
                        '<tr>' +
                            '<td>#' + p.id + '</td>' +
                            '<td>' + p.fecha_pedido + '</td>' +
                            '<td>' + p.estado + '</td>' +
                            '<td>' + p.estado_pago + '</td>' +
                            '<td>' + p.total + ' €</td>' +
                        '</tr>';
                }
            }

            caja.hidden = false;
        });
    }
}

// controlador de las pestañas y eventos
class AdministrarVistas {
    constructor() {
        this.botones = document.querySelectorAll('.btn-vista');
        this.vistas = document.querySelectorAll('.bloque-vista');
        this.productos = new Productos();
        this.categorias = new Categorias();
        this.ingredientes = new Ingredientes();
        this.prodIng = new ProductoIngredientes();
        this.ofertas = new Ofertas();
        this.pedidos = new Pedidos();
        this.usuarios = new Usuarios();
    }

    inicializar() {
        // botones para cambiar de pestaña sin recargar
        for (let i = 0; i < this.botones.length; i++) {
            const b = this.botones[i];
            b.addEventListener('click', () => {
                for (let j = 0; j < this.botones.length; j++) {
                    this.botones[j].classList.remove('btn-vueling-activo');
                }
                b.classList.add('btn-vueling-activo');

                for (let j = 0; j < this.vistas.length; j++) {
                    if (this.vistas[j].id == b.dataset.vista) {
                        this.vistas[j].hidden = false;
                    } else {
                        this.vistas[j].hidden = true;
                    }
                }

                if (b.dataset.vista == 'secProdIng') {
                    this.prodIng.rellenarDesplegables(this.productos.lista, this.ingredientes.lista);
                }
            });
        }

        // login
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
                    avisar(datos.error);
                } else {
                    sessionStorage.setItem('admin_sesion', JSON.stringify(datos.admin));
                    this.comprobarSesion();
                }
            });
        });

        // productos: guardar (crear o editar)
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

        // productos: ordenar y filtrar
        document.getElementById('ordenProductos').addEventListener('change', () => {
            this.productos.cargar();
        });
        document.getElementById('filtroProdId').addEventListener('input', () => this.productos.pintar());
        document.getElementById('filtroProdNombre').addEventListener('input', () => this.productos.pintar());
        document.getElementById('filtroProdCat').addEventListener('change', () => this.productos.pintar());
        document.getElementById('filtroProdPrecioMax').addEventListener('input', () => this.productos.pintar());
        document.getElementById('filtroActivoProd').addEventListener('change', () => this.productos.pintar());

        // categorias: guardar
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

        // ingredientes: guardar y filtrar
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
            this.ingredientes.pintar();
        });

        // producto-ingredientes
        document.getElementById('selectPlatoIng').addEventListener('change', (e) => {
            this.prodIng.cargarAsignados(e.target.value);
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

        // ofertas: guardar, detalle y productos vinculados
        document.getElementById('formOferta').addEventListener('submit', (e) => {
            e.preventDefault();
            const id = document.getElementById('ofId').value;
            const datos = {
                id: id,
                nombre: document.getElementById('ofNombre').value,
                descripcion: document.getElementById('ofDesc').value,
                tipo: document.getElementById('ofTipo').value,
                valor: document.getElementById('ofValor').value,
                codigo: document.getElementById('ofCodigo').value,
                puntos_necesarios: document.getElementById('ofPuntos').value,
                fecha_fin: document.getElementById('ofFechaFin').value,
                activa: document.getElementById('ofActiva').value
            };
            if (id == '') {
                this.ofertas.crear(datos);
            } else {
                this.ofertas.editar(datos);
            }
        });

        document.getElementById('btnNuevaOferta').addEventListener('click', () => {
            document.getElementById('formOferta').reset();
            document.getElementById('ofId').value = '';
            document.getElementById('ofNombre').focus();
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

        // pedidos: ordenar, filtrar y editar
        document.getElementById('ordenPedidos').addEventListener('change', () => {
            this.pedidos.cargar();
        });
        document.getElementById('filtroPedId').addEventListener('input', () => this.pedidos.pintar());
        document.getElementById('filtroPedCliente').addEventListener('input', () => this.pedidos.pintar());
        document.getElementById('filtroPedEstado').addEventListener('change', () => this.pedidos.pintar());
        document.getElementById('filtroPedTotalMin').addEventListener('input', () => this.pedidos.pintar());

        document.getElementById('formPedido').addEventListener('submit', (e) => {
            e.preventDefault();
            const id = document.getElementById('pedId').value;
            if (id == '') return;
            this.pedidos.guardarCambios({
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
                this.pedidos.agregarPlato(pedId, prodId, cant);
            }
        });

        document.getElementById('btnCerrarEditarPedido').addEventListener('click', () => {
            document.getElementById('cajaEditarPedido').hidden = true;
        });

        // usuarios: ficha e historial
        document.getElementById('formUsuarioDetalle').addEventListener('submit', (e) => {
            e.preventDefault();
            this.usuarios.guardarUsuario({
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

        this.comprobarSesion();
    }

    // miro los inputs ocultos de php o sessionStorage para ver si estoy logueado
    comprobarSesion() {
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

            this.productos.cargar();
            this.categorias.cargar();
            this.ingredientes.cargar();
            this.ofertas.cargar();
            this.pedidos.cargar();
            this.usuarios.cargar();
        } else {
            document.getElementById('vistaLogin').hidden = false;
            document.getElementById('vistaPanel').hidden = true;
        }
    }
}

// aviso arriba de la pantalla 3 segundos
function avisar(texto) {
    const p = document.getElementById('mensaje');
    p.textContent = texto;
    setTimeout(() => p.textContent = '', 3000);
}

let admin = new AdministrarVistas();
admin.inicializar();