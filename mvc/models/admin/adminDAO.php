<?php
// Incluimos la base de datos
include_once("config/dataBase.php");

// Creamos el DAO de admin
class adminDAO {
    // Buscar admin por Email
    public static function getEmail($email)
    {
        // Abrimos conexión
        $conexion = DataBase::connect();

        // Definimos consulta
        $statement = $conexion->prepare("SELECT * FROM usuarios WHERE email = ? AND rol = 'admin'");

        // Preparamos la consulta
        $statement->bind_param("s", $email); 

        // Ejecutamos la consulta
        $statement->execute();

        // Obtenemos resultado
        $resultado = $statement->get_result();
        $usuario = $resultado->fetch_assoc();

        // Cerramos la consulta y conexión
        $statement->close();
        $conexion->close();

        // Devolvemos el array asociativo o null
        return $usuario ?: null;
    }

    // Obtener productos
    public static function getProductos($orden = 'id_asc')
    {
        // Abrimos conexión
        $conexion = DataBase::connect();

        // Definimos orden
        $orderBy = "p.id ASC";
        if ($orden == 'id_desc') $orderBy = "p.id DESC";
        if ($orden == 'nombre_asc') $orderBy = "p.nombre ASC";
        if ($orden == 'nombre_desc') $orderBy = "p.nombre DESC";
        if ($orden == 'precio_asc') $orderBy = "p.precio ASC";
        if ($orden == 'precio_desc') $orderBy = "p.precio DESC";
        if ($orden == 'categoria_asc') $orderBy = "c.nombre ASC";

        // Definimos consulta
        $consulta = "SELECT p.*, c.nombre AS categoria_nombre FROM productos p 
                     INNER JOIN categorias c ON p.categoria_id = c.id 
                     ORDER BY " . $orderBy;

        // Ejecutamos consulta
        $respuesta = $conexion->query($consulta);

        // Guardamos los resultados en la lista
        $listaProductos = [];
        while ($producto = $respuesta->fetch_assoc()) {
            $listaProductos[] = $producto;
        }

        // Cerramos conexión
        $conexion->close();

        // Devolvemos los productos
        return $listaProductos;
    }

    // Guardar un producto nuevo
    public static function crearProducto($idCategoria, $nombre, $descripcion, $precio, $tipoId, $imagen, $activo)
    {
        // Abrimos conexión
        $conexion = DataBase::connect();

        // Definimos consulta
        $consulta = "INSERT INTO productos (categoria_id, nombre, descripcion, precio, tipo_id, imagen, activo) VALUES (?, ?, ?, ?, ?, ?, ?)";

        // Preparamos consulta
        $statement = $conexion->prepare($consulta);
        $statement->bind_param("issdisi", $idCategoria, $nombre, $descripcion, $precio, $tipoId, $imagen, $activo);

        // Ejecutamos consulta
        $correcto = $statement->execute();

        // Cerramos la consulta
        $statement->close();

        // Cerramos conexión
        $conexion->close();

        // Devolvemos si ha ido bien
        return $correcto;
    }

    // Editar producto
    public static function editarProducto($id, $idCategoria, $nombre, $descripcion, $precio, $tipoId, $imagen, $activo)
    {
        // Abrimos conexión
        $conexion = DataBase::connect();

        // Definimos consulta
        $consulta = "UPDATE productos SET categoria_id = ?, nombre = ?, descripcion = ?, precio = ?, tipo_id = ?, imagen = ?, activo = ? WHERE id = ?";

        // Preparamos consulta
        $statement = $conexion->prepare($consulta);
        $statement->bind_param("issdisii", $idCategoria, $nombre, $descripcion, $precio, $tipoId, $imagen, $activo, $id);

        // Ejecutamos consulta
        $correcto = $statement->execute();

        // Cerramos la consulta
        $statement->close();

        // Cerramos conexión
        $conexion->close();

        // Devolvemos si ha ido bien
        return $correcto;
    }

    // Borrar producto
    public static function borrarProducto($id)
    {
        // Abrimos conexión
        $conexion = DataBase::connect();

        // Definimos consulta
        $consulta = "DELETE FROM productos WHERE id = ?";

        // Preparamos consulta
        $statement = $conexion->prepare($consulta);
        $statement->bind_param("i", $id);

        // Ejecutamos consulta
        $correcto = $statement->execute();

        // Cerramos la consulta
        $statement->close();

        // Cerramos conexión
        $conexion->close();

        // Devolvemos si ha ido bien
        return $correcto;
    }

