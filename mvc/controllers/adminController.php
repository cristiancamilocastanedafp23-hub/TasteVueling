<?php
// Incluimos el archivo DAO del Administrador
include_once("mvc/models/admin/adminDAO.php");

// Creamos el controller de Admin
class adminController
{
    // Funcion que carga la vista admin
    public function index()
    {
        $view = 'mvc/views/admin/admin.php';
        include_once 'mvc/views/main.php';
    }

    // Única funcion donde llegaran todas las llamdas
    public function api()
    {
        // Metodo
        $metodo = $_SERVER['REQUEST_METHOD'];

        // Recurso y sino llega, vacio y da error
        $recurso = $_GET['recurso'] ?? "";

        // Leemos el cuerpo de la petición
        $cuerpo = file_get_contents('php://input');

        // Lo convertimos en un array 
        $datos = json_decode($cuerpo, true) ?? [];

        // Login del panel mediante un endpoint de la api
        if ($recurso == 'login') {

            // Limpiamos los datos
            $email = trim($datos['email'] ?? '');
            $password = $datos['password'] ?? '';
            $admin = adminDAO::getEmail($email);

            // Si coincide la contraseña guardamos los datos
            if ($admin && $password === $admin['password']) {
                $_SESSION['usuario_id'] = $admin['id'];
                $_SESSION['usuario_nombre'] = $admin['nombre'];
                $_SESSION['usuario_email'] = $admin['email'];
                $_SESSION['usuario_rol'] = $admin['rol'];

                // Limpiamos la contraseña
                unset($admin['password']);
                echo json_encode(['admin' => $admin]);
            } else {
                // Si no ha iniciado bien sesión, mostramos un mensaje
                http_response_code(401);
                echo json_encode(['error' => 'Correo o contraseña incorrectos']);
            }
            exit();
        }

        // Verificamos que tenga rol de admin
        $rolHeader = $_SERVER['HTTP_ROL'] ?? "";
        $rolSesion = $_SESSION['usuario']['rol'] ?? $_SESSION['usuario_rol'] ?? "";

        // Si no tiene permisos, se lo indicamos
        if ($rolHeader != 'admin' && $rolSesion != 'admin') {
            http_response_code(403);
            echo json_encode(['error' => 'No tienes permisos de administrador']);
            exit();
        }

        // Productos
        if ($recurso == 'productos') {
            if ($metodo == 'GET') {
                $orden = $_GET['orden'] ?? 'id_asc';
                $productos = adminDAO::getProductos($orden);
                $categorias = adminDAO::getCategorias();
                echo json_encode(['productos' => $productos, 'categorias' => $categorias]);
            } elseif ($metodo == 'POST') {
                $ok = adminDAO::crearProducto(
                    $datos['categoria_id'],
                    $datos['nombre'],
                    $datos['descripcion'] ?? '',
                    $datos['precio'],
                    $datos['tipo_id'] ?? 1,
                    $datos['imagen'] ?? '',
                    $datos['activo'] ?? 1
                );
                echo json_encode(['ok' => $ok]);
            } elseif ($metodo == 'PUT') {
                $ok = adminDAO::editarProducto(
                    $datos['id'],
                    $datos['categoria_id'],
                    $datos['nombre'],
                    $datos['descripcion'] ?? '',
                    $datos['precio'],
                    $datos['tipo_id'] ?? 1,
                    $datos['imagen'] ?? '',
                    $datos['activo'] ?? 1
                );
                echo json_encode(['ok' => $ok]);
            } elseif ($metodo == 'DELETE') {
                $ok = adminDAO::borrarProducto($datos['id']);
                echo json_encode(['ok' => $ok]);
            }
            exit();
        }

        //  Categorias
        if ($recurso == 'categorias') {
            if ($metodo == 'GET') {
                $categorias = adminDAO::getCategorias();
                echo json_encode(['categorias' => $categorias]);
            } elseif ($metodo == 'POST') {
                $ok = adminDAO::crearCategoria(
                    $datos['nombre'],
                    $datos['descripcion'] ?? '',
                    $datos['precio'] ?? 0,
                    $datos['imagen'] ?? '',
                    $datos['activa'] ?? 1
                );
                echo json_encode(['ok' => $ok]);
            } elseif ($metodo == 'PUT') {
                $ok = adminDAO::editarCategoria(
                    $datos['id'],
                    $datos['nombre'],
                    $datos['descripcion'] ?? '',
                    $datos['precio'] ?? 0,
                    $datos['imagen'] ?? '',
                    $datos['activa'] ?? 1
                );
                echo json_encode(['ok' => $ok]);
            }
            exit();
        }

        // Pedidos
        if ($recurso == 'pedidos') {
            if ($metodo == 'GET') {
                if (isset($_GET['pedido_id'])) {
                    $lineas = adminDAO::getPedidoDetalle($_GET['pedido_id']);
                    echo json_encode(['lineas' => $lineas]);
                } else {
                    $orden = $_GET['orden'] ?? 'fecha_desc';
                    $pedidos = adminDAO::getPedidos($orden);
                    echo json_encode(['pedidos' => $pedidos]);
                }
            } elseif ($metodo == 'POST') {
                $ok = adminDAO::agregarProductoPedido(
                    $datos['pedido_id'],
                    $datos['producto_id'],
                    $datos['cantidad'] ?? 1
                );
                echo json_encode(['ok' => $ok]);
            } elseif ($metodo == 'PUT') {
                $ok = adminDAO::actualizarPedido(
                    $datos['id'],
                    $datos['estado'],
                    $datos['estado_pago'] ?? 'pendiente',
                    $datos['descuento'] ?? 0
                );
                echo json_encode(['ok' => $ok]);
            } elseif ($metodo == 'DELETE') {
                $ok = adminDAO::quitarProductoPedido(
                    $datos['detalle_id'],
                    $datos['pedido_id']
                );
                echo json_encode(['ok' => $ok]);
            }
            exit();
        }

        // Usuarios
        if ($recurso == 'usuarios') {
            if ($metodo == 'GET') {
                if (isset($_GET['usuario_id'])) {
                    $pedidos = adminDAO::getPedidosDeUsuario($_GET['usuario_id']);
                    echo json_encode(['pedidos' => $pedidos]);
                } else {
                    $usuarios = adminDAO::getUsuarios();
                    echo json_encode(['usuarios' => $usuarios]);
                }
            } elseif ($metodo == 'PUT') {
                $ok = adminDAO::editarUsuario(
                    $datos['id'],
                    $datos['nombre'],
                    $datos['apellido1'] ?? null,
                    $datos['apellido2'] ?? null,
                    $datos['email'],
                    $datos['password'] ?? null,
                    $datos['telefono'] ?? null,
                    $datos['direccion'] ?? null,
                    $datos['ciudad'] ?? null,
                    $datos['fecha_nacimiento'] ?? null,
                    $datos['rol'],
                    $datos['puntos'] ?? 0
                );
                echo json_encode(['ok' => $ok]);
            }
            exit();
        }

        // Ingredientes
        if ($recurso == 'ingredientes') {
            if ($metodo == 'GET') {
                $ingredientes = adminDAO::getIngredientes();
                echo json_encode(['ingredientes' => $ingredientes]);
            } elseif ($metodo == 'POST') {
                $ok = adminDAO::crearIngrediente(
                    $datos['nombre'],
                    $datos['precio_extra'] ?? 0,
                    $datos['activo'] ?? 1
                );
                echo json_encode(['ok' => $ok]);
            } elseif ($metodo == 'PUT') {
                $ok = adminDAO::editarIngrediente(
                    $datos['id'],
                    $datos['nombre'],
                    $datos['precio_extra'] ?? 0,
                    $datos['activo'] ?? 1
                );
                echo json_encode(['ok' => $ok]);
            }
            exit();
        }

        // Ingredientes_Producto
        if ($recurso == 'producto_ingredientes') {
            if ($metodo == 'GET') {
                $asignados = adminDAO::getProdIngredientes($_GET['producto_id']);
                echo json_encode(['asignados' => $asignados]);
            } elseif ($metodo == 'POST') {
                $ok = adminDAO::guardarProdIngrediente(
                    $datos['producto_id'],
                    $datos['ingrediente_id'],
                    $datos['tipo'] ?? 'incluido',
                    $datos['cantidad'] ?? 1
                );
                echo json_encode(['ok' => $ok]);
            } elseif ($metodo == 'DELETE') {
                $ok = adminDAO::quitarProdIngrediente(
                    $datos['producto_id'],
                    $datos['ingrediente_id'],
                    $datos['tipo'] ?? 'incluido'
                );
                echo json_encode(['ok' => $ok]);
            }
            exit();
        }

        // Ofertas
        if ($recurso == 'ofertas') {
            if ($metodo == 'GET') {
                if (isset($_GET['oferta_id'])) {
                    $productos = adminDAO::getProductosDeOferta($_GET['oferta_id']);
                    echo json_encode(['productos' => $productos]);
                } else {
                    $ofertas = adminDAO::getOfertas();
                    echo json_encode(['ofertas' => $ofertas]);
                }
            } elseif ($metodo == 'PUT') {
                $ok = adminDAO::editarOferta(
                    $datos['id'],
                    $datos['nombre'],
                    $datos['descripcion'] ?? '',
                    $datos['tipo'],
                    $datos['valor'] ?? null,
                    $datos['codigo'] ?? null,
                    $datos['fecha_fin'] ?? null,
                    $datos['activa'] ?? 1,
                    $datos['puntos_necesarios'] ?? 0
                );
                echo json_encode(['ok' => $ok]);
            }
            exit();
        }

        // Productos_Oferta
        if ($recurso == 'oferta_productos') {
            if ($metodo == 'GET') {
                $productos = adminDAO::getProductosDeOferta($_GET['oferta_id']);
                echo json_encode(['productos' => $productos]);
            } elseif ($metodo == 'POST') {
                $ok = adminDAO::guardarOfertaProducto(
                    $datos['oferta_id'],
                    $datos['producto_id']
                );
                echo json_encode(['ok' => $ok]);
            } elseif ($metodo == 'DELETE') {
                $ok = adminDAO::quitarOfertaProducto(
                    $datos['oferta_id'],
                    $datos['producto_id']
                );
                echo json_encode(['ok' => $ok]);
            }
            exit();
        }

        http_response_code(404);
        echo json_encode(['error' => 'No existe esa ruta']);
        exit();
    }
}