# TasteVueling — Gastronomía Sin Fronteras

Aplicación web de restauración internacional desarrollada para el módulo de **Desarrollo de Aplicaciones Web (DAW)**. Implementa un sistema completo de pedidos online con carta organizada por continentes, personalización de ingredientes y alérgenos, sistema de fidelización por puntos, ofertas dinámicas y un panel de administración con gestión asíncrona.

---

## Tecnologías utilizadas

* **Backend:** PHP 8+ (arquitectura MVC y Programación Orientada a Objetos con herencia y polimorfismo)
* **Base de datos:** MySQL 8.4 (contenedorizado con Docker)
* **Frontend:** HTML5, CSS3 modular, Bootstrap 5 y tipografías corporativas personalizadas
* **Interactividad:** JavaScript ES6+ (`fetch` API, gestión de DOM, `sessionStorage`/`localStorage` y actualización asíncrona en administración)

---

## Instalación y puesta en marcha en local

### 1. Levantar la base de datos con Docker
El proyecto incluye un archivo `database/compose.yaml` listo para desplegar MySQL 8.4 en el puerto `3307` del equipo anfitrión.

```bash
docker compose -f database/compose.yaml up -d
```

### 2. Importar el esquema y los datos iniciales
Una vez iniciado el contenedor `db-tasteVueling`, importa el script maestro `database/init.sql` (puedes usar MySQL Workbench, phpMyAdmin o directamente por consola):

```bash
docker exec -i db-tasteVueling mysql -u root -padmin mysql-tastevueling < database/init.sql
```

Esto creará las tablas con sus claves foráneas y cargará las categorías por continente, platos, bebidas, postres, alérgenos, ingredientes y ofertas iniciales.

### 3. Configurar conexión y URL base
Revisa los archivos dentro de `config/` para adaptarlos a tu entorno:
* **`config/dataBase.php`**: Parámetros de conexión (`host`, puerto `3307`, base de datos `mysql-tastevueling`, usuario y contraseña).
* **`config/parameters.php`**: Constante `url` apuntando a la ruta local de tu servidor (por ejemplo, `http://localhost/TasteVueling/` en XAMPP).

### 4. Acceso a la aplicación
Arranca Apache en XAMPP y abre en tu navegador:
* **Web pública:** `http://localhost/TasteVueling/`
* **Cuenta de administrador por defecto:** `admin@gmail.com` / `admin` *(recuerda cambiar estas credenciales antes de publicar en producción)*.

---

## Guía rápida para despliegue en producción

1. **Credenciales y seguridad:** Sustituye las contraseñas por defecto de MySQL y del usuario administrador antes de subir el proyecto.
2. **Base de datos:** Importa `database/init.sql` en la base de datos asignada por tu alojamiento y actualiza `config/dataBase.php` y `config/parameters.php` con los datos de producción.
3. **Archivos a subir:** Publica `index.php` junto con las carpetas `assets/`, `config/` y `mvc/`. Mantén `database/`, `.vscode/` y `.git/` fuera del directorio público del servidor web (o bloquea su acceso mediante configuración del servidor).

---

## Rutas principales de la aplicación

| Ruta (`index.php?...`) | Descripción |
| :--- | :--- |
| `?controller=home&action=index` | Página principal con destinos gastronómicos y ventajas del club |
| `?controller=carta&action=index` | Carta completa filtrable por continentes y tipos (platos, postres, bebidas) |
| `?controller=producto&action=detalle&id=1&tipo=1` | Ficha del producto con alérgenos y personalización de ingredientes |
| `?controller=carrito&action=index` | Gestión del carrito de compra y aplicación de descuentos |
| `?controller=pedido&action=checkout` | Proceso de pago, resumen de pedido y confirmación |
| `?controller=usuario&action=login` | Acceso y registro de clientes |
| `?controller=panelUser&action=index` | Perfil del usuario (datos personales, dirección, ciudad, puntos e historial) |
| `?controller=admin&action=index` | Panel de administración (requiere sesión con rol `admin`) |

---

## Estructura del proyecto

```text
TasteVueling/
├── index.php               # Controlador frontal (enrutador principal)
├── README.md               # Documentación del proyecto
├── assets/
│   ├── css/                # Hojas de estilo modulares por vista y globales
│   ├── fonts/              # Tipografías corporativas (Vueling Pilcrow y Source Sans Pro)
│   ├── icons/              # Iconografía SVG (alérgenos, interfaz, carrito, panel usuario)
│   ├── img/                # Imágenes optimizadas (.webp) de platos, continentes y marca
│   └── js/                 # Lógica cliente (edición de producto, menú, login y panel admin)
├── config/
│   ├── dataBase.php        # Clase de conexión MySQLi
│   └── parameters.php      # Constantes globales y controlador por defecto
├── database/
│   ├── compose.yaml        # Configuración del contenedor Docker MySQL 8.4
│   └── init.sql            # Script maestro de estructura y datos iniciales
└── mvc/
    ├── controllers/        # Controladores MVC (Home, Carta, Producto, Carrito, Pedido, Usuario, PanelUser, Admin)
    ├── models/             # Entidades y DAOs (Productos, Platos, Bebidas, Postres, Ofertas, Ingredientes, Pedidos, Usuarios)
    └── views/              # Plantillas PHP organizadas por sección y parciales reutilizables
```

---

## Funcionalidades destacadas

* **Catálogo por continentes y tipos:** Navegación por categorías geográficas (*Europa, África, Norte-América, Ásia y Sur-América*) y clasificación de productos en platos, postres y bebidas mediante herencia en modelos.
* **Personalización de platos:** Posibilidad de añadir extras con coste adicional o quitar ingredientes incluidos en cada producto, mostrando sus alérgenos asociados mediante iconos.
* **Sistema de ofertas y puntos:** Aplicación de descuentos directos y canje de puntos acumulados por el cliente mediante clases polimórficas (`OfertaDescuento`, `OfertaPuntos`).
* **Gestión de pedidos y perfil:** Carrito basado en sesión, checkout con cálculo de totales, historial de pedidos y edición completa del perfil del cliente (incluyendo datos de envío y ciudad).
* **Panel de administración:** Gestión integral de catálogo, categorías, ofertas y pedidos con operaciones dinámicas mediante JavaScript y API JSON.

Demo en línea
Puedes probar la aplicación desplegada directamente en el navegador desde el siguiente enlace:

🌐 Ver proyecto en vivo: https://tastevueling.infinityfree.io/?controller=home