<?php
// Incluimos los DAO necesarios
include_once("mvc/models/pedidos/PedidoDAO.php");
include_once("mvc/models/ofertas/OfertaDAO.php");
include_once("mvc/models/usuarios/UsuarioDAO.php");

// Creamos la clase controller del pedido
class pedidoController
{
    // Funcion que enseña el checkout antes de pagar
    public function checkout()
    {
        // Solo con sesión iniciada y con productos en el carrito
        if (!isset($_SESSION['usuario']) || empty($_SESSION['carrito'])) {
            header("Location: " . url . "?controller=carrito&action=showProducts");
            exit;
        }

        // Datos del usuario para rellenar el formulario
        $usuario = UsuarioDAO::getById($_SESSION['usuario']['id']);

        // Si no hay usuario, volvemos a la home
        if (!$usuario) {
            unset($_SESSION['usuario']);
            header("Location: " . url);
            exit;
        }

        // Productos del carrito
        $carrito = $_SESSION['carrito'];

        // Calculamos los importes
        $importes  = $this->calcularImportes($carrito, $usuario);
        $subtotal  = $importes['subtotal'];
        $descuento = $importes['descuento'];
        $iva       = $importes['iva'];
        $total     = $importes['total'];

        // Indicamos que es el segundo paso de la compra
        $pasoCompra = 2;

        // Definimos la variable con la ruta
        $view = "mvc/views/carritoCompra/checkout.php";

        // La incluimos en el main.php
        include_once 'mvc/views/main.php';
    }

    // Funcion que guarda el pedido
    public function confirmar()
    {
        // Solo con sesión iniciada, con productos y que reciba POST, sino al carrito
        if (!isset($_SESSION['usuario']) || empty($_SESSION['carrito']) || $_SERVER['REQUEST_METHOD'] != "POST") {
            header("Location: " . url . "?controller=carrito&action=showProducts");
            exit;
        }

        // Metodo de pago elegido (solo los 3 que tenemos, sino vacio y que llegue null)
        $metodoPago = $_POST['metodo_pago'] ?? '';

        // Si no esta, mandamos al checkout
        if (!in_array($metodoPago, ['tarjeta', 'bizum', 'efectivo'])) {
            header("Location: " . url . "?controller=pedido&action=checkout");
            exit;
        }

        // Comprobamos que el usuario existe en BBDD
        $usuario = UsuarioDAO::getById($_SESSION['usuario']['id']);

        // Si no a la home
        if (!$usuario) {
            unset($_SESSION['usuario']);
            header("Location: " . url);
            exit;
        }

        // Volvemos a calcular los importes 
        $carrito  = $_SESSION['carrito'];
        $importes = $this->calcularImportes($carrito, $usuario);

        // Si ha usado una oferta de puntos, los restamos de forma atómica antes de crear el pedido
        if ($importes['puntos_usados'] > 0) {
            $canjeado = UsuarioDAO::restarPuntos($usuario->getId(), $importes['puntos_usados']);

            if (!$canjeado) {
                unset($_SESSION['oferta_id']);
                header("Location: " . url . "?controller=pedido&action=checkout");
                exit;
            }
        }

        // Guardamos el pedido (queda como confirmado)
        $pedidoId = PedidoDAO::guardarPedido(
            $usuario->getId(),
            $importes['subtotal'],
            $importes['descuento'],
            $importes['total'],
            $metodoPago,
            $carrito
        );

        // Calculamos y sumamos los puntos ganados por la compra
        $puntosGanados = (int) floor($importes['total'] * 10);
        if ($puntosGanados > 0) {
            UsuarioDAO::sumarPuntos($usuario->getId(), $puntosGanados);
        }

        // Vaciamos el carrito y la oferta usada
        unset($_SESSION['carrito']);
        unset($_SESSION['oferta_id']);

        // Guardamos que acabamos de confirmar un pedido
        $_SESSION['pedido_confirmado'] = $pedidoId;

        // Redirigimos a la pagina de confirmacion
        header("Location: " . url . "?controller=pedido&action=confirmado");
        exit;
    }

    // Funcion que enseña la pagina de pedido confirmado
    public function confirmado()
    {
        // Si no acaba de hacer un pedido, volvemos al inicio
        if (!isset($_SESSION['pedido_confirmado']) || !isset($_SESSION['usuario'])) {
            header("Location: " . url);
            exit;
        }

        // Quitamos el aviso para que al recargar no se vuelva a enseñar
        unset($_SESSION['pedido_confirmado']);

        // Recuperamos el pedido recién creado y los datos del usuario (con puntos actualizados)
        $pedido  = PedidoDAO::getUltimo($_SESSION['usuario']['id']);
        $usuario = UsuarioDAO::getById($_SESSION['usuario']['id']);

        // Si por algún motivo no existe el pedido en BBDD, volvemos al inicio
        if (!$pedido) {
            header("Location: " . url);
            exit;
        }

        // Indicamos que es el tercer paso
        $pasoCompra = 3;

        // Definimos la variable con la ruta
        $view = "mvc/views/carritoCompra/pedidoConfirmado.php";

        // La incluimos en el main.php
        include_once 'mvc/views/main.php';
    }

    // Funcion que calcula subtotal, descuento, IVA, total y puntos usados
    private function calcularImportes($carrito, $usuario)
    {
        // Sumamos el precio de todos los productos por su cantidad
        $subtotal = 0;
        foreach ($carrito as $producto) {
            $subtotal += $producto['precio'] * ($producto['cantidad'] ?? 1);
        }

        $descuento    = 0;
        $puntosUsados = 0;

        if (isset($_SESSION['oferta_id'])) {
            $puntosUsuario = (int) $usuario->getPuntos();

            // 1. Comprobamos si es una oferta de descuento (%)
            foreach (OfertaDAO::getOfertasDescuento() as $oferta) {
                if ($oferta->getId() == 1 && !PedidoDAO::primeraCompra($usuario->getId())) {
                    continue;
                }

                if ($oferta->getId() == $_SESSION['oferta_id'] &&
                    $puntosUsuario >= $oferta->getPuntosNecesarios()) {
                    $descuento    = $oferta->calcularDescuento($carrito, $subtotal);
                    $puntosUsados = (int) $oferta->getPuntosNecesarios();
                }
            }

            // 2. Si no aplicó oferta de descuento, comprobamos si es una oferta de puntos (€ fijos)
            if ($puntosUsados == 0 && $descuento == 0) {
                foreach (OfertaDAO::getOfertasPuntos() as $ofertaPuntos) {
                    if ($ofertaPuntos->getId() == $_SESSION['oferta_id'] &&
                        $puntosUsuario >= $ofertaPuntos->getPuntosNecesarios()) {
                        $descuento    = $ofertaPuntos->calcularDescuento($carrito, $subtotal);
                        $puntosUsados = (int) $ofertaPuntos->getPuntosNecesarios();
                    }
                }
            }
        }

        // IVA (10%) sobre el subtotal ya con el descuento, y total
        $base  = $subtotal - $descuento;
        $iva   = $base * 0.10;
        $total = $base + $iva;

        return [
            'subtotal'      => $subtotal,
            'descuento'     => $descuento,
            'iva'           => $iva,
            'total'         => $total,
            'puntos_usados' => $puntosUsados
        ];
    }
}