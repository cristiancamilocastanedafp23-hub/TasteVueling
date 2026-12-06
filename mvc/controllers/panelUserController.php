<?php

// Incluimos el archivo DAO de los Usuarios
include_once("mvc/models/usuarios/UsuarioDAO.php");

// Incluimos el DAO de Ofertas
include_once('mvc/models/ofertas/OfertaDAO.php');

// Incluimos el DAO de Pedidos
include_once('mvc/models/pedidos/PedidoDAO.php');

// Creamos la clase controller del panel de usuario
class panelUserController
{
    // Funcion que enseña los datos
    public function index()
    {
        // Si no hay sesión, volvemos al inicio
        if (!isset($_SESSION['usuario'])) {
            header("Location: " . url);
            exit;
        }

        // Datos actualizados del usuario
        $usuario = UsuarioDAO::getEmail($_SESSION['usuario']['email']);

        // Recuperamos las ofertas activas para enseñarlas en el panel
        $ofertas = array_merge(
            OfertaDAO::getOfertasDescuento(),
            OfertaDAO::getOfertasPuntos()
        );

        // Recuperamos los pedidos del usuario 
        $pedidos = PedidoDAO::getPorUsuario($usuario->getId());

        // Y creamos un array para guardar los detalles
        $detallesPedidos = [];

        // Bucle para guardar los detalles
        foreach ($pedidos as $pedido) {
            $detallesPedidos[$pedido->getId()] = PedidoDAO::getDetalles($pedido->getId());
        }

        // Definimos la variable con la ruta
        $view = "mvc/views/panelUsuario/panelUser.php";
        
        // La incluimos en el main.php
        include_once 'mvc/views/main.php';
    }

    // Guardar los datos editados
    public function actualizar()
    {
        // Si no hay sesión, volvemos al inicio
        if (!isset($_SESSION['usuario'])) {
            header("Location: " . url);
            exit;
        }

        // Comprobamos que llegan datos por POST
        if ($_SERVER['REQUEST_METHOD'] == "POST") {

            // Obtenemos los datos y los limpiamos
            $nombre          = trim($_POST["nombre"] ?? '');
            $apellido1       = trim($_POST["apellido1"] ?? '');
            $apellido2       = trim($_POST["apellido2"] ?? '');
            $fechaNacimiento = trim($_POST["fecha-nacimiento"] ?? '');
            $email           = trim($_POST["email"] ?? '');
            $telefono        = trim($_POST["telefono"] ?? '');
            $direccion       = trim($_POST["direccion"] ?? '');
            $ciudad          = trim($_POST["ciudad"] ?? '');
            $password        = trim($_POST["password"] ?? '');

            // Comprobamos los campos obligatorios
            if ($nombre === '' || $email === '' || $fechaNacimiento === '') {
                $_SESSION['panel_error'] = "Rellena nombre, fecha y email.";
            }
            // Longitud del nombre
            elseif (strlen($nombre) < 2 || strlen($nombre) > 50) {
                $_SESSION['panel_error'] = "El nombre debe tener entre 2 y 50 caracteres.";
            }
            // Longitud de los apellidos
            elseif (strlen($apellido1) > 50 || strlen($apellido2) > 50) {
                $_SESSION['panel_error'] = "Cada apellido puede tener como máximo 50 caracteres.";
            }
            // Formato del email
            elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $_SESSION['panel_error'] = "El correo no es válido.";
            }
            // Longitud del email
            elseif (strlen($email) > 100) {
                $_SESSION['panel_error'] = "El correo no puede superar los 100 caracteres.";
            }
            // Teléfono: 9 números (Solo si ha rellenado)
            elseif ($telefono !== '' && !preg_match('/^[0-9]{9}$/', $telefono)) {
                $_SESSION['panel_error'] = "El teléfono debe tener 9 números.";
            }
            // Dirección: máximo 150 caracteres
            elseif (strlen($direccion) > 150) {
                $_SESSION['panel_error'] = "La dirección no puede superar los 150 caracteres.";
            }
            // Ciudad: máximo 100 caracteres 
            elseif (strlen($ciudad) > 100) { 
                $_SESSION['panel_error'] = "La ciudad no puede superar los 100 caracteres.";
            }
            // Contraseña: mínimo 6 caracteres (solo si ha escrito una)
            elseif ($password !== '' && strlen($password) < 6) {
                $_SESSION['panel_error'] = "La contraseña debe tener al menos 6 caracteres.";
            }
            else {
                // Comprobamos que el email no lo use otra cuenta
                $emailExistente = UsuarioDAO::getEmail($email);

                if ($emailExistente !== null && $emailExistente->getId() != $_SESSION['usuario']['id']) {
                    $_SESSION['panel_error'] = "Ese correo ya está en uso.";
                } else {
                    // Guardamos los datos
                    UsuarioDAO::updateUser($_SESSION['usuario']['id'], $nombre, $apellido1, $apellido2, $fechaNacimiento, $email, $telefono, $direccion, $ciudad);

                    // Solo cambiamos la contraseña si ha escrito una nueva
                    if ($password !== '') {
                        UsuarioDAO::updatePassword($_SESSION['usuario']['id'], $password);
                    }

                    // Actualizamos también la sesión
                    $_SESSION['usuario']['nombre'] = $nombre;
                    $_SESSION['usuario']['email'] = $email;
                    $_SESSION['panel_ok'] = "Datos actualizados.";
                }
            }
        }

        // Volvemos al panel
        header("Location: " . url . "?controller=panelUser&action=index");
        exit;
    }
}