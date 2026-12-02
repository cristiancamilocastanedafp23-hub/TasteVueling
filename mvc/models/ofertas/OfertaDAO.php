<?php 
// Incluimos el archivo de configuracion de la BBDD
include_once("config/dataBase.php");

// Incluimos la clase Plato
include_once __DIR__ . '/Oferta.php';

// Incluimos la clase que controla el que la oferta es de tipo descuento
include_once("mvc/models/ofertas/OfertaDescuento.php");

// Creamos el DAO de las ofertas
class OfertaDAO {

    // Funcion que recupera solo las ofertas activas y dentro de fechas
    public static function getActivas()
    {
        // Abrimos conexión
        $conexion = DataBase::connect();

        // Definimos consulta
        $statement = $conexion->prepare(
            "SELECT * FROM ofertas
            WHERE activa = 1 AND CURDATE() BETWEEN fecha_inicio AND fecha_fin"
        );

        // Ejecutamos consulta
        $statement->execute();

        // Obtenemos resultado
        $resultado = $statement->get_result();

        // Creamos un array para guardar los resultados
        $ofertas = [];

        // Guardamos lo que la consulta obtenga en el array
        while ($oferta = $resultado->fetch_object("OfertaDescuento")) {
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