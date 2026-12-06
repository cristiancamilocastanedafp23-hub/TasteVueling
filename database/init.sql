-- ==========================================================
-- SCRIPT MAESTRO DE INICIALIZACIÓN - TASTEVUELING
-- ==========================================================

SET NAMES utf8mb4;
SET TIME_ZONE = '+00:00';
SET FOREIGN_KEY_CHECKS = 0;

CREATE DATABASE IF NOT EXISTS `mysql-tastevueling`
  DEFAULT CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE `mysql-tastevueling`;

-- Limpieza previa en orden inverso a dependencias
DROP TABLE IF EXISTS `pedido_detalle_ingrediente`;
DROP TABLE IF EXISTS `pedido_detalle`;
DROP TABLE IF EXISTS `pedidos`;
DROP TABLE IF EXISTS `oferta_producto`;
DROP TABLE IF EXISTS `ofertas`;
DROP TABLE IF EXISTS `producto_ingrediente`;
DROP TABLE IF EXISTS `producto_alergeno`;
DROP TABLE IF EXISTS `productos`;
DROP TABLE IF EXISTS `ingredientes`;
DROP TABLE IF EXISTS `alergenos`;
DROP TABLE IF EXISTS `tipo`;
DROP TABLE IF EXISTS `categorias`;
DROP TABLE IF EXISTS `usuarios`;

-- ==========================================================
-- 1. ESTRUCTURA DE TABLAS
-- ==========================================================

