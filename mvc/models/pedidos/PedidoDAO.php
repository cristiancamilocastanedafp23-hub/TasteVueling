<?php
// Incluimos el archivo de configuracion de la BBDD
include_once("config/dataBase.php");

// Incluimos la clase Pedido
include_once("mvc/models/pedidos/Pedido.php");

// Creamos el DAO de pedido
class PedidoDAO {
    
    // Funcion para comprobar si el usuario aún no tiene ningún pedido
    public static function primeraCompra($usuarioId)
    {
        // Abrimos conexión
        $conexion = DataBase::connect();

        // Definimos consulta
        $consulta = "SELECT COUNT(*) AS total FROM pedidos WHERE usuario_id = ? AND estado != 'cancelado'";

        // Preparamos consulta
        $statement = $conexion->prepare($consulta);
        $statement->bind_param("i", $usuarioId);

        // Ejecutamos consulta
        $statement->execute();

        // Obtenemos resultado
        $resultado = $statement->get_result();
        $fila = $resultado->fetch_assoc();

        // Cerramos la consulta
        $statement->close();

        // Cerramos conexión
        $conexion->close();

        // Devolvemos true si no tiene pedidos
        return $fila['total'] == 0;
    }

    // Funcion para guardar el pedido completo y devolver su ID
    public static function guardarPedido($usuarioId, $subtotal, $descuento, $total, $metodoPago, $carrito)
    {
        // Abrimos conexión
        $conexion = DataBase::connect();

        // Definimos el estado como confirmado
        $estado = "confirmado";

        // Definimos el estado_pago como pagado
        $estadoPago = "pagado";

        $consultaPedido = "INSERT INTO pedidos (usuario_id, estado, fecha_pedido, subtotal, descuento, total, metodo_pago, estado_pago)
                           VALUES (?, ?, NOW(), ?, ?, ?, ?, ?)";

        // Preparamos consulta del pedido
        $statementPedido = $conexion->prepare($consultaPedido);
        $statementPedido->bind_param("isdddss", $usuarioId, $estado, $subtotal, $descuento, $total, $metodoPago, $estadoPago);

        // Ejecutamos consulta del pedido
        $statementPedido->execute();

        // Obtenemos el ID del pedido recién creado
        // asi podemos enlazarlo con las tablas "hijas"
        $pedidoId = $conexion->insert_id;

        // Cerramos la consulta del pedido
        $statementPedido->close();

        // Definimos consultas para las líneas de detalle y sus ingredientes
        $consultaDetalle = "INSERT INTO pedido_detalle (pedido_id, producto_id, nombre_producto, precio_unitario, cantidad, subtotal)
                            VALUES (?, ?, ?, ?, ?, ?)";

        $consultaIngrediente = "INSERT INTO pedido_detalle_ingrediente (pedido_detalle_id, ingrediente_id, nombre_ingrediente, precio_extra, accion)
                                VALUES (?, ?, ?, ?, ?)";

        // Preparamos ambas consultas fuera del bucle para reutilizarlas
        $statementDetalle = $conexion->prepare($consultaDetalle);
        $statementIngrediente = $conexion->prepare($consultaIngrediente);

        // Recorremos cada producto del carrito
        foreach ($carrito as $producto) {
            // Cantidad del producto será la cantidad del producto o siempre minimo 1
            $cantidad = $producto['cantidad'] ?? 1;

            // El subtotal será el precio por la cantidad
            $subtotalLinea = $producto['precio'] * $cantidad;

            // Ejecutamos consulta de la línea de detalle
            $statementDetalle->bind_param("iisdid", $pedidoId, $producto['id'], $producto['nombre'], $producto['precio'], $cantidad, $subtotalLinea);
            $statementDetalle->execute();

            // Obtenemos el ID de la línea recién creada
            $detalleId = $conexion->insert_id;

            // Guardamos los normales de esa línea
            foreach ($producto['normales'] ?? [] as $normal) {
                $accion = "normal";
                $statementIngrediente->bind_param("iisds", $detalleId, $normal['id'], $normal['nombre'], $normal['precio'], $accion);
                $statementIngrediente->execute();
            }

            // Guardamos los extras de esa línea
            foreach ($producto['extras'] ?? [] as $extra) {
                $accion = "extra";
                $statementIngrediente->bind_param("iisds", $detalleId, $extra['id'], $extra['nombre'], $extra['precio'], $accion);
                $statementIngrediente->execute();
            }

            // Guardamos los ingredientes quitados de esa línea
            foreach ($producto['quitados'] ?? [] as $quitado) {
                $accion = "quitado";
                $statementIngrediente->bind_param("iisds", $detalleId, $quitado['id'], $quitado['nombre'], $quitado['precio'], $accion);
                $statementIngrediente->execute();
            }
        }

        // Cerramos las consultas
        $statementDetalle->close();
        $statementIngrediente->close();

        // Cerramos conexión
        $conexion->close();

        // Devolvemos el ID del pedido creado
        return $pedidoId;
    }

