<?php 
// Incluimos el archivo DAO de los usuarios
include_once("mvc/models/usuarios/UsuarioDAO.php");

// Incluimos el archivo DAO de las bebidas
include_once("mvc/models/bebidas/BebidaDAO.php");

// Incluimos el archivo DAO de las ofertas
include_once("mvc/models/ofertas/OfertaDAO.php");

// Creamos la clase controller del carrito
class carritoController
{
    // Funcion que enseña los productos
    public function showProducts()
    {
        // Variable con los datos del producto
        $carrito = $_SESSION['carrito'] ?? [];

        // Sumamos el precio de todos los productos por su cantidad
        $subtotal = 0;
        foreach ($carrito as $producto) {
            $subtotal += $producto['precio'] * ($producto['cantidad'] ?? 1);
        }

        // Ofertas que el usuario puede usar
        $ofertasDisponibles = [];

        if (isset($_SESSION['usuario'])) {
            $usuario = UsuarioDAO::getEmail($_SESSION['usuario']['email']);

            $primeraCompra = true;

            foreach (OfertaDAO::getActivas() as $oferta) {
                // Ofertas que cuestan puntos: solo si le llegan
                if ($oferta->getPuntosNecesarios() > 0) {
                    if ($usuario->getPuntos() >= $oferta->getPuntosNecesarios()) {
                        $ofertasDisponibles[] = $oferta;
                    }
                }
                // Ofertas sin puntos (primera compra): solo si es su primer pedido
                elseif ($primeraCompra) {
                    $ofertasDisponibles[] = $oferta;
                }
            }
        }

        // Calculamos el descuento de la oferta elegida
        $descuento = 0;

        if (isset($_SESSION['oferta_id'])) {
            foreach ($ofertasDisponibles as $oferta) {
                if ($oferta->getId() == $_SESSION['oferta_id']) {
                    $descuento = $oferta->calcularDescuento($carrito, $subtotal);
                }
            }
        }

        // IVA (10%) sobre el subtotal ya con el descuento, y total
        $base = $subtotal - $descuento;
        $iva = $base * 0.10;
        $total = $base + $iva;

        // Definimos la variable con la ruta
        $view = "mvc/views/carritoCompra/carrito.php";
        
        // La incluimos en el main.php
        include_once 'mvc/views/main.php';
    }

    // Funcion que guarda la oferta elegida en la sesion
    public function aplicarOferta()
    {
        if ($_SERVER['REQUEST_METHOD'] == "POST") {
            $id = (int) ($_POST['oferta_id'] ?? 0);

            if ($id > 0) {
                // Guardamos la oferta elegida
                $_SESSION['oferta_id'] = $id;
            } else {
                // "Sin descuento"
                unset($_SESSION['oferta_id']);
            }
        }

        // Volvemos al carrito
        header("Location: " . url . "?controller=carrito&action=showProducts");
        exit;
    }

    // Funcion que elimina los productos
    public function eliminar()
    {
        // Obtenemos la posicion del producto en el carrito
        $posicion = (int) $_GET['posicion'];

        // Borramos el producto
        unset($_SESSION['carrito'][$posicion]);

        // Reordanmos el indice del array, ya que habremos eliminado
        // un número del array, para que no quede 1,3,4,5 sino 1,2,3,4
        $_SESSION['carrito'] = array_values($_SESSION['carrito']);

        // Redirigimos al carrito nuevamente
        header("Location: " . url . "?controller=carrito&action=showProducts");
        exit;
    }

    // Suma 1 a la cantidad del producto
    public function sumar()
    {
        // Obtenemos posicion
        $posicion = (int) $_GET['posicion'];

        // Condicional para sumar 1
        if (isset($_SESSION['carrito'][$posicion])) {
            $_SESSION['carrito'][$posicion]['cantidad'] = ($_SESSION['carrito'][$posicion]['cantidad'] ?? 1) + 1;
        }

        // Redirigimos al carrito nuevamente
        header("Location: " . url . "?controller=carrito&action=showProducts");
        exit;
    }

    // Resta 1 a la cantidad (mínimo 1)
    public function restar()
    {
        // Obtenemos posicion
        $posicion = (int) $_GET['posicion'];

        // Condicional 
        if (isset($_SESSION['carrito'][$posicion])) {
            // Minimo siempre habrá 1
            $cantidad = $_SESSION['carrito'][$posicion]['cantidad'] ?? 1;

            //Si es mayor que 1, restamos 1
            if ($cantidad > 1) {
                $_SESSION['carrito'][$posicion]['cantidad'] = $cantidad - 1;
            }
        }

        // Redirigimos
        header("Location: " . url . "?controller=carrito&action=showProducts");
        exit;
    }

    // Añade una bebida directamente al carrito
    public function anadirBebida()
    {
        // Obtenemos el id y el tipo del producto
        $id = (int) $_GET['id'];
        $tipo = (int) $_GET['tipo'];

        // Buscamos la bebida en la base de datos
        $bebida = BebidaDAO::getId($id);

        // Si no existe, mostramos el error
        if (!$bebida) {
            showError(404, "No existe la bebida");
        }

        // Buscamos si la bebida ya está en el carrito
        $encontrado = false;

        foreach ($_SESSION['carrito'] ?? [] as $posicion => $item) {
            if ($item['id'] == $bebida->getId() && ($item['tipo'] ?? null) == $tipo) {
                $_SESSION['carrito'][$posicion]['cantidad'] = ($item['cantidad'] ?? 1) + 1;
                $encontrado = true;
            }
        }

        // Si no estaba, la añadimos como línea nueva
        if (!$encontrado) {
            $_SESSION['carrito'][] = [
                'id'           => $bebida->getId(),
                'tipo'         => $tipo,
                'imagen'       => $bebida->getImagen(),
                'nombre'       => $bebida->getNombre(),
                'ingredientes' => [],
                'normales'     => [],
                'extras'       => [],
                'quitados'     => [],
                'precio'       => (float) $bebida->getPrecio(),
                'cantidad'     => 1
            ];
        }

        // Redirigimos al carrito
        header("Location: " . url . "?controller=carrito&action=showProducts");
        exit;
    }
}