-- Tabla: usuarios
CREATE TABLE `usuarios` (
  `id` INT NOT NULL AUTO_INCREMENT,
  `nombre` VARCHAR(100) NOT NULL,
  `apellido1` VARCHAR(50) NOT NULL DEFAULT '',
  `apellido2` VARCHAR(50) DEFAULT NULL,
  `email` VARCHAR(150) NOT NULL,
  `password` VARCHAR(255) NOT NULL,
  `telefono` VARCHAR(20) DEFAULT NULL,
  `direccion` VARCHAR(255) DEFAULT NULL,
  `ciudad` VARCHAR(100) DEFAULT NULL,
  `fecha_nacimiento` DATE DEFAULT NULL,
  `rol` VARCHAR(20) NOT NULL DEFAULT 'usuario' COMMENT 'Valores: usuario, admin',
  `fecha_registro` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `puntos` INT NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`),
  UNIQUE KEY `email` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tabla: categorias
CREATE TABLE `categorias` (
  `id` INT NOT NULL AUTO_INCREMENT,
  `nombre` VARCHAR(100) NOT NULL,
  `descripcion` VARCHAR(255) DEFAULT NULL,
  `precio` INT NOT NULL DEFAULT 0,
  `imagen` VARCHAR(255) DEFAULT NULL,
  `activa` TINYINT(1) NOT NULL DEFAULT 1,
  PRIMARY KEY (`id`),
  UNIQUE KEY `nombre` (`nombre`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tabla: tipo
CREATE TABLE `tipo` (
  `id` INT NOT NULL AUTO_INCREMENT,
  `nombre` VARCHAR(50) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tabla: alergenos
CREATE TABLE `alergenos` (
  `id` INT NOT NULL AUTO_INCREMENT,
  `nombre` VARCHAR(50) NOT NULL,
  `icono` VARCHAR(100) NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `nombre` (`nombre`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tabla: ingredientes
CREATE TABLE `ingredientes` (
  `id` INT NOT NULL AUTO_INCREMENT,
  `nombre` VARCHAR(100) NOT NULL,
  `precio_extra` DECIMAL(10,2) NOT NULL DEFAULT 0.00,
  `activo` TINYINT(1) NOT NULL DEFAULT 1,
  PRIMARY KEY (`id`),
  UNIQUE KEY `nombre` (`nombre`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tabla: productos
CREATE TABLE `productos` (
  `id` INT NOT NULL AUTO_INCREMENT,
  `categoria_id` INT NOT NULL,
  `nombre` VARCHAR(150) NOT NULL,
  `descripcion` TEXT,
  `precio` DECIMAL(10,2) NOT NULL,
  `tipo_id` INT NOT NULL,
  `imagen` VARCHAR(255) DEFAULT NULL,
  `activo` TINYINT(1) NOT NULL DEFAULT 1,
  PRIMARY KEY (`id`),
  KEY `categoria_id` (`categoria_id`),
  KEY `fk_productos_tipo` (`tipo_id`),
  CONSTRAINT `productos_ibfk_1` FOREIGN KEY (`categoria_id`) REFERENCES `categorias` (`id`),
  CONSTRAINT `fk_productos_tipo` FOREIGN KEY (`tipo_id`) REFERENCES `tipo` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tabla: producto_alergeno
CREATE TABLE `producto_alergeno` (
  `producto_id` INT NOT NULL,
  `alergeno_id` INT NOT NULL,
  PRIMARY KEY (`producto_id`, `alergeno_id`),
  KEY `alergeno_id` (`alergeno_id`),
  CONSTRAINT `producto_alergeno_ibfk_1` FOREIGN KEY (`producto_id`) REFERENCES `productos` (`id`) ON DELETE CASCADE,
  CONSTRAINT `producto_alergeno_ibfk_2` FOREIGN KEY (`alergeno_id`) REFERENCES `alergenos` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tabla: producto_ingrediente
CREATE TABLE `producto_ingrediente` (
  `producto_id` INT NOT NULL,
  `ingrediente_id` INT NOT NULL,
  `tipo` VARCHAR(20) NOT NULL DEFAULT 'incluido' COMMENT 'Valores: base, incluido, extra',
  `cantidad` DECIMAL(10,2) NOT NULL DEFAULT 1.00,
  PRIMARY KEY (`producto_id`, `ingrediente_id`, `tipo`),
  KEY `ingrediente_id` (`ingrediente_id`),
  CONSTRAINT `producto_ingrediente_ibfk_1` FOREIGN KEY (`producto_id`) REFERENCES `productos` (`id`),
  CONSTRAINT `producto_ingrediente_ibfk_2` FOREIGN KEY (`ingrediente_id`) REFERENCES `ingredientes` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tabla: ofertas
CREATE TABLE `ofertas` (
  `id` INT NOT NULL AUTO_INCREMENT,
  `nombre` VARCHAR(150) NOT NULL,
  `descripcion` TEXT,
  `tipo` VARCHAR(20) NOT NULL COMMENT 'Valores: descuento, puntos, 2x1, combo, codigo',
  `valor` DECIMAL(10,2) DEFAULT NULL,
  `codigo` VARCHAR(50) DEFAULT NULL,
  `fecha_inicio` DATETIME NOT NULL,
  `fecha_fin` DATETIME DEFAULT NULL,
  `activa` TINYINT(1) NOT NULL DEFAULT 1,
  `puntos_necesarios` INT NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`),
  UNIQUE KEY `codigo` (`codigo`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tabla: oferta_producto
CREATE TABLE `oferta_producto` (
  `oferta_id` INT NOT NULL,
  `producto_id` INT NOT NULL,
  PRIMARY KEY (`oferta_id`, `producto_id`),
  KEY `producto_id` (`producto_id`),
  CONSTRAINT `oferta_producto_ibfk_1` FOREIGN KEY (`oferta_id`) REFERENCES `ofertas` (`id`),
  CONSTRAINT `oferta_producto_ibfk_2` FOREIGN KEY (`producto_id`) REFERENCES `productos` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tabla: pedidos
CREATE TABLE `pedidos` (
  `id` INT NOT NULL AUTO_INCREMENT,
  `usuario_id` INT NOT NULL,
  `estado` VARCHAR(20) NOT NULL DEFAULT 'pendiente' COMMENT 'Valores: pendiente, confirmado, preparando, enviado, entregado, cancelado',
  `fecha_pedido` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `subtotal` DECIMAL(10,2) NOT NULL,
  `descuento` DECIMAL(10,2) NOT NULL DEFAULT 0.00,
  `total` DECIMAL(10,2) NOT NULL,
  `metodo_pago` VARCHAR(50) NOT NULL DEFAULT 'simulado',
  `estado_pago` VARCHAR(20) NOT NULL DEFAULT 'pendiente' COMMENT 'Valores: pendiente, pagado, fallido',
  PRIMARY KEY (`id`),
  KEY `usuario_id` (`usuario_id`),
  CONSTRAINT `pedidos_ibfk_1` FOREIGN KEY (`usuario_id`) REFERENCES `usuarios` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tabla: pedido_detalle
CREATE TABLE `pedido_detalle` (
  `id` INT NOT NULL AUTO_INCREMENT,
  `pedido_id` INT NOT NULL,
  `producto_id` INT DEFAULT NULL,
  `nombre_producto` VARCHAR(150) NOT NULL,
  `precio_unitario` DECIMAL(10,2) NOT NULL,
  `cantidad` INT NOT NULL,
  `subtotal` DECIMAL(10,2) NOT NULL COMMENT 'CHECK cantidad > 0 y precio_unitario >= 0',
  PRIMARY KEY (`id`),
  KEY `pedido_id` (`pedido_id`),
  KEY `producto_id` (`producto_id`),
  CONSTRAINT `pedido_detalle_ibfk_1` FOREIGN KEY (`pedido_id`) REFERENCES `pedidos` (`id`),
  CONSTRAINT `pedido_detalle_ibfk_2` FOREIGN KEY (`producto_id`) REFERENCES `productos` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tabla: pedido_detalle_ingrediente
CREATE TABLE `pedido_detalle_ingrediente` (
  `id` INT NOT NULL AUTO_INCREMENT,
  `pedido_detalle_id` INT NOT NULL,
  `ingrediente_id` INT DEFAULT NULL,
  `nombre_ingrediente` VARCHAR(100) NOT NULL,
  `precio_extra` DECIMAL(10,2) NOT NULL DEFAULT 0.00,
  `accion` VARCHAR(20) NOT NULL COMMENT 'Valores: incluido, quitado, añadido',
  PRIMARY KEY (`id`),
  KEY `pedido_detalle_id` (`pedido_detalle_id`),
  KEY `ingrediente_id` (`ingrediente_id`),
  CONSTRAINT `pedido_detalle_ingrediente_ibfk_1` FOREIGN KEY (`pedido_detalle_id`) REFERENCES `pedido_detalle` (`id`),
  CONSTRAINT `pedido_detalle_ingrediente_ibfk_2` FOREIGN KEY (`ingrediente_id`) REFERENCES `ingredientes` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ==========================================================
-- 2. INSERCIÓN DE DATOS INICIALES
-- ==========================================================

-- Usuarios
INSERT INTO `usuarios` (`id`, `nombre`, `apellido1`, `apellido2`, `email`, `password`, `telefono`, `direccion`, `ciudad`, `fecha_nacimiento`, `rol`, `fecha_registro`, `puntos`) VALUES
(2, 'Admin', '', NULL, 'admin@gmail.com', 'admin', NULL, NULL, NULL, '2007-07-31', 'admin', '2026-12-05 23:33:27', 1000);

-- Categorías
INSERT INTO `categorias` (`id`, `nombre`, `descripcion`, `precio`, `imagen`, `activa`) VALUES
(1, 'EUROPA', 'Especialidades continentales y cocina mediterránea', 9, 'europa.webp', 1),
(2, 'ÁFRICA', 'Sabores tradicionales del continente africano', 7, 'africa.webp', 1),
(3, 'NORTE-AMÉRICA', 'Sabores icónicos norteamericanos', 10, 'norte-america.webp', 1),
(4, 'ÁSIA', 'Platos orientales y aromas especiados', 8, 'asia.webp', 1),
(5, 'SUR-AMÉRICA', 'Gastronomía rica en sazón y tradición sudamericana', 7, 'sur-america.webp', 1);

-- Tipos de producto
INSERT INTO `tipo` (`id`, `nombre`) VALUES
(1, 'Plato'),
(2, 'Postre'),
(3, 'Bebida');

-- Alérgenos
INSERT INTO `alergenos` (`id`, `nombre`, `icono`) VALUES
(1, 'Gluten', 'gluten.svg'),
(2, 'Crustáceos', 'crustaceos.svg'),
(3, 'Huevos', 'huevos.svg'),
(4, 'Pescado', 'pescado.svg'),
(5, 'Cacahuetes', 'cacahuetes.svg'),
(6, 'Soja', 'soja.svg'),
(7, 'Lácteos', 'lacteos.svg'),
(8, 'Apio', 'apio.svg'),
(9, 'Mostaza', 'mostaza.svg'),
(10, 'Sulfitos', 'sulfitos.svg');

-- Ingredientes
INSERT INTO `ingredientes` (`id`, `nombre`, `precio_extra`, `activo`) VALUES
(1, 'Arroz arborio', 0.00, 1),
(2, 'Setas silvestres', 0.00, 1),
(3, 'Queso parmesano', 0.00, 1),
(4, 'Perejil fresco', 0.00, 1),
(5, 'Aceite de trufa', 1.50, 1),
(6, 'Espárragos trigueros', 1.00, 1),
(7, 'Caldo casero', 0.00, 1),
(8, 'Carnes selectas', 0.00, 1),
(9, 'Garbanzos tiernos', 0.00, 1),
(10, 'Verduras de temporada', 0.00, 1),
(11, 'Fideos finos', 0.75, 1),
(12, 'Huevo duro', 1.00, 1),
(13, 'Salchicha alemana', 0.00, 1),
(14, 'Salsa curry ketchup', 0.00, 1),
(15, 'Especias tradicionales', 0.00, 1),
(16, 'Patatas fritas', 0.00, 1),
(17, 'Cebolla crujiente', 0.50, 1),
(18, 'Bizcocho de chocolate negro', 0.00, 1),
(19, 'Mermelada de albaricoque', 0.00, 1),
(20, 'Cobertura de chocolate puro', 0.00, 1),
(21, 'Helado de vainilla', 1.50, 1),
(22, 'Arroz de grano largo', 0.00, 1),
(23, 'Salsa de tomate y pimientos rojos', 0.00, 1),
(24, 'Especias aromáticas', 0.00, 1),
(25, 'Plátano macho frito', 1.50, 1),
(26, 'Pollo asado especiado', 2.50, 1),
(27, 'Salsa de cacahuete y tomate', 0.00, 1),
(28, 'Arroz blanco', 0.00, 1),
(29, 'Sémola de trigo', 0.00, 1),
(30, 'Caldo especiado', 0.00, 1),
(31, 'Pasas', 0.00, 1),
(32, 'Sémola de mijo', 0.00, 1),
(33, 'Crema de cacahuete', 0.00, 1),
(34, 'Fruta de baobab (bouye)', 0.00, 1),
(35, 'Agua de flor de azahar', 0.00, 1),
(36, 'Coco rallado', 0.00, 1),
(37, 'Cacahuetes picados', 0.00, 1),
(38, 'Plátano', 0.75, 1),
(39, 'Carne de vacuno', 0.00, 1),
(40, 'Pan brioche', 0.00, 1),
(41, 'Queso cheddar', 0.00, 1),
(42, 'Bacón crujiente', 0.00, 1),
(43, 'Lechuga', 0.00, 1),
(44, 'Tomate', 0.00, 1),
(45, 'Salsa especial', 0.00, 1),
(46, 'Huevo frito', 0.00, 1),
(47, 'Costillas de cerdo', 0.00, 1),
(48, 'Salsa barbacoa ahumada', 0.00, 1),
(49, 'Tortilla de maíz', 0.00, 1),
(50, 'Carne de cerdo al pastor', 0.00, 1),
(51, 'Piña asada', 0.00, 1),
(52, 'Cebolla picada', 0.00, 1),
(53, 'Cilantro fresco', 0.00, 1),
(54, 'Guacamole', 1.50, 1),
(55, 'Salsa picante', 0.50, 1),
(56, 'Masa crujiente', 0.00, 1),
(57, 'Manzanas horneadas', 0.00, 1),
(58, 'Canela', 0.00, 1),
(59, 'Azúcar moreno', 0.00, 1),
(60, 'Salsa de caramelo', 1.00, 1),
(61, 'Arroz de sushi', 0.00, 1),
(62, 'Pescado fresco variado', 0.00, 1),
(63, 'Mariscos selectos', 0.00, 1),
(64, 'Alga nori crujiente', 0.00, 1),
(65, 'Aguacate', 0.00, 1),
(66, 'Salsa teriyaki', 0.75, 1),
(67, 'Fideos de arroz', 0.00, 1),
(68, 'Brotes de soja', 0.00, 1),
(69, 'Huevo', 0.00, 1),
(70, 'Lima', 0.00, 1),
(71, 'Salsa de tamarindo', 0.00, 1),
(72, 'Pollo salteado', 2.00, 1),
(73, 'Langostinos', 2.50, 1),
(74, 'Verduras salteadas', 0.00, 1),
(75, 'Carne marinada', 0.00, 1),
(76, 'Salsa gochujang', 0.00, 1),
(77, 'Kimchi', 1.25, 1),
(78, 'Harina de arroz glutinoso', 0.00, 1),
(79, 'Pescado blanco fresco', 0.00, 1),
(80, 'Leche de tigre', 0.00, 1),
(81, 'Cebolla morada', 0.00, 1),
(82, 'Ají', 0.00, 1),
(83, 'Maíz cancha crujiente', 0.00, 1),
(84, 'Boniato dulce', 0.00, 1),
(85, 'Frijoles negros', 0.00, 1),
(86, 'Carnes de cerdo especiadas', 0.00, 1),
(87, 'Farofa crujiente', 0.00, 1),
(88, 'Rodajas de naranja', 0.00, 1),
(89, 'Chicharrón crujiente', 0.00, 1),
(90, 'Frijoles rojos', 0.00, 1),
(91, 'Carne picada', 0.00, 1),
(92, 'Plátano maduro', 0.00, 1),
(93, 'Chorizo', 0.00, 1),
(94, 'Arepa', 0.00, 1),
(96, 'Galleta de alfajor', 0.00, 1),
(97, 'Dulce de leche', 0.00, 1),
(98, 'Azúcar glas', 0.00, 1),
(99, 'Cobertura de chocolate', 1.00, 1),
(100, 'Extra aguacate', 1.00, 1),
(101, 'Extra chicharrón crujiente', 1.75, 1),
(102, 'Extra queso cheddar', 1.00, 1),
(103, 'Extra bacón crujiente', 1.25, 1),
(104, 'Extra patatas fritas', 1.50, 1),
(105, 'Extra arroz blanco', 1.50, 1),
(106, 'Extra pasas', 0.75, 1),
(107, 'Extra coco rallado', 0.75, 1),
(108, 'Extra cacahuetes picados', 0.75, 1),
(109, 'Extra huevo frito', 1.00, 1);

-- Productos
INSERT INTO `productos` (`id`, `categoria_id`, `nombre`, `descripcion`, `precio`, `tipo_id`, `imagen`, `activo`) VALUES
(1, 1, 'RISOTTO', 'Cremoso arroz elaborado a fuego lento con setas silvestres salteadas, queso parmesano recién rallado y un toque de perejil fresco.', 13.00, 1, 'risotto.webp', 1),
(2, 1, 'PUCHERO', 'Receta tradicional cocinada a fuego lento con carnes selectas, garbanzos tiernos, verduras de temporada y un reconfortante caldo casero lleno de sabor.', 15.00, 1, 'puchero.webp', 1),
(3, 1, 'CURRYWURST', 'Sabrosa salchicha alemana troceada y dorada a la plancha, bañada en una suave salsa casera de curry ketchup y especias tradicionales.', 10.00, 1, 'currywurst.webp', 1),
(4, 1, 'TARTA-SACHER', 'Tradicional bizcocho de chocolate negro relleno de una fina capa de mermelada de albaricoque y cubierto con una suave y brillante cobertura de chocolate puro.', 9.00, 2, 'tarta-sacher.webp', 1),
(5, 2, 'JOLLOF', 'Tradicional arroz africano cocinado a fuego lento en una rica base de tomate, pimientos rojos y especias aromáticas, con un delicioso toque ahumado y sabroso.', 9.00, 1, 'arroz-jollof.webp', 1),
(6, 2, 'MAAFE', 'Famoso estofado del oeste de África cocinado a fuego lento en una rica y cremosa salsa de cacahuete y tomate, acompañado de verduras de temporada y especias aromáticas.', 8.00, 1, 'maafe.webp', 1),
(7, 2, 'CUSCUS', 'Plato magrebí de fina sémola de trigo al vapor, acompañado de tiernas verduras de temporada, garbanzos y un reconfortante caldo especiado.', 11.00, 1, 'cuscus.webp', 1),
(8, 2, 'NGALAKH', 'Delicioso postre tradicional senegalés a base de sémola de mijo, bañado en una suave crema de cacahuete, fruta de baobab (bouye), agua de flor de azahar y pasas.', 7.00, 2, 'ngalakh.webp', 1),
(9, 3, 'BURGUER AMERICANA', 'Jugosa carne de vacuno a la parrilla, acompañada de queso cheddar fundido, bacón crujiente, lechuga, tomate y nuestra salsa especial en suave pan brioche.', 11.00, 1, 'burguer.webp', 1),
(10, 3, 'BBQ RIBS', 'Tiernas costillas de cerdo horneadas lentamente, bañadas en nuestra salsa barbacoa ahumada casera y glaseadas a la parrilla hasta conseguir un acabado jugoso y caramelizado.', 16.00, 1, 'bbq.webp', 1),
(11, 3, 'TACOS AL PASTOR', 'Icónicos tacos mexicanos de jugosa carne de cerdo adobada en achiote y especias, cocinada al trompo y servida con piña asada, cebolla picada y cilantro fresco.', 12.00, 1, 'tacos.webp', 1),
(12, 3, 'APPLE PIE', 'Clásica tarta americana de masa crujiente y dorada, rellena de tiernas manzanas horneadas a fuego lento con canela, azúcar moreno y un toque de mantequilla.', 10.00, 2, 'apple-pie.webp', 1),
(13, 4, 'SUSHI', 'Delicados bocados de arroz sazonado con vinagre de arroz, acompañados de selectos cortes de pescado fresco de alta calidad, mariscos y alga nori crujiente.', 13.00, 1, 'sushi.webp', 1),
(14, 4, 'PADTHAI', 'Fideos de arroz salteados al wok con brotes de soja, huevo, cacahuetes picados y toque de lima, bañados en una sabrosa salsa agridulce de tamarindo.', 10.00, 1, 'padthai.webp', 1),
(15, 4, 'BIBIMBAP', 'Vibrante plato coreano a base de arroz, cubierto con una colorida selección de verduras salteadas, jugosa carne marinada, huevo frito y la distintiva salsa picante gochujang.', 14.00, 1, 'bibimbap.webp', 1),
(16, 4, 'MOCHI', 'Tradicional dulce japonés de textura suave y elástica elaborado con harina de arroz glutinoso, relleno de una delicada pasta de judía roja dulce (anko) o helado.', 8.00, 2, 'mochis.webp', 1),
(17, 5, 'CEVICHE', 'Emblemático plato peruano de pescado blanco fresco marinado al momento en leche de tigre y lima, acompañado de cebolla morada, ají, maíz cancha crujiente y boniato dulce.', 9.00, 1, 'ceviche.webp', 1),
(18, 5, 'FEIJOADA', 'Tradicional guiso brasileño de frijoles negros cocinados a fuego lento con una selección de carnes de cerdo especiadas, servido con arroz blanco, farofa crujiente y rodajas de naranja.', 12.00, 1, 'feijoada.webp', 1),
(19, 5, 'BANDEJA PAISA', 'Abundante plato colombiano compuesto por carne picada, chicharrón crujiente, frijoles rojos, arroz blanco, huevo frito, plátano maduro, chorizo, arepa y aguacate.', 15.00, 1, 'bandeja-paisa.webp', 1),
(20, 5, 'ALFAJORES', 'Delicados alfajores artesanales de galleta suave y desmenuzable, rellenos de un cremoso dulce de leche casero y rebozados con coco rallado o azúcar glas.', 7.00, 2, 'alfajores.webp', 1),
(21, 5, 'CAIPIRIÑA SIN ALCOHOL', 'El cóctel más icónico de Brasil, elaborado a base de lima fresca majada con azúcar y abundante hielo picado. Una bebida cítrica, dulce y profundamente refrescante.', 3.00, 3, 'caipirina.webp', 1),
(22, 1, 'CERVEZA ALEMANA', 'Tradicional cerveza artesanal alemana elaborada según la ley de pureza, de cuerpo equilibrado, color dorado brillante y una espuma cremosa con notas de malta y lúpulo aromático.', 4.00, 3, 'cerveza.webp', 1),
(23, 4, 'SAKE', 'Vino japonés elaborado a partir de la fermentación del arroz, de perfil suave, elegante y ligeramente afrutado, ideal para servirse templada o fría junto a platos asiáticos.', 6.00, 3, 'sake.webp', 1),
(24, 2, 'BISSAP', 'Bebida tradicional senegalesa a base de infusión de flor de Jamaica y menta fresca, con el equilibrio perfecto entre acidez, dulzor y un aroma herbal irresistible.', 5.00, 3, 'bissap.webp', 1),
(25, 3, 'CAESAR', 'Icónico cóctel canadiense a base de vodka y jugo de Clamato, aderezado con salsa Perrins, lima y un toque picante, servido en vaso escarchado con sal de apio, rama de apio fresco y brocheta aperitivo.', 4.00, 3, 'caesar.webp', 1);

-- Relación Producto - Alérgeno
INSERT INTO `producto_alergeno` (`producto_id`, `alergeno_id`) VALUES
(2,1),(3,1),(4,1),(7,1),(9,1),(12,1),(13,1),(15,1),(20,1),(22,1),
(13,2),(14,2),(15,2),(17,2),
(2,3),(4,3),(9,3),(12,3),(14,3),(15,3),(16,3),(19,3),(20,3),
(13,4),(14,4),(15,4),(17,4),(25,4),
(6,5),(8,5),(14,5),
(4,6),(13,6),(14,6),(15,6),(20,6),
(1,7),(4,7),(9,7),(12,7),(16,7),(19,7),(20,7),
(1,8),(2,8),(3,8),(6,8),(7,8),(17,8),(25,8),
(3,9),(9,9),(10,9),
(3,10),(7,10),(8,10),(10,10),(11,10),(13,10),(19,10),(23,10),(25,10);

-- Relación Producto - Ingrediente
INSERT INTO `producto_ingrediente` (`producto_id`, `ingrediente_id`, `tipo`, `cantidad`) VALUES
(1,1,'base',1.00),(1,2,'incluido',1.00),(1,3,'incluido',1.00),(1,4,'incluido',1.00),(1,5,'extra',1.00),(1,6,'extra',1.00),
(2,7,'base',1.00),(2,8,'base',1.00),(2,9,'incluido',1.00),(2,10,'incluido',1.00),(2,11,'extra',1.00),(2,12,'extra',1.00),
(3,13,'base',1.00),(3,14,'incluido',1.00),(3,15,'incluido',1.00),(3,16,'incluido',1.00),(3,17,'extra',1.00),
(4,18,'base',1.00),(4,19,'incluido',1.00),(4,20,'incluido',1.00),(4,21,'extra',1.00),
(5,22,'base',1.00),(5,23,'incluido',1.00),(5,24,'incluido',1.00),(5,25,'extra',1.00),(5,26,'extra',1.00),
(6,10,'incluido',1.00),(6,24,'incluido',1.00),(6,26,'extra',1.00),(6,27,'base',1.00),(6,105,'extra',1.00),
(7,9,'incluido',1.00),(7,10,'incluido',1.00),(7,26,'extra',1.00),(7,29,'base',1.00),(7,30,'incluido',1.00),(7,106,'extra',1.00),
(8,31,'incluido',1.00),(8,32,'base',1.00),(8,33,'incluido',1.00),(8,34,'incluido',1.00),(8,35,'incluido',1.00),(8,38,'extra',1.00),(8,107,'extra',1.00),(8,108,'extra',1.00),
(9,17,'extra',1.00),(9,39,'base',1.00),(9,40,'base',1.00),(9,41,'incluido',1.00),(9,42,'incluido',1.00),(9,43,'incluido',1.00),(9,44,'incluido',1.00),(9,45,'incluido',1.00),(9,102,'extra',1.00),(9,103,'extra',1.00),(9,104,'extra',1.00),(9,109,'extra',1.00),
(10,47,'base',1.00),(10,48,'incluido',1.00),(10,104,'extra',1.00),
(11,49,'base',1.00),(11,50,'base',1.00),(11,51,'incluido',1.00),(11,52,'incluido',1.00),(11,53,'incluido',1.00),(11,54,'extra',1.00),(11,55,'extra',1.00),
(12,21,'extra',1.00),(12,56,'base',1.00),(12,57,'base',1.00),(12,58,'incluido',1.00),(12,59,'incluido',1.00),(12,60,'extra',1.00),
(13,61,'base',1.00),(13,62,'incluido',1.00),(13,63,'incluido',1.00),(13,64,'incluido',1.00),(13,66,'extra',1.00),(13,100,'extra',1.00),
(14,37,'incluido',1.00),(14,67,'base',1.00),(14,68,'incluido',1.00),(14,69,'incluido',1.00),(14,70,'incluido',1.00),(14,71,'incluido',1.00),(14,72,'extra',1.00),(14,73,'extra',1.00),
(15,28,'base',1.00),(15,46,'incluido',1.00),(15,74,'incluido',1.00),(15,75,'incluido',1.00),(15,76,'incluido',1.00),(15,77,'extra',1.00),
(16,21,'extra',1.00),(16,78,'base',1.00),
(17,70,'incluido',1.00),(17,73,'extra',1.00),(17,79,'base',1.00),(17,80,'incluido',1.00),(17,81,'incluido',1.00),(17,82,'incluido',1.00),(17,83,'incluido',1.00),(17,84,'incluido',1.00),(17,100,'extra',1.00),
(18,25,'extra',1.00),(18,28,'incluido',1.00),(18,85,'base',1.00),(18,86,'incluido',1.00),(18,87,'incluido',1.00),(18,88,'incluido',1.00),(18,101,'extra',1.00),
(19,28,'base',1.00),(19,46,'incluido',1.00),(19,65,'incluido',1.00),(19,89,'incluido',1.00),(19,90,'base',1.00),(19,91,'incluido',1.00),(19,92,'incluido',1.00),(19,93,'incluido',1.00),(19,94,'incluido',1.00),(19,100,'extra',1.00),(19,101,'extra',1.00),
(20,36,'incluido',1.00),(20,96,'base',1.00),(20,97,'base',1.00),(20,98,'incluido',1.00),(20,99,'extra',1.00);

-- Ofertas
INSERT INTO `ofertas` (`id`, `nombre`, `descripcion`, `tipo`, `valor`, `codigo`, `fecha_inicio`, `fecha_fin`, `activa`, `puntos_necesarios`) VALUES
(1, 'Primera compra', '40% de descuento en tu primer pedido', 'descuento', 40.00, NULL, '2026-01-01 00:00:00', '2030-12-31 00:00:00', 1, 0),
(2, 'Descuento 3€ por puntos', 'Canjea 200 puntos y ahorra 3€ en tu pedido', 'puntos', 3.00, NULL, '2026-01-01 00:00:00', '2030-12-31 23:59:59', 1, 200),
(3, 'Descuento 6€ por puntos', 'Canjea 400 puntos y ahorra 6€ en tu pedido', 'puntos', 6.00, NULL, '2026-01-01 00:00:00', '2030-12-31 23:59:59', 1, 400),
(4, 'Descuento 12€ por puntos', 'Canjea 700 puntos y ahorra 12€ en tu pedido', 'puntos', 12.00, NULL, '2026-01-01 00:00:00', '2030-12-31 23:59:00', 1, 700),
(5, 'Semana de Ásia', '35% de descuento en todos los productos de Ásia', 'descuento', 35.00, NULL, '2026-01-01 00:00:00', '2030-12-31 23:59:59', 1, 500),
(6, 'Semana de Europa', '50% de descuento en todos los productos de Europa', 'descuento', 50.00, NULL, '2026-01-01 00:00:00', '2026-12-31 23:59:00', 1, 100);

-- Relación Oferta - Producto
INSERT INTO `oferta_producto` (`oferta_id`, `producto_id`) VALUES
(6, 1), (6, 2), (6, 3), (6, 4), (6, 22),
(5, 13), (5, 14), (5, 15), (5, 16), (5, 23);

SET FOREIGN_KEY_CHECKS = 1;