    // Obtener categorías
    public static function getCategorias()
    {
        // Abrimos conexión
        $conexion = DataBase::connect();

        // Definimos consulta
        $consulta = "SELECT * FROM categorias ORDER BY id ASC";

        // Ejecutamos consulta
        $respuesta = $conexion->query($consulta);

        // Guardamos los resultados en la lista
        $listaCategorias = [];
        while ($categoria = $respuesta->fetch_assoc()) {
            $listaCategorias[] = $categoria;
        }

        // Cerramos conexión
        $conexion->close();

        // Devolvemos las categorías
        return $listaCategorias;
    }

    // Guardar categoría nueva
    public static function crearCategoria($nombre, $descripcion, $precio, $imagen, $activa)
    {
        // Abrimos conexión
        $conexion = DataBase::connect();

        // Definimos consulta
        $consulta = "INSERT INTO categorias (nombre, descripcion, precio, imagen, activa) VALUES (?, ?, ?, ?, ?)";

        // Preparamos consulta
        $statement = $conexion->prepare($consulta);
        $statement->bind_param("ssdsi", $nombre, $descripcion, $precio, $imagen, $activa);

        // Ejecutamos consulta
        $correcto = $statement->execute();

        // Cerramos la consulta
        $statement->close();

        // Cerramos conexión
        $conexion->close();

        // Devolvemos si ha ido bien
        return $correcto;
    }

    // Editar categoría
    public static function editarCategoria($id, $nombre, $descripcion, $precio, $imagen, $activa)
    {
        // Abrimos conexión
        $conexion = DataBase::connect();

        // Definimos consulta
        $consulta = "UPDATE categorias SET nombre = ?, descripcion = ?, precio = ?, imagen = ?, activa = ? WHERE id = ?";

        // Preparamos consulta
        $statement = $conexion->prepare($consulta);
        $statement->bind_param("ssdsii", $nombre, $descripcion, $precio, $imagen, $activa, $id);

        // Ejecutamos consulta
        $correcto = $statement->execute();

        // Cerramos la consulta
        $statement->close();

        // Cerramos conexión
        $conexion->close();

        // Devolvemos si ha ido bien
        return $correcto;
    }

    // Obtener ingredientes
    public static function getIngredientes()
    {
        // Abrimos conexión
        $conexion = DataBase::connect();

        // Definimos consulta
        $consulta = "SELECT * FROM ingredientes ORDER BY id ASC";

        // Ejecutamos consulta
        $respuesta = $conexion->query($consulta);

        // Guardamos los resultados en la lista
        $listaIngredientes = [];
        while ($ingrediente = $respuesta->fetch_assoc()) {
            $listaIngredientes[] = $ingrediente;
        }

        // Cerramos conexión
        $conexion->close();

        // Devolvemos los ingredientes
        return $listaIngredientes;
    }

    // Guardar ingrediente nuevo
    public static function crearIngrediente($nombre, $precioExtra, $activo)
    {
        // Abrimos conexión
        $conexion = DataBase::connect();

        // Definimos consulta
        $consulta = "INSERT INTO ingredientes (nombre, precio_extra, activo) VALUES (?, ?, ?)";

        // Preparamos consulta
        $statement = $conexion->prepare($consulta);
        $statement->bind_param("sdi", $nombre, $precioExtra, $activo);

        // Ejecutamos consulta
        $correcto = $statement->execute();

        // Cerramos la consulta
        $statement->close();

        // Cerramos conexión
        $conexion->close();

        // Devolvemos si ha ido bien
        return $correcto;
    }

    // Editar ingrediente
    public static function editarIngrediente($id, $nombre, $precioExtra, $activo)
    {
        // Abrimos conexión
        $conexion = DataBase::connect();

        // Definimos consulta
        $consulta = "UPDATE ingredientes SET nombre = ?, precio_extra = ?, activo = ? WHERE id = ?";

        // Preparamos consulta
        $statement = $conexion->prepare($consulta);
        $statement->bind_param("sdii", $nombre, $precioExtra, $activo, $id);

        // Ejecutamos consulta
        $correcto = $statement->execute();

        // Cerramos la consulta
        $statement->close();

        // Cerramos conexión
        $conexion->close();

        // Devolvemos si ha ido bien
        return $correcto;
    }

