<?php
include_once("mvc/models/usuarios/UsuarioDAO.php");

// Creamos la clase controller del pedido
class pedidoController {

    // Funcion de checkout
    public function checkout() {

        // Comprobamos que hay sesión iniciada
        if (!isset($_SESSION['usuario'])) {
            header("Location: index.php?controller=usuario&action=login");
            exit;
        }

        // El carrito no puede estar vacío
        $carrito = $_SESSION['carrito'] ?? [];
        if (empty($carrito)) {
            header("Location: index.php?controller=carrito&action=showProducts");
            exit;
        }

        // 

        // Cargamos los datos del usuario para rellenar el formulario
        $usuario = UsuarioDAO::getEmail($_SESSION['usuario']['email']);

        $subtotal = 0;
        foreach ($carrito as $item) {
            $subtotal += $item['precio'] * $item['cantidad'];
        }
        $iva = round($subtotal * 0.10, 2);
        $total = $subtotal + $iva;


        // Definimos la variable con la ruta
        $view = "mvc/views/carritoCompra/checkout.php";
        
        // La incluimos en el main.php
        include_once 'mvc/views/main.php';
    }
}