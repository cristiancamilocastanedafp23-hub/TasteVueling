<?php
// Incluimos el archivo DAO de los puntos 
include_once("mvc/models/usuarios/UsuarioDAO.php");

// Incluimos el archivo DAO de las categorias
include_once("mvc/models/categorias/CategoriaDAO.php");

// Incluimos el archivo DAO de los platos de la carta
include_once("mvc/models/platos/PlatoDAO.php");

// Incluimos el archivo DAO de los postres de la carta
include_once("mvc/models/postres/PostreDAO.php");

// Incluimos el archivo DAO de los ingredientes de los productos
include_once("mvc/models/ingredientes/Ingrediente_ProductoDAO.php");

// Incluimos el archivo DAO de los ingredientes de los productos
include_once("mvc/models/ingredientes/AlergenoDAO.php");

// Creamos la clase controller de producto
class productoController
{
    // Muestra la página de edición de un plato o postre
    public function detalle()
    {
        // Convertimos el id y el tipo en enteros
        $id = (int) $_GET['id'];
        $tipo = (int) $_GET['tipo'];

        // Elegimos el DAO según el tipo (1 = plato, 2 = postre)
        if ($tipo === 1) {
            $producto = PlatoDAO::getId($id);
        } elseif ($tipo === 2) {
            $producto = PostreDAO::getId($id);
        } else {
            $producto = null;
        }

        // Si no existe el producto, mostramos el error
        if (!$producto) {
            showError(404, "No existe el producto");
        }

        // Nombre de la categoría del producto
        $nombreCategoria = CategoriaDAO::getNombreById($producto->getCategoriaId());
        
        // Obtenemos los ingredientes del producto (base, incluido y extra)
        $ingredientes = Ingrediente_ProductoDAO::getIngredientesProductoById($id);

        // Lista vacía para recoger los ingredientes base
        $ingredientesBase = [];

        // Bucle para recorrer los ingredientes
        foreach ($ingredientes as $ingrediente) {
            // Guardamos el nombre de los ingredientes base
            if ($ingrediente->getTipo() === "base") {
                $ingredientesBase[] = $ingrediente->getNombre();
            }
        }

        // Obtenemos los alérgenos asociados al producto
        $alergenos = AlergenoDAO::getAlergenosByProductoId($id);

        // Hacemos una lista de los ingredientes marcados
        $marcados = [];

        // Abrimos el form, donde nos llegaran los ingredientes enviados
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            // El usuario ha enviado el formulario: cogemos lo que ha marcado
            $enviados = $_POST['ingredientes'] ?? [];

            // Bucle para recorrer los ingredientes del producto
            foreach ($ingredientes as $ingrediente) {
                // Los base siempre vanm, el resto solo si el usuario lo ha marcado
                if ($ingrediente->getTipo() === 'base' || in_array($ingrediente->getIngredienteId(), $enviados)) {
                    $marcados[] = $ingrediente->getIngredienteId();
                }
            }
        } else {
            // Primera vez: base e incluidos marcados, extras sin marcar
            foreach ($ingredientes as $ingrediente) {
                if ($ingrediente->getTipo() === 'base' || $ingrediente->getTipo() === 'incluido') {
                    $marcados[] = $ingrediente->getIngredienteId();
                }
            }
        }

        // Precio total: precio del producto + extras marcados
        $precioTotal = (float) $producto->getPrecio();
        foreach ($ingredientes as $ingrediente) {
            if ($ingrediente->getTipo() === 'extra' && in_array($ingrediente->getIngredienteId(), $marcados)) {
                $precioTotal += (float) $ingrediente->getPrecioExtra();
            }
        }

        // Obtenemos los puntos que gana el usuario
        $puntos = Usuario::calcularPuntosObtenidos($precioTotal);
        
        // Botón "Añadir al carrito"
        if (isset($_POST['accion']) && $_POST['accion'] === 'anadir') {

            // Listas para enseñar los elementos agregados o quitados
            // o simplemente el productos normal
            $normales = [];
            $extras = [];
            $quitados = [];

            // Bucle para extraer los ingredientes
            foreach ($ingredientes as $ingrediente) {
                $marcado = in_array($ingrediente->getIngredienteId(), $marcados);

                // Ingredientes normales y que esten marcados
                if ($ingrediente->getTipo() !== 'extra' && $marcado) {
                $normales[] = $ingrediente->getNombre();
                }
                
                // Extras que el usuario ha marcado
                if ($ingrediente->getTipo() === 'extra' && $marcado) {
                    $extras[] = [
                        'nombre' => $ingrediente->getNombre(),
                        'precio' => $ingrediente->getPrecioExtra()
                    ];
                }

                // Ingredientes incluidos que el usuario haya desmarcado
                if ($ingrediente->getTipo() === 'incluido' && !$marcado) {
                    $quitados[] = $ingrediente->getNombre();
                }
            }

            // Ordenamos los ingredientes para poder compararlos
            $ingredientesNuevo = $marcados;
            sort($ingredientesNuevo);

            // Buscamos si ya existe el mismo producto con los mismos ingredientes
            $encontrado = false;

            foreach ($_SESSION['carrito'] ?? [] as $posicion => $item) {
                $ingredientesItem = $item['ingredientes'];
                sort($ingredientesItem);

                if ($item['id'] == $producto->getId() && ($item['tipo'] ?? null) == $tipo && $ingredientesItem == $ingredientesNuevo) {
                    $_SESSION['carrito'][$posicion]['cantidad'] = ($item['cantidad'] ?? 1) + 1;
                    $encontrado = true;
                }
            }

            // Si no existe, lo añadimos como línea nueva
            if (!$encontrado) {
                $_SESSION['carrito'][] = [
                    'id'           => $producto->getId(),
                    'tipo'         => $tipo,
                    'imagen'       => $producto->getImagen(),
                    'nombre'       => $producto->getNombre(),
                    'ingredientes' => $marcados,
                    'normales'     => $normales,
                    'extras'       => $extras,
                    'quitados'     => $quitados,
                    'precio'       => $precioTotal,
                    'cantidad'     => 1
                ];
            }

            // Redirigimos al carrito
            header("Location: " . url . "?controller=carrito&action=showProducts");
            exit;
        }

        // Cargamos la vista dentro del main.php
        $view = "mvc/views/producto/detalle.php";
        include_once 'mvc/views/main.php';
    }
}