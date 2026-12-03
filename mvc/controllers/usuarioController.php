<?php

// Incluimos el archivo DAO de los usuarios
include_once("mvc/models/usuarios/UsuarioDAO.php");

// Creamos la clase controller del home
class usuarioController
{
    // Registro del usuario
    public function register()
    {
        // Condicional para verificar que nos llegan los datos por el post
        if($_SERVER['REQUEST_METHOD'] == "POST"){

            // Obtenemos los datos y los limpiamos
            $nombre = trim($_POST["nombre"] ?? '');
            $fechaNacimiento = trim($_POST["fecha-nacimiento"] ?? '');
            $email = trim($_POST["email"] ?? '');
            $password = trim($_POST["password"] ?? '');

            // Comprobamos que no falte ningún campo
            if ($nombre === '' || $email === '' || $fechaNacimiento === '' || $password === '') {
                $_SESSION['error_registro'] = "Rellena todos los campos.";
            }
            // Comprobamos que la fecha de nacimiento sea válida
            elseif ($fechaNacimiento > '2008-12-31' || $fechaNacimiento < '1910-01-01') {
                $_SESSION['error_registro'] = "La fecha de nacimiento no es válida.";
            }
            // Comprobamos que el email no exista ya
            elseif (UsuarioDAO::getEmail($email) !== null) {
                $_SESSION['error_registro'] = "Ya existe una cuenta con ese correo.";
            }
            // Si todo es válido, creamos el usuario
            else {
                UsuarioDAO::createUser($nombre, $email, $fechaNacimiento, $password);
                $_SESSION['registro_valido'] = "Cuenta creada. Ya puedes acceder.";
            }
        }

        // Redirigimos siempre, sea POST O no
        header("Location:" .url);
        exit;
    }

    // Login del usuario
    public function login()
    {
        // Comprobamos que el servidor recibe por post
        if ($_SERVER['REQUEST_METHOD'] == "POST") {

            // Obtenemos email y password, limpiamos los datos
            $email = trim($_POST["email"] ?? '');
            $password = trim($_POST["password"] ?? '');

            // Buscamos el usuario por su email
            $usuario = UsuarioDAO::getEmail($email);

            // Hacemos la verificacion
            if ($usuario === null || $password !== $usuario->getPassword()) {
                $_SESSION['error_login'] = "Datos incorrectos";
            } else {
                // Si la sesión es correcta, guardamos los datos
                $_SESSION['usuario'] = [
                    'id'     => $usuario->getId(),
                    'nombre' => $usuario->getNombre(),
                    'email'  => $usuario->getEmail(),
                    'rol'    => $usuario->getRol()
                ];
            }
        }

        // Redirigimos siempre, sea POST o no
        header("Location: " . url);
        exit;
    }

    // Funcion para cerrar sesión
    public function logout()
    {
        // Vaciamos la sesión
        $_SESSION = [];
        
        // Destruimos los datos de la sesión en el servidor
        session_destroy();

        // Redirigimos al inicio
        header("Location:" . url);
        exit;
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

    // Sumar puntos al usuario tras completar un pedido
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

    // Restar puntos al usuario al canjear una oferta (valida saldo suficiente en SQL)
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

        // Comprobamos que realmente se haya actualizado una fila, es decir,
        // que habia puntos suficientes, para evitar negativos
        $correcto = $statement->affected_rows > 0;

        // Cerramos la consulta
        $statement->close();

        // Cerramos conexión
        $conexion->close();

        // Devolvemos si ha ido bien
        return $correcto;
    }
}