    // Funcion para obtener el ultimo pedido del usuario
    public static function getUltimo($usuarioId)
    {
        // Abrimos conexión
        $conexion = DataBase::connect();

        // Definimos consulta
        $consulta = "SELECT * FROM pedidos WHERE usuario_id = ? ORDER BY fecha_pedido DESC, id DESC LIMIT 1";

        // Preparamos consulta
        $statement = $conexion->prepare($consulta);
        $statement->bind_param("i", $usuarioId);

        // Ejecutamos consulta
        $statement->execute();

        // Obtenemos resultado
        $resultado = $statement->get_result();
        $pedido = $resultado->fetch_object("Pedido");

        // Cerramos la consulta
        $statement->close();

        // Cerramos conexión
        $conexion->close();

        // Devolvemos el pedido 
        return $pedido;
    }

    // Funcion para obtener todos los pedidos del usuario (el más reciente primero)
    public static function getPorUsuario($usuarioId)
    {
        //Abrimos conexión
        $conexion = DataBase::connect();

        // Definimos consulta y prepramos consulta
        $statement = $conexion->prepare("SELECT * FROM pedidos WHERE usuario_id = ? ORDER BY fecha_pedido DESC, id DESC");
        $statement->bind_param("i", $usuarioId);

        // Ejecutamos consulta
        $statement->execute();

        // Obtenemos resultado
        $resultado = $statement->get_result();

        // Array para guardar los pedidos
        $pedidos = [];

        // Bucle para añadir los pedidos
        while ($pedido = $resultado->fetch_object("Pedido")) {
            $pedidos[] = $pedido;
        }

        // Cerramos la consulta
        $statement->close();

        // Cerramos la conexión
        $conexion->close();

        // Devolvemos los pedidos
        return $pedidos;
    }

    // Funcion para obtener los productos de un pedido (cada uno con sus ingredientes)
    public static function getDetalles($pedidoId)
    {
        // Abrimos conexión
        $conexion = DataBase::connect();

        // Definimos consulta y prepramos consulta
        $statement = $conexion->prepare("SELECT * FROM pedido_detalle WHERE pedido_id = ?");
        $statement->bind_param("i", $pedidoId);

        // Ejecutamos consulta
        $statement->execute();

        // Guardamos los resultados
        $resultado = $statement->get_result();

        // Array para guardar los detalles
        $detalles = [];

        // Bucle para ir añadiendo los detalles
        while ($detalle = $resultado->fetch_object()) {
            // Añadimos a cada línea sus extras y quitados
            $detalle->ingredientes = self::getIngredientesDetalle($conexion, $detalle->id);
            $detalles[] = $detalle;
        }

        // Cerramos consulta
        $statement->close();

        // Cerramos conexión
        $conexion->close();

        //Devolvemos los detalles
        return $detalles;
    }

    // Funcion para obtener los extras y quitados de una línea del pedido
    private static function getIngredientesDetalle($conexion, $detalleId)
    {
        // Definimos consulta y prepramos consulta
        $statement = $conexion->prepare(
            "SELECT nombre_ingrediente, precio_extra, accion FROM pedido_detalle_ingrediente
            WHERE pedido_detalle_id = ? AND accion != 'normal'"
        );

        // Definimos consulta y prepramos consulta
        $statement->bind_param("i", $detalleId);
        $statement->execute();

        // Ejecutamos consulta
        $resultado = $statement->get_result();

        // Array para guardar los ingredientes extras o quitados
        $ingredientes = [];

        // Bucle para ir añadiendo
        while ($ingrediente = $resultado->fetch_object()) {
            $ingredientes[] = $ingrediente;
        }

        // Cerramos consulta
        $statement->close();

        // Devolvemos
        return $ingredientes;
    }

}