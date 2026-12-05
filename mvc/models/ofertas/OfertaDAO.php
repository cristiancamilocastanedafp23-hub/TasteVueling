<?php 
// Incluimos el archivo de configuracion de la BBDD
include_once("config/dataBase.php");

// Incluimos la clase padre Oferta y sus hijas
include_once __DIR__ . '/Oferta.php';
include_once __DIR__ . '/OfertaDescuento.php';
include_once __DIR__ . '/OfertaPuntos.php';

// Creamos el DAO de las ofertas
class OfertaDAO {

// Funcion de obtener las ofertas activas (sin puntos)
    public static function getActivas()
    {
        // Abrimos conexión
        $conexion = DataBase::connect();

        // Definimos consulta
        $statement = $conexion->prepare(
            "SELECT * FROM ofertas
            WHERE activa = 1
            AND CURDATE() BETWEEN fecha_inicio AND fecha_fin"
        );

        // Ejecutamos consulta
        $statement->execute();

        // Obtenemos resultado
        $resultado = $statement->get_result();

        // Definimos consulta para buscar los productos a la oferta
        $statementProductos = $conexion->prepare(
            "SELECT producto_id FROM oferta_producto WHERE oferta_id = ?"
        );

        // Creamos un array para guardar posteriormente los resultados
        $ofertas = [];

        // Guardamos lo que la consulta obtenga en el array
        while ($oferta = $resultado->fetch_object("OfertaDescuento")) {
            // Obtenemos el id de la oferta actual
            $ofertaId = (int) $oferta->getId();

            // Rellenamos y ejecutamos la consulta de productos
            $statementProductos->bind_param("i", $ofertaId);
            $statementProductos->execute();

            // Obtenemos resultado de los productos
            $resultadoProductos = $statementProductos->get_result();

            // Guardamos los IDs de los productos en un array
            $idsProductos = [];
            while ($fila = $resultadoProductos->fetch_assoc()) {
                $idsProductos[] = (int) $fila['producto_id'];
            }

            // Asignamos los productos a la oferta y la añadimos al array
            $oferta->setProductos($idsProductos);
            $ofertas[] = $oferta;
        }

        // Cerramos las consultas
        $statementProductos->close();
        $statement->close();

        // Cerramos conexión
        $conexion->close();

        // Devolvemos el array
        return $ofertas;
    }

    // Funcion de obtener las ofertas canjeables por puntos
    public static function getOfertasPuntos()
    {
        // Abrimos conexión
        $conexion = DataBase::connect();

        // Definimos consulta
        $statement = $conexion->prepare(
            "SELECT * FROM ofertas
            WHERE activa = 1 AND puntos_necesarios > 0
            AND CURDATE() BETWEEN fecha_inicio AND fecha_fin
            ORDER BY puntos_necesarios ASC"
        );

        // Ejecutamos consulta
        $statement->execute();

        // Obtenemos resultado
        $resultado = $statement->get_result();

        // Creamos un array para guardar posteriormente los resultados
        $ofertas = [];

        // Guardamos lo que la consulta obtenga en el array
        while ($oferta = $resultado->fetch_object("OfertaPuntos")) {
            $ofertas[] = $oferta;
        }

        // Cerramos la consulta
        $statement->close();

        // Cerramos conexión
        $conexion->close();

        // Devolvemos el array
        return $ofertas;
    }

    // Funcion de obtener una oferta de puntos por ID
    public static function getOfertaPuntosById($id)
    {
        // Abrimos conexión
        $conexion = DataBase::connect();

        // Definimos consulta
        $statement = $conexion->prepare(
            "SELECT * FROM ofertas
            WHERE id = ? AND activa = 1 AND puntos_necesarios > 0
            AND CURDATE() BETWEEN fecha_inicio AND fecha_fin"
        );

        // Rellenamos la consulta
        $statement->bind_param("i", $id);

        // Ejecutamos consulta
        $statement->execute();

        // Obtenemos resultado
        $resultado = $statement->get_result();

        // Hacemos fetch
        $oferta = $resultado->fetch_object("OfertaPuntos");

        // Cerramos la consulta
        $statement->close();

        // Cerramos conexión
        $conexion->close();

        // Devolvemos la oferta (o null si no existe)
        return $oferta;
    }
}