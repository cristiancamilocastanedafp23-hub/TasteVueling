<?php 
// Incluimos el archivo de configuracion de la BBDD
include_once("config/dataBase.php");

// Incluimos la clase Padre
include_once __DIR__ . '/Usuario.php';

// Creamos UsuarioDAO
class UsuarioDAO {

    // Registrar usuario
    public static function createUser($nombre, $email, $fechaNacimiento, $password)
    {
        // Abrimos conexión
        $conexion = DataBase::connect();

        //Definimos rol por defecto "cliente"
        $rol = 'cliente';

        // Definimos consulta 
        $statement = $conexion->prepare(
            "INSERT INTO usuarios (nombre, email, fecha_nacimiento, password, rol, fecha_registro)
            VALUES (?, ?, ?, ?, ?, NOW())"
        );

        // Preparamos la consulta
        $statement->bind_param("sssss", $nombre, $email, $fechaNacimiento, $password, $rol);

        // Ejecutamos la consulta 
        $correcto = $statement->execute();

        // Cerramos la consulta
        $statement->close();

        // Cerramos conexión
        $conexion->close();

        // Devolvemos si ha ido bien
        return $correcto;
    }

    // Buscar usuario por Email 
    public static function getEmail($email)
    {
        // Abrimos conexión
        $conexion = DataBase::connect();

        // Definimos consulta
        $statement = $conexion->prepare("SELECT * FROM usuarios WHERE email = ?");

        // Preparamos la consulta
        $statement->bind_param("s", $email); 

        // Ejecutamos la consulta
        $statement->execute();

        // Obtenemos resultado
        $resultado = $statement->get_result();

        $usuario = $resultado->fetch_object("Usuario");

        // Cerramos la consulta
        $statement->close();

        // Cerramos conexión
        $conexion->close();

        // Devolvemos el objeto o null
        return $usuario ?: null;
    }

    // Buscar usuario por ID
    public static function getById($id)
    {
        // Abrimos conexión
        $conexion = DataBase::connect();

        // Definimos consulta
        $statement = $conexion->prepare("SELECT * FROM usuarios WHERE id = ?");

        // Preparamos la consulta
        $statement->bind_param("i", $id);

        // Ejecutamos la consulta
        $statement->execute();

        // Obtenemos resultado
        $resultado = $statement->get_result();

        $usuario = $resultado->fetch_object("Usuario");

        // Cerramos la consulta
        $statement->close();

        // Cerramos conexión
        $conexion->close();

        // Devolvemos el objeto o null
        return $usuario ?: null;
    }

    // Actualizar los datos del usuario
    public static function updateUser($id, $nombre, $apellido1, $apellido2, $fechaNacimiento, $email, $telefono, $direccion, $ciudad)
    {
        // Abrimos conexión
        $conexion = DataBase::connect();

        // Definimos consulta
        $statement = $conexion->prepare(
            "UPDATE usuarios SET nombre = ?, apellido1 = ?, apellido2 = ?, fecha_nacimiento = ?, email = ?, telefono = ?, direccion = ?, ciudad = ?
            WHERE id = ?"
        );

        // Preparamos la consulta
        $statement->bind_param("ssssssssi", $nombre, $apellido1, $apellido2, $fechaNacimiento, $email, $telefono, $direccion, $ciudad, $id);

        // Ejecutamos la consulta
        $correcto = $statement->execute();

        // Cerramos la consulta
        $statement->close();

        // Cerramos conexión
        $conexion->close();

        // Devolvemos si ha ido bien
        return $correcto;
    }

    // Actualizar la contraseña del usuario
    public static function updatePassword($id, $password)
    {
        // Abrimos conexión
        $conexion = DataBase::connect();

        // Definimos consulta
        $statement = $conexion->prepare("UPDATE usuarios SET password = ? WHERE id = ?");

        // Preparamos la consulta (1 string y 1 entero: si)
        $statement->bind_param("si", $password, $id);

        // Ejecutamos la consulta
        $correcto = $statement->execute();

        // Cerramos la consulta
        $statement->close();

        // Cerramos conexión
        $conexion->close();

        // Devolvemos si ha ido bien
        return $correcto;
    }

    // Sumar puntos al usuario tras hacer un pedido
    public static function sumarPuntos($id, $puntos)
    {
        // Abrimos conexión
        $conexion = DataBase::connect();

        // Definimos consulta
        $statement = $conexion->prepare("UPDATE usuarios SET puntos = puntos + ? WHERE id = ?");

        // Preparamos la consulta (2 enteros: ii)
        $statement->bind_param("ii", $puntos, $id);

        // Ejecutamos la consulta
        $correcto = $statement->execute();

        // Cerramos la consulta
        $statement->close();

        // Cerramos conexión
        $conexion->close();

        // Devolvemos si ha ido bien
        return $correcto;
    }

    // Restar puntos al usuario al canjear una oferta 
    public static function restarPuntos($id, $puntos)
    {
        // Abrimos conexión
        $conexion = DataBase::connect();

        // Definimos consulta asegurando que tenga saldo suficiente
        $statement = $conexion->prepare("UPDATE usuarios SET puntos = puntos - ? WHERE id = ? AND puntos >= ?");

        // Preparamos la consulta (3 enteros: iii)
        $statement->bind_param("iii", $puntos, $id, $puntos);

        // Ejecutamos la consulta
        $statement->execute();

        // Comprobamos que realmente se haya actualizado una fila (tenía puntos suficientes)
        $correcto = $statement->affected_rows > 0;

        // Cerramos la consulta
        $statement->close();

        // Cerramos conexión
        $conexion->close();

        // Devolvemos si ha ido bien
        return $correcto;
    }
}