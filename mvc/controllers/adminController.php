<?php
include_once("mvc/models/admin/adminDAO.php");

class adminController
{
    public function index()
    {
        $view = 'mvc/views/admin/admin.php';
        include_once 'mvc/views/main.php';
    }

    // Aquí llegan todas las llamadas fetch del JS
    public function api()
    {
        header('Content-Type: application/json; charset=utf-8');

        $metodo = $_SERVER['REQUEST_METHOD'];
        $recurso = $_GET['recurso'] ?? "";
        $datos = json_decode(file_get_contents('php://input'), true) ?? [];

        // ================= LOGIN DEL PANEL =================
        if ($recurso == 'login') {
            $email = trim($datos['email'] ?? '');
            $password = $datos['password'] ?? '';
            $admin = adminDAO::getEmail($email);

            if ($admin && password_verify($password, $admin['password'])) {
                $_SESSION['usuario_id'] = $admin['id'];
                $_SESSION['usuario_nombre'] = $admin['nombre'];
                $_SESSION['usuario_email'] = $admin['email'];
                $_SESSION['usuario_rol'] = $admin['rol'];

                unset($admin['password']);
                echo json_encode(['admin' => $admin]);
            } else {
                http_response_code(401);
                echo json_encode(['error' => 'Correo o contraseña incorrectos']);
            }
            exit();
        }

        // ================= VERIFICACIÓN DE ADMIN =================
        $rolHeader = $_SERVER['HTTP_ROL'] ?? "";
        $rolSesion = $_SESSION['usuario']['rol'] ?? $_SESSION['usuario_rol'] ?? "";

        if ($rolHeader != 'admin' && $rolSesion != 'admin') {
            http_response_code(403);
            echo json_encode(['error' => 'No tienes permisos de administrador']);
            exit();
        }

        // ================= PRODUCTOS =================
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

        // ================= CATEGORÍAS =================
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

        // ================= INGREDIENTES =================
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

        // ================= INGREDIENTES DE UN PRODUCTO =================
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

        // ================= OFERTAS =================
        if ($recurso == 'ofertas') {
            if ($metodo == 'GET') {
                if (isset($_GET['oferta_id'])) {
                    $productos = adminDAO::getProductosDeOferta($_GET['oferta_id']);
                    echo json_encode(['productos' => $productos]);
                } else {
                    $ofertas = adminDAO::getOfertas();
                    echo json_encode(['ofertas' => $ofertas]);
                }
            } elseif ($metodo == 'POST') {
                $ok = adminDAO::crearOferta(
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

        // ================= PRODUCTOS DE UNA OFERTA =================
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

        // ================= PEDIDOS =================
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

        // ================= USUARIOS =================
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

        http_response_code(404);
        echo json_encode(['error' => 'No existe esa ruta']);
        exit();
    }
}