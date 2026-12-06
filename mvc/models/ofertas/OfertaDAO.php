<?php 
// Incluimos el archivo de configuracion de la BBDD
include_once("config/dataBase.php");

// Incluimos la clase padre Oferta y sus dos hijas
include_once __DIR__ . '/Oferta.php';
include_once __DIR__ . '/OfertaDescuento.php';
include_once __DIR__ . '/OfertaPuntos.php';

// Creamos el DAO de las ofertas
class OfertaDAO {

    // Funcion de obtener las ofertas activas de tipo descuento
    public static function getOfertasDescuento()
    {
        // Abrimos conexión
        $conexion = DataBase::connect();

        // Definimos consulta
        $consulta = "SELECT * FROM ofertas
                     WHERE activa = true AND tipo = 'descuento'
                     AND CURDATE() BETWEEN fecha_inicio AND fecha_fin
                     ORDER BY puntos_necesarios ASC";

        // Preparamos consulta
        $statement = $conexion->prepare($consulta);

        // Ejecutamos consulta
        $statement->execute();

        // Obtenemos resultado
        $resultado = $statement->get_result();

        // Definimos consulta para buscar los productos de la oferta 
        $consultaProductos = "SELECT producto_id FROM oferta_producto WHERE oferta_id = ?";

        // Preparamos consulta de productos
        $statementProductos = $conexion->prepare($consultaProductos);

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

    // Funcion de obtener las ofertas activas de tipo puntos
    public static function getOfertasPuntos()
    {
        // Abrimos conexión
        $conexion = DataBase::connect();

        // Definimos consulta
        $consulta = "SELECT * FROM ofertas
                     WHERE activa = 1 AND tipo = 'puntos'
                     AND CURDATE() BETWEEN fecha_inicio AND fecha_fin
                     ORDER BY puntos_necesarios ASC";

        // Preparamos consulta
        $statement = $conexion->prepare($consulta);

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
}