    // Obtener ingredientes de un producto
    public static function getProdIngredientes($productoId)
    {
        // Abrimos conexión
        $conexion = DataBase::connect();

        // Definimos consulta
        $consulta = "SELECT pi.producto_id, pi.ingrediente_id, pi.tipo, pi.cantidad, i.nombre, i.precio_extra, i.activo 
                     FROM producto_ingrediente pi 
                     INNER JOIN ingredientes i ON pi.ingrediente_id = i.id 
                     WHERE pi.producto_id = ?";

        // Preparamos consulta
        $statement = $conexion->prepare($consulta);
        $statement->bind_param("i", $productoId);

        // Ejecutamos consulta
        $statement->execute();

        // Obtenemos resultado
        $respuesta = $statement->get_result();

        // Guardamos los resultados en la lista
        $listaIngredientes = [];
        while ($ingrediente = $respuesta->fetch_assoc()) {
            $listaIngredientes[] = $ingrediente;
        }

        // Cerramos la consulta
        $statement->close();

        // Cerramos conexión
        $conexion->close();

        // Devolvemos los ingredientes del producto
        return $listaIngredientes;
    }

    // Asignar ingrediente al producto
    public static function guardarProdIngrediente($productoId, $ingredienteId, $tipo, $cantidad)
    {
        // Abrimos conexión
        $conexion = DataBase::connect();

        // Borramos si ya existía esa combinación para evitar duplicados
        $consultaBorrar = "DELETE FROM producto_ingrediente WHERE producto_id = ? AND ingrediente_id = ? AND tipo = ?";
        $statementBorrar = $conexion->prepare($consultaBorrar);
        $statementBorrar->bind_param("iis", $productoId, $ingredienteId, $tipo);
        $statementBorrar->execute();
        $statementBorrar->close();

        // Definimos consulta de inserción
        $consulta = "INSERT INTO producto_ingrediente (producto_id, ingrediente_id, tipo, cantidad) VALUES (?, ?, ?, ?)";

        // Preparamos consulta
        $statement = $conexion->prepare($consulta);
        $statement->bind_param("iisd", $productoId, $ingredienteId, $tipo, $cantidad);

        // Ejecutamos consulta
        $correcto = $statement->execute();

        // Cerramos la consulta
        $statement->close();

        // Cerramos conexión
        $conexion->close();

        // Devolvemos si ha ido bien
        return $correcto;
    }

    // Quitar ingrediente del producto
    public static function quitarProdIngrediente($productoId, $ingredienteId, $tipo)
    {
        // Abrimos conexión
        $conexion = DataBase::connect();

        // Definimos consulta
        $consulta = "DELETE FROM producto_ingrediente WHERE producto_id = ? AND ingrediente_id = ? AND tipo = ?";

        // Preparamos consulta
        $statement = $conexion->prepare($consulta);
        $statement->bind_param("iis", $productoId, $ingredienteId, $tipo);

        // Ejecutamos consulta
        $correcto = $statement->execute();

        // Cerramos la consulta
        $statement->close();

        // Cerramos conexión
        $conexion->close();

        // Devolvemos si ha ido bien
        return $correcto;
    }

    // Obtener ofertas
    public static function getOfertas()
    {
        // Abrimos conexión
        $conexion = DataBase::connect();

        // Definimos consulta
        $consulta = "SELECT * FROM ofertas ORDER BY id ASC";

        // Ejecutamos consulta
        $respuesta = $conexion->query($consulta);

        // Guardamos los resultados en la lista
        $listaOfertas = [];
        while ($oferta = $respuesta->fetch_assoc()) {
            $listaOfertas[] = $oferta;
        }

        // Cerramos conexión
        $conexion->close();

        // Devolvemos las ofertas
        return $listaOfertas;
    }

    // Guardar oferta nueva
    public static function crearOferta($nombre, $descripcion, $tipo, $valor, $codigo, $fechaFin, $activa, $puntosNecesarios)
    {
        // Abrimos conexión
        $conexion = DataBase::connect();

        // Si llegan vacíos los dejamos como null
        if ($codigo == "") $codigo = null;
        if ($fechaFin == "") $fechaFin = null;

        // Definimos consulta
        $consulta = "INSERT INTO ofertas (nombre, descripcion, tipo, valor, codigo, fecha_inicio, fecha_fin, activa, puntos_necesarios) VALUES (?, ?, ?, ?, ?, NOW(), ?, ?, ?)";

        // Preparamos consulta
        $statement = $conexion->prepare($consulta);
        $statement->bind_param("sssdssii", $nombre, $descripcion, $tipo, $valor, $codigo, $fechaFin, $activa, $puntosNecesarios);

        // Ejecutamos consulta
        $correcto = $statement->execute();

        // Cerramos la consulta
        $statement->close();

        // Cerramos conexión
        $conexion->close();

        // Devolvemos si ha ido bien
        return $correcto;
    }

    // Editar oferta
    public static function editarOferta($id, $nombre, $descripcion, $tipo, $valor, $codigo, $fechaFin, $activa, $puntosNecesarios)
    {
        // Abrimos conexión
        $conexion = DataBase::connect();

        // Si llegan vacíos los dejamos como null
        if ($codigo == "") $codigo = null;
        if ($fechaFin == "") $fechaFin = null;

        // Definimos consulta
        $consulta = "UPDATE ofertas SET nombre = ?, descripcion = ?, tipo = ?, valor = ?, codigo = ?, fecha_fin = ?, activa = ?, puntos_necesarios = ? WHERE id = ?";

        // Preparamos consulta
        $statement = $conexion->prepare($consulta);
        $statement->bind_param("sssdssiii", $nombre, $descripcion, $tipo, $valor, $codigo, $fechaFin, $activa, $puntosNecesarios, $id);

        // Ejecutamos consulta
        $correcto = $statement->execute();

        // Cerramos la consulta
        $statement->close();

        // Cerramos conexión
        $conexion->close();

        // Devolvemos si ha ido bien
        return $correcto;
    }

    // Obtener productos de una oferta
    public static function getProductosDeOferta($ofertaId)
    {
        // Abrimos conexión
        $conexion = DataBase::connect();

        // Definimos consulta
        $consulta = "SELECT p.id, p.nombre
                     FROM oferta_producto op 
                     INNER JOIN productos p ON op.producto_id = p.id 
                     WHERE op.oferta_id = ?";

        // Preparamos consulta
        $statement = $conexion->prepare($consulta);
        $statement->bind_param("i", $ofertaId);

        // Ejecutamos consulta
        $statement->execute();

        // Obtenemos resultado
        $respuesta = $statement->get_result();

        // Guardamos los resultados en la lista
        $listaProductos = [];
        while ($producto = $respuesta->fetch_assoc()) {
            $listaProductos[] = $producto;
        }

        // Cerramos la consulta
        $statement->close();

        // Cerramos conexión
        $conexion->close();

        // Devolvemos los productos de la oferta
        return $listaProductos;
    }

    // Asignar producto a una oferta
    public static function guardarOfertaProducto($ofertaId, $productoId)
    {
        // Abrimos conexión
        $conexion = DataBase::connect();

        // Borramos si ya existía esa combinación para evitar duplicados
        $consultaBorrar = "DELETE FROM oferta_producto WHERE oferta_id = ? AND producto_id = ?";
        $statementBorrar = $conexion->prepare($consultaBorrar);
        $statementBorrar->bind_param("ii", $ofertaId, $productoId);
        $statementBorrar->execute();
        $statementBorrar->close();

        // Definimos consulta de inserción
        $consulta = "INSERT INTO oferta_producto (oferta_id, producto_id) VALUES (?, ?)";

        // Preparamos consulta
        $statement = $conexion->prepare($consulta);
        $statement->bind_param("ii", $ofertaId, $productoId);

        // Ejecutamos consulta
        $correcto = $statement->execute();

        // Cerramos la consulta
        $statement->close();

        // Cerramos conexión
        $conexion->close();

        // Devolvemos si ha ido bien
        return $correcto;
    }

    // Quitar producto de una oferta
    public static function quitarOfertaProducto($ofertaId, $productoId)
    {
        // Abrimos conexión
        $conexion = DataBase::connect();

        // Definimos consulta
        $consulta = "DELETE FROM oferta_producto WHERE oferta_id = ? AND producto_id = ?";

        // Preparamos consulta
        $statement = $conexion->prepare($consulta);
        $statement->bind_param("ii", $ofertaId, $productoId);

        // Ejecutamos consulta
        $correcto = $statement->execute();

        // Cerramos la consulta
        $statement->close();

        // Cerramos conexión
        $conexion->close();

        // Devolvemos si ha ido bien
        return $correcto;
    }

    // Obtener pedidos con el nombre del cliente y ordenados
    public static function getPedidos($orden = 'fecha_desc')
    {
        // Abrimos conexión
        $conexion = DataBase::connect();

        // Definimos orden
        $orderBy = "p.fecha_pedido DESC";
        if ($orden == 'fecha_asc') $orderBy = "p.fecha_pedido ASC";
        if ($orden == 'id_asc') $orderBy = "p.id ASC";
        if ($orden == 'id_desc') $orderBy = "p.id DESC";
        if ($orden == 'total_desc') $orderBy = "p.total DESC";
        if ($orden == 'total_asc') $orderBy = "p.total ASC";
        if ($orden == 'estado_asc') $orderBy = "p.estado ASC";
        if ($orden == 'cliente_asc') $orderBy = "u.nombre ASC";

        // Definimos consulta
        $consulta = "SELECT p.id, p.usuario_id, p.estado, p.fecha_pedido, p.subtotal, p.descuento, p.total, p.metodo_pago, p.estado_pago, 
                            u.nombre AS usuario_nombre 
                     FROM pedidos p 
                     INNER JOIN usuarios u ON p.usuario_id = u.id 
                     ORDER BY " . $orderBy;

        // Ejecutamos consulta
        $respuesta = $conexion->query($consulta);

        // Guardamos los resultados en la lista
        $listaPedidos = [];
        while ($pedido = $respuesta->fetch_assoc()) {
            $listaPedidos[] = $pedido;
        }

        // Cerramos conexión
        $conexion->close();

        // Devolvemos los pedidos
        return $listaPedidos;
    }

    // Actualizar estado, estado de pago y descuento de un pedido
    public static function actualizarPedido($id, $estado, $estadoPago, $descuento)
    {
        // Abrimos conexión
        $conexion = DataBase::connect();

        // Definimos consulta
        $consulta = "UPDATE pedidos SET estado = ?, estado_pago = ?, descuento = ? WHERE id = ?";

        // Preparamos consulta
        $statement = $conexion->prepare($consulta);
        $statement->bind_param("ssdi", $estado, $estadoPago, $descuento, $id);

        // Ejecutamos consulta
        $correcto = $statement->execute();

        // Cerramos consulta y conexión
        $statement->close();
        $conexion->close();

        // Recalculamos el total por si se ha modificado el descuento
        if ($correcto) {
            self::recalcularTotalPedido($id);
        }

        // Devolvemos si ha ido bien
        return $correcto;
    }

    // Obtener líneas de detalle de un pedido
    public static function getPedidoDetalle($pedidoId)
    {
        // Abrimos conexión
        $conexion = DataBase::connect();

        // Definimos consulta
        $consulta = "SELECT id, pedido_id, producto_id, nombre_producto, precio_unitario, cantidad, subtotal 
                     FROM pedido_detalle 
                     WHERE pedido_id = ?";

        // Preparamos consulta
        $statement = $conexion->prepare($consulta);
        $statement->bind_param("i", $pedidoId);
        $statement->execute();
        $respuesta = $statement->get_result();

        // Guardamos las líneas en la lista
        $listaDetalle = [];
        while ($linea = $respuesta->fetch_assoc()) {
            $listaDetalle[] = $linea;
        }

        // Cerramos consulta y conexión
        $statement->close();
        $conexion->close();

        // Devolvemos las líneas del pedido
        return $listaDetalle;
    }

    // Añadir un producto al pedido y actualizar el precio final
    public static function agregarProductoPedido($pedidoId, $productoId, $cantidad)
    {
        // Abrimos conexión
        $conexion = DataBase::connect();

        // 1. Obtenemos el nombre y precio actual del producto
        $consultaProd = "SELECT nombre, precio FROM productos WHERE id = ?";
        $statementProd = $conexion->prepare($consultaProd);
        $statementProd->bind_param("i", $productoId);
        $statementProd->execute();
        $respuestaProd = $statementProd->get_result();
        $producto = $respuestaProd->fetch_assoc();
        $statementProd->close();

        // Si no existe, cerramos conexión
        if (!$producto) {
            $conexion->close();
            return false;
        }

        $nombreProducto = $producto['nombre'];
        $precioUnitario = (float) $producto['precio'];
        $subtotal = $precioUnitario * (int) $cantidad;

        // 2. Insertamos la línea en pedido_detalle
        $consulta = "INSERT INTO pedido_detalle (pedido_id, producto_id, nombre_producto, precio_unitario, cantidad, subtotal) 
                     VALUES (?, ?, ?, ?, ?, ?)";
        $statement = $conexion->prepare($consulta);
        $statement->bind_param("iisdid", $pedidoId, $productoId, $nombreProducto, $precioUnitario, $cantidad, $subtotal);
        $correcto = $statement->execute();

        // Cerramos consulta y conexión
        $statement->close();
        $conexion->close();

        // 3. Recalculamos el subtotal y total final del pedido
        if ($correcto) {
            self::recalcularTotalPedido($pedidoId);
        }

        return $correcto;
    }

    // Eliminar un producto del pedido y actualizar el precio final
    public static function quitarProductoPedido($detalleId, $pedidoId)
    {
        // Abrimos conexión
        $conexion = DataBase::connect();

        // Borramos posibles ingredientes asociados para evitar errores de clave foránea
        $consultaIng = "DELETE FROM pedido_detalle_ingrediente WHERE pedido_detalle_id = ?";
        $statementIng = $conexion->prepare($consultaIng);
        $statementIng->bind_param("i", $detalleId);
        $statementIng->execute();
        $statementIng->close();

        // Borramos la línea del pedido
        $consulta = "DELETE FROM pedido_detalle WHERE id = ?";
        $statement = $conexion->prepare($consulta);
        $statement->bind_param("i", $detalleId);
        $correcto = $statement->execute();

        // Cerramos consulta y conexión
        $statement->close();
        $conexion->close();

        // Recalculamos el subtotal y total final del pedido
        if ($correcto) {
            self::recalcularTotalPedido($pedidoId);
        }

        return $correcto;
    }

    // Recalcular subtotal y total final de la tabla pedidos -> CÓDIGO GENERADO CON IA
    public static function recalcularTotalPedido($pedidoId)
    {
        // Abrimos conexión
        $conexion = DataBase::connect();

        // Sumamos todos los subtotales de pedido_detalle de ese pedido
        $consultaSuma = "SELECT COALESCE(SUM(subtotal), 0) AS nuevo_subtotal FROM pedido_detalle WHERE pedido_id = ?";
        $statementSuma = $conexion->prepare($consultaSuma);
        $statementSuma->bind_param("i", $pedidoId);
        $statementSuma->execute();
        $respuestaSuma = $statementSuma->get_result();
        $filaSuma = $respuestaSuma->fetch_assoc();
        $statementSuma->close();

        $nuevoSubtotal = (float) $filaSuma['nuevo_subtotal'];

        // Obtenemos el descuento actual del pedido
        $consultaDesc = "SELECT descuento FROM pedidos WHERE id = ?";
        $statementDesc = $conexion->prepare($consultaDesc);
        $statementDesc->bind_param("i", $pedidoId);
        $statementDesc->execute();
        $respuestaDesc = $statementDesc->get_result();
        $filaDesc = $respuestaDesc->fetch_assoc();
        $statementDesc->close();

        $descuento = $filaDesc ? (float) $filaDesc['descuento'] : 0.00;
        $nuevoTotal = max(0, $nuevoSubtotal - $descuento);

        // Actualizamos subtotal y total en pedidos
        $consultaUpdate = "UPDATE pedidos SET subtotal = ?, total = ? WHERE id = ?";
        $statementUpdate = $conexion->prepare($consultaUpdate);
        $statementUpdate->bind_param("ddi", $nuevoSubtotal, $nuevoTotal, $pedidoId);
        $correcto = $statementUpdate->execute();
        $statementUpdate->close();

        // Cerramos conexión
        $conexion->close();

        return $correcto;
    }

    // Obtener usuarios
    public static function getUsuarios()
    {
        // Abrimos conexión
        $conexion = DataBase::connect();

        // Definimos consulta
        $consulta = "SELECT id, nombre, apellido1, apellido2, email, password, telefono, direccion, ciudad, fecha_nacimiento, rol, fecha_registro, puntos 
                     FROM usuarios 
                     ORDER BY id ASC";

        // Ejecutamos consulta
        $respuesta = $conexion->query($consulta);

        // Guardamos los resultados en la lista
        $listaUsuarios = [];
        while ($usuario = $respuesta->fetch_assoc()) {
            $listaUsuarios[] = $usuario;
        }

        // Cerramos conexión
        $conexion->close();

        // Devolvemos los usuarios
        return $listaUsuarios;
    }

    // Editar datos del usuario (incluyendo contraseña opcional)
    public static function editarUsuario($id, $nombre, $apellido1, $apellido2, $email, $password, $telefono, $direccion, $ciudad, $fechaNacimiento, $rol, $puntos)
    {
        // Abrimos conexión
        $conexion = DataBase::connect();

        // Si los campos opcionales llegan vacíos los dejamos como null
        if ($apellido1 == "") $apellido1 = null;
        if ($apellido2 == "") $apellido2 = null;
        if ($telefono == "") $telefono = null;
        if ($direccion == "") $direccion = null;
        if ($ciudad == "") $ciudad = null;
        if ($fechaNacimiento == "") $fechaNacimiento = null;

        // Comprobamos si se ha introducido una contraseña nueva
        if ($password != null && trim($password) != "") {

            // Consulta actualizando también la contraseña
            $consulta = "UPDATE usuarios 
                         SET nombre = ?, apellido1 = ?, apellido2 = ?, email = ?, password = ?, telefono = ?, direccion = ?, ciudad = ?, fecha_nacimiento = ?, rol = ?, puntos = ? 
                         WHERE id = ?";

            // Preparamos consulta
            $statement = $conexion->prepare($consulta);
            $statement->bind_param("ssssssssssii", $nombre, $apellido1, $apellido2, $email, $passwordHash, $telefono, $direccion, $ciudad, $fechaNacimiento, $rol, $puntos, $id);
        } else {
            // Consulta manteniendo la contraseña actual del usuario
            $consulta = "UPDATE usuarios 
                         SET nombre = ?, apellido1 = ?, apellido2 = ?, email = ?, telefono = ?, direccion = ?, ciudad = ?, fecha_nacimiento = ?, rol = ?, puntos = ? 
                         WHERE id = ?";

            // Preparamos consulta
            $statement = $conexion->prepare($consulta);
            $statement->bind_param("sssssssssii", $nombre, $apellido1, $apellido2, $email, $telefono, $direccion, $ciudad, $fechaNacimiento, $rol, $puntos, $id);
        }

        // Ejecutamos consulta
        $correcto = $statement->execute();

        // Cerramos la consulta y conexión
        $statement->close();
        $conexion->close();

        // Devolvemos si ha ido bien
        return $correcto;
    }

    // Obtener pedidos de un usuario concreto
    public static function getPedidosDeUsuario($usuarioId)
    {
        // Abrimos conexión
        $conexion = DataBase::connect();

        // Definimos consulta
        $consulta = "SELECT id, estado, fecha_pedido, subtotal, descuento, total, metodo_pago, estado_pago 
                     FROM pedidos 
                     WHERE usuario_id = ? 
                     ORDER BY fecha_pedido DESC";

        // Preparamos consulta
        $statement = $conexion->prepare($consulta);
        $statement->bind_param("i", $usuarioId);

        // Ejecutamos consulta
        $statement->execute();

        // Obtenemos resultado
        $respuesta = $statement->get_result();

        // Guardamos los resultados en la lista
        $listaPedidos = [];
        while ($pedido = $respuesta->fetch_assoc()) {
            $listaPedidos[] = $pedido;
        }

        // Cerramos la consulta y conexión
        $statement->close();
        $conexion->close();

        // Devolvemos los pedidos del usuario
        return $listaPedidos;
    }
}