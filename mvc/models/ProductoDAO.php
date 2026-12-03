<?php 
// Incluimos el archivo de configuracion de la BBDD
include_once("config/dataBase.php");

// Creamos el DAO de productos
class ProductoDAO {

    // Funcion para obtener todos los productos en formato JSON
    public static function getAllJson()
    {
        // Abrimos conexión
        $conexion = DataBase::connect();

        // Definimos consulta
        $consulta = "SELECT * FROM productos ORDER BY id";

        // Preparamos consulta
        $statement = $conexion->prepare($consulta);

        // Ejecutamos consulta
        $statement->execute();

        // Obtenemos resultado
        $resultado = $statement->get_result();

        // Creamos un array para guardar posteriormente los resultados
        $productos = [];

        // Guardamos cada fila como array asociativo (para que json_encode lea los datos)
        while ($fila = $resultado->fetch_assoc()) {
            $productos[] = $fila;
        }

        // Cerramos la consulta
        $statement->close();

        // Cerramos conexión
        $conexion->close();

        // Devolvemos el array convertido a JSON conservando tildes y eñes
        return json_encode($productos, JSON_UNESCAPED_UNICODE);
    }
}