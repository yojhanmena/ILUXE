-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 27-12-2026 a las 16:34:34
-- Versión del servidor: 10.4.32-MariaDB
-- Versión de PHP: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de datos: `apple_store_db`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `administradores`
--

CREATE TABLE `administradores` (
  `id` int(11) NOT NULL,
  `usuario` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `nombre` varchar(150) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `administradores`
--

INSERT INTO `administradores` (`id`, `usuario`, `password`, `nombre`, `created_at`) VALUES
(1, 'admin@iluxe.com', '$2y$10$Wkdf618xaWOLQmiszJdMEOjHM7WTSe11Q9E6orsJN5LI8dYWMN0xS', 'Administrador', '2026-12-23 21:46:43');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `categorias`
--

CREATE TABLE `categorias` (
  `id` int(11) NOT NULL,
  `nombre` varchar(100) NOT NULL,
  `slug` varchar(100) NOT NULL,
  `descripcion` text DEFAULT NULL,
  `imagen` varchar(500) DEFAULT NULL,
  `orden` int(11) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `categorias`
--

INSERT INTO `categorias` (`id`, `nombre`, `slug`, `descripcion`, `imagen`, `orden`) VALUES
(1, 'iPhone', 'iphone', 'El iPhone más avanzado. Diseño elegante, cámaras profesionales y el chip más potente.', 'assets/img/iphone.jpg', 1),
(2, 'Mac', 'mac', 'Potencia profesional en un diseño increíblemente fino. MacBook, iMac, Mac mini y Mac Studio.', 'assets/img/mac.jpg', 2),
(3, 'iPad', 'ipad', 'Versatilidad y rendimiento para crear, trabajar y disfrutar donde quieras.', 'assets/img/ipad.jpg', 3),
(4, 'Apple Watch', 'apple-watch', 'Salud, deporte y conexión en tu muñeca. La experiencia más completa.', 'assets/img/apple-watch.jpg', 4),
(5, 'AirPods', 'airpods', 'Sonido extraordinario y comodidad total. La mejor experiencia auditiva inalámbrica.', 'assets/img/airpods.jpg', 5),
(6, 'Accesorios', 'accesorios', 'Complementa tu ecosistema Apple con accesorios originales y de alta calidad.', 'assets/img/accesorios.jpg', 6);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `detalle_pedidos`
--

CREATE TABLE `detalle_pedidos` (
  `id` int(11) NOT NULL,
  `pedido_id` int(11) NOT NULL,
  `producto_id` int(11) DEFAULT NULL,
  `nombre_producto` varchar(200) NOT NULL,
  `color` varchar(100) DEFAULT '',
  `capacidad` varchar(100) DEFAULT '',
  `precio` decimal(12,2) NOT NULL,
  `cantidad` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `detalle_pedidos`
--

INSERT INTO `detalle_pedidos` (`id`, `pedido_id`, `producto_id`, `nombre_producto`, `color`, `capacidad`, `precio`, `cantidad`) VALUES
(1, 1, 1, 'iPhone 15 Pro Max', '', '', 5999900.00, 1);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `imagenes_productos`
--

CREATE TABLE `imagenes_productos` (
  `id` int(11) NOT NULL,
  `producto_id` int(11) NOT NULL,
  `imagen` varchar(500) NOT NULL,
  `orden` int(11) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `imagenes_productos`
--

INSERT INTO `imagenes_productos` (`id`, `producto_id`, `imagen`, `orden`) VALUES
(1, 1, 'assets/img/iphone-15-pro-max-2.jpg', 1),
(2, 1, 'assets/img/iphone-15-pro-max-3.jpg', 2),
(3, 3, 'assets/img/iphone-15-2.jpg', 1),
(4, 7, 'assets/img/macbook-air-m3-2.jpg', 1),
(5, 12, 'assets/img/ipad-pro-11-m4-2.jpg', 1),
(6, 16, 'assets/img/apple-watch-s9-2.jpg', 1),
(7, 19, 'assets/img/airpods-pro-2-2.jpg', 1);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `mensajes`
--

CREATE TABLE `mensajes` (
  `id` int(11) NOT NULL,
  `nombre` varchar(150) NOT NULL,
  `email` varchar(150) NOT NULL,
  `asunto` varchar(200) DEFAULT NULL,
  `mensaje` text NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `pedidos`
--

CREATE TABLE `pedidos` (
  `id` int(11) NOT NULL,
  `usuario_id` int(11) DEFAULT NULL,
  `nombre` varchar(150) NOT NULL,
  `email` varchar(150) NOT NULL,
  `telefono` varchar(50) NOT NULL,
  `departamento` varchar(100) NOT NULL,
  `ciudad` varchar(100) NOT NULL,
  `direccion` varchar(255) NOT NULL,
  `info_adicional` text DEFAULT NULL,
  `subtotal` decimal(12,2) NOT NULL,
  `envio` decimal(12,2) NOT NULL DEFAULT 0.00,
  `total` decimal(12,2) NOT NULL,
  `estado` enum('Pendiente','Confirmado','En preparación','Enviado','Entregado','Cancelado') DEFAULT 'Pendiente',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `pedidos`
--

INSERT INTO `pedidos` (`id`, `usuario_id`, `nombre`, `email`, `telefono`, `departamento`, `ciudad`, `direccion`, `info_adicional`, `subtotal`, `envio`, `total`, `estado`, `created_at`) VALUES
(1, NULL, 'Yojhan', 'yojhanpirci@gmail.com', '3206557658', 'Amazonas', 'Quibdó', 'Calle 24 #Nº 9 - 71', '', 5999900.00, 0.00, 5999900.00, 'Pendiente', '2026-12-23 21:56:15');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `productos`
--

CREATE TABLE `productos` (
  `id` int(11) NOT NULL,
  `categoria_id` int(11) NOT NULL,
  `nombre` varchar(200) NOT NULL,
  `slug` varchar(220) NOT NULL,
  `descripcion_corta` varchar(300) DEFAULT '',
  `descripcion` text DEFAULT NULL,
  `precio` decimal(12,2) NOT NULL,
  `precio_anterior` decimal(12,2) DEFAULT NULL,
  `stock` int(11) DEFAULT 0,
  `colores` varchar(255) DEFAULT '',
  `capacidades` varchar(255) DEFAULT '',
  `imagen_principal` varchar(500) DEFAULT '',
  `destacado` tinyint(1) DEFAULT 0,
  `nuevo` tinyint(1) DEFAULT 0,
  `activo` tinyint(1) DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `productos`
--

INSERT INTO `productos` (`id`, `categoria_id`, `nombre`, `slug`, `descripcion_corta`, `descripcion`, `precio`, `precio_anterior`, `stock`, `colores`, `capacidades`, `imagen_principal`, `destacado`, `nuevo`, `activo`, `created_at`) VALUES
(1, 1, 'iPhone 15 Pro Max', 'iphone-15-pro-max', 'Titanio. Chip A17 Pro. Cámara de 48 MP.', 'El iPhone 15 Pro Max redefine lo que puede hacer un smartphone. Estructura de titanio de grado aeroespacial, chip A17 Pro, sistema de cámara profesional de 48 MP con zoom óptico 5x y botón de Acción personalizable.', 5999900.00, NULL, 11, 'Titanio natural,Titanio azul,Titanio blanco,Titanio negro', '256GB,512GB,1TB', 'assets/img/iphone-15-pro-max.jpg', 1, 1, 1, '2026-12-22 23:06:46'),
(2, 1, 'iPhone 15 Pro', 'iphone-15-pro', 'Titanio. Chip A17 Pro. Cámara de 48 MP.', 'Diseño en titanio, chip A17 Pro, cámara principal de 48 MP y conexión USB-C. Potencia profesional en un formato compacto.', 5299900.00, NULL, 10, 'Titanio natural,Titanio azul,Titanio blanco,Titanio negro', '128GB,256GB,512GB,1TB', 'assets/img/iphone-15-pro.jpg', 0, 1, 1, '2026-12-22 23:06:46'),
(3, 1, 'iPhone 15', 'iphone-15', 'Cámara de 48 MP. Dynamic Island. USB-C.', 'El iPhone 15 lleva la Dynamic Island, una cámara principal de 48 MP, chip A16 Bionic y conexión USB-C a un precio increíble.', 4299900.00, NULL, 15, 'Rosa,Amarillo,Azul,Verde,Negro', '128GB,256GB,512GB', 'assets/img/iphone-15.jpg', 1, 1, 1, '2026-12-22 23:06:46'),
(4, 1, 'iPhone 14', 'iphone-14', 'Chip A15 Bionic. Cámara de 12 MP.', 'Un iPhone potente y equilibrado con chip A15 Bionic, sistema de cámara avanzado y batería para todo el día.', 3499900.00, 3799900.00, 20, 'Azul,Morado,Medianoche,Blanco estelar', '128GB,256GB', 'assets/img/iphone-14.jpg', 0, 0, 1, '2026-12-22 23:06:46'),
(5, 1, 'iPhone 13', 'iphone-13', 'Chip A15 Bionic. Pantalla Super Retina XDR.', 'El iPhone 13 combina rendimiento, cámaras mejoradas y una pantalla Super Retina XDR de 6.1 pulgadas.', 2799900.00, NULL, 25, 'Verde,Rosa,Azul,Medianoche', '128GB,256GB', 'assets/img/iphone-13.jpg', 0, 0, 1, '2026-12-22 23:06:46'),
(6, 1, 'iPhone SE (3ra generación)', 'iphone-se-3', 'Chip A15 Bionic. Touch ID. Compacto.', 'El iPhone SE ofrece el potente chip A15 Bionic en un diseño compacto con Touch ID y conectividad 5G.', 2199900.00, NULL, 18, 'Medianoche,Blanco estelar,Producto RED', '64GB,128GB,256GB', 'assets/img/iphone-se-3.jpg', 0, 0, 1, '2026-12-22 23:06:46'),
(7, 2, 'MacBook Air M3 13\"', 'macbook-air-m3', 'Chip M3. Hasta 18 horas de batería.', 'El MacBook Air con chip M3 es increíblemente fino y ligero, con hasta 18 horas de batería y una pantalla Liquid Retina.', 6299900.00, NULL, 8, 'Medianoche,Blanco estelar,Azul cielo,Plata', '256GB,512GB,1TB', 'assets/img/macbook-air-m3.jpg', 1, 1, 1, '2026-12-22 23:06:46'),
(8, 2, 'MacBook Pro M3 14\"', 'macbook-pro-m3-14', 'Chip M3 Pro. Pantalla Liquid Retina XDR.', 'Diseñado para profesionales. Chip M3, pantalla Liquid Retina XDR de 14 pulgadas y puertos de alta velocidad.', 9499900.00, NULL, 6, 'Negro espacial,Plata', '512GB,1TB,2TB', 'assets/img/macbook-pro-m3-14.jpg', 1, 0, 1, '2026-12-22 23:06:46'),
(9, 2, 'iMac 24\" M3', 'imac-24-m3', 'Chip M3. Pantalla 4.5K. Todo en uno.', 'El iMac de 24 pulgadas con chip M3 ofrece una pantalla 4.5K espectacular en un diseño ultrarrápido y lleno de color.', 8299900.00, NULL, 5, 'Azul,Verde,Rosa,Plata', '256GB,512GB,1TB', 'assets/img/imac-24-m3.jpg', 0, 0, 1, '2026-12-22 23:06:46'),
(10, 2, 'Mac mini M2', 'mac-mini-m2', 'Chip M2. Compacto y potente.', 'El Mac mini con chip M2 ofrece un rendimiento sorprendente en un formato compacto de 19.7 cm.', 3299900.00, NULL, 9, 'Plata', '256GB,512GB,1TB', 'assets/img/mac-mini-m2.jpg', 0, 0, 1, '2026-12-22 23:06:46'),
(11, 2, 'Mac Studio M2 Max', 'mac-studio', 'Chip M2 Max. Potencia de escritorio.', 'Mac Studio con chip M2 Max: rendimiento extremo para creadores y profesionales en un diseño compacto.', 12999900.00, NULL, 3, 'Plata', '512GB,1TB,2TB', 'assets/img/mac-studio.jpg', 0, 0, 1, '2026-12-22 23:06:46'),
(12, 3, 'iPad Pro 11\" M4', 'ipad-pro-11-m4', 'Chip M4. Pantalla Ultra Retina XDR.', 'El iPad Pro con chip M4 es el iPad más avanzado jamás creado. Pantalla Ultra Retina XDR y un diseño increíblemente fino.', 5499900.00, NULL, 7, 'Negro espacial,Plata', '256GB,512GB,1TB', 'assets/img/ipad-pro-11-m4.jpg', 0, 1, 1, '2026-12-22 23:06:46'),
(13, 3, 'iPad Air 11\" M2', 'ipad-air-11-m2', 'Chip M2. Ligero y versátil.', 'El iPad Air con chip M2 ofrece un rendimiento potente en un diseño ligero y colorido.', 3499900.00, NULL, 11, 'Azul,Morado,Rosa,Blanco estelar', '128GB,256GB,512GB', 'assets/img/ipad-air-11-m2.jpg', 0, 1, 1, '2026-12-22 23:06:46'),
(14, 3, 'iPad (10ma generación)', 'ipad-10', 'Diseño todo pantalla. Chip A14.', 'El iPad de 10ma generación trae un diseño todo pantalla, chip A14 Bionic y USB-C a un precio accesible.', 1899900.00, NULL, 20, 'Azul,Rosa,Plata,Amarillo', '64GB,256GB', 'assets/img/ipad-10.jpg', 0, 0, 1, '2026-12-22 23:06:46'),
(15, 3, 'iPad mini 6', 'ipad-mini-6', 'Chip A15. Compacto y potente.', 'El iPad mini es pequeño por fuera y enorme por dentro, con chip A15 Bionic y pantalla Liquid Retina.', 2799900.00, NULL, 9, 'Morado,Blanco estelar,Rosa,Medianoche', '64GB,256GB', 'assets/img/ipad-mini-6.jpg', 0, 0, 1, '2026-12-22 23:06:46'),
(16, 4, 'Apple Watch Series 9', 'apple-watch-s9', 'Chip S9. Pantalla más brillante.', 'El Apple Watch Series 9 ofrece el chip S9, pantalla más brillante y nuevas funciones de salud y seguridad.', 2199900.00, NULL, 14, 'Medianoche,Blanco estelar,Plata,Rosa', '41mm,45mm', 'assets/img/apple-watch-s9.jpg', 0, 1, 1, '2026-12-22 23:06:46'),
(17, 4, 'Apple Watch SE 2', 'apple-watch-se-2', 'Esencial. Potente. Accesible.', 'El Apple Watch SE ofrece las funciones esenciales para mantenerte conectado y activo a un precio accesible.', 1399900.00, NULL, 16, 'Medianoche,Blanco estelar,Plata', '40mm,44mm', 'assets/img/apple-watch-se-2.jpg', 0, 0, 1, '2026-12-22 23:06:46'),
(18, 4, 'Apple Watch Ultra 2', 'apple-watch-ultra-2', 'Titanio. Aventura extrema.', 'El Apple Watch Ultra 2 está diseñado para la aventura con titanio resistente, pantalla brillante y batería de larga duración.', 4499900.00, NULL, 5, 'Titanio natural', '49mm', 'assets/img/apple-watch-ultra-2.jpg', 1, 0, 1, '2026-12-22 23:06:46'),
(19, 5, 'AirPods Pro 2', 'airpods-pro-2', 'Cancelación activa de ruido. USB-C.', 'AirPods Pro con cancelación activa de ruido, audio espacial personalizado y estuche de carga USB-C.', 1249900.00, NULL, 22, 'Blanco', 'Único', 'assets/img/airpods-pro-2.jpg', 1, 0, 1, '2026-12-22 23:06:46'),
(20, 5, 'AirPods 3', 'airpods-3', 'Audio espacial. Diseño cómodo.', 'AirPods de 3ra generación con audio espacial, diseño contorneado y hasta 30 horas de batería con el estuche.', 899900.00, 999900.00, 25, 'Blanco', 'Único', 'assets/img/airpods-3.jpg', 0, 0, 1, '2026-12-22 23:06:46'),
(21, 5, 'AirPods Max', 'airpods-max', 'Audio de alta fidelidad. Diseño premium.', 'AirPods Max ofrecen audio de alta fidelidad, cancelación activa de ruido y un diseño premium en aluminio.', 2799900.00, NULL, 7, 'Gris espacial,Plata,Azul cielo,Rosa', 'Único', 'assets/img/airpods-max.jpg', 0, 0, 1, '2026-12-22 23:06:46'),
(22, 6, 'Apple Pencil (2da generación)', 'apple-pencil-2', 'Precisión. Carga inalámbrica.', 'Apple Pencil de 2da generación con carga inalámbrica, doble toque y precisión de nivel profesional.', 549900.00, NULL, 30, 'Blanco', 'Único', 'assets/img/apple-pencil-2.jpg', 0, 0, 1, '2026-12-22 23:06:46'),
(23, 6, 'Magic Keyboard', 'magic-keyboard', 'Teclado inalámbrico. Recargable.', 'Magic Keyboard con teclas de perfil bajo, batería recargable de larga duración y conexión inalámbrica.', 1099900.00, NULL, 8, 'Blanco,Negro', 'Único', 'assets/img/magic-keyboard.jpg', 0, 0, 1, '2026-12-22 23:06:46'),
(24, 6, 'Magic Mouse', 'magic-mouse', 'Superficie Multi-Touch. Recargable.', 'Magic Mouse con superficie Multi-Touch, diseño elegante y batería recargable.', 449900.00, NULL, 20, 'Blanco,Negro', 'Único', 'assets/img/magic-mouse.jpg', 0, 0, 1, '2026-12-22 23:06:46'),
(25, 6, 'Cargador 20W USB-C', 'cargador-20w', 'Carga rápida. Compacto.', 'Cargador de 20W USB-C ideal para iPhone e iPad. Carga rápida en un diseño compacto.', 99900.00, NULL, 50, 'Blanco', 'Único', 'assets/img/cargador-20w.jpg', 0, 0, 1, '2026-12-22 23:06:46'),
(26, 6, 'Cable USB-C a Lightning', 'cable-usb-c-lightning', '1 metro. Trenzado.', 'Cable USB-C a Lightning de 1 metro, resistente y compatible con carga rápida.', 89900.00, NULL, 60, 'Blanco', '1m', 'assets/img/cable-usb-c-lightning.jpg', 0, 0, 1, '2026-12-22 23:06:46'),
(27, 6, 'Funda MagSafe iPhone 15', 'funda-magsafe-15', 'Cuero. MagSafe.', 'Funda con imanes MagSafe, ajuste perfecto y protección elegante para tu iPhone 15.', 249900.00, NULL, 25, 'Negro,Azul,Rosa', 'Único', 'assets/img/funda-magsafe-15.jpg', 0, 0, 1, '2026-12-22 23:06:46'),
(28, 6, 'Adaptador USB-C a USB', 'adaptador-usb-c', 'Compacto. Compatible.', 'Adaptador USB-C a USB-A para conectar tus dispositivos favoritos.', 129900.00, NULL, 40, 'Blanco', 'Único', 'assets/img/adaptador-usb-c.jpg', 0, 0, 1, '2026-12-22 23:06:46');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `usuarios`
--

CREATE TABLE `usuarios` (
  `id` int(11) NOT NULL,
  `nombre` varchar(150) NOT NULL,
  `email` varchar(150) NOT NULL,
  `password` varchar(255) NOT NULL,
  `telefono` varchar(50) DEFAULT NULL,
  `direccion` varchar(255) DEFAULT NULL,
  `ciudad` varchar(100) DEFAULT NULL,
  `departamento` varchar(100) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `usuarios`
--

INSERT INTO `usuarios` (`id`, `nombre`, `email`, `password`, `telefono`, `direccion`, `ciudad`, `departamento`, `created_at`) VALUES
(1, 'Yojhan', 'yojhan@iluxe.com', '$2y$10$26WsPq717X355x1uXPAjh.XD9RFxrsu23TdS2ZvhgIJwQ653ugfkm', NULL, NULL, NULL, NULL, '2026-12-23 22:44:57');

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `administradores`
--
ALTER TABLE `administradores`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `usuario` (`usuario`);

--
-- Indices de la tabla `categorias`
--
ALTER TABLE `categorias`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `slug` (`slug`);

--
-- Indices de la tabla `detalle_pedidos`
--
ALTER TABLE `detalle_pedidos`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_pedido` (`pedido_id`),
  ADD KEY `idx_producto` (`producto_id`);

--
-- Indices de la tabla `imagenes_productos`
--
ALTER TABLE `imagenes_productos`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_producto` (`producto_id`);

--
-- Indices de la tabla `mensajes`
--
ALTER TABLE `mensajes`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `pedidos`
--
ALTER TABLE `pedidos`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_usuario` (`usuario_id`);

--
-- Indices de la tabla `productos`
--
ALTER TABLE `productos`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `slug` (`slug`),
  ADD KEY `idx_categoria` (`categoria_id`);

--
-- Indices de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `administradores`
--
ALTER TABLE `administradores`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT de la tabla `categorias`
--
ALTER TABLE `categorias`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT de la tabla `detalle_pedidos`
--
ALTER TABLE `detalle_pedidos`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT de la tabla `imagenes_productos`
--
ALTER TABLE `imagenes_productos`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT de la tabla `mensajes`
--
ALTER TABLE `mensajes`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `pedidos`
--
ALTER TABLE `pedidos`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT de la tabla `productos`
--
ALTER TABLE `productos`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=29;

--
-- AUTO_INCREMENT de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- Restricciones para tablas volcadas
--

--
-- Filtros para la tabla `detalle_pedidos`
--
ALTER TABLE `detalle_pedidos`
  ADD CONSTRAINT `fk_detalle_pedido` FOREIGN KEY (`pedido_id`) REFERENCES `pedidos` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_detalle_producto` FOREIGN KEY (`producto_id`) REFERENCES `productos` (`id`) ON DELETE SET NULL;

--
-- Filtros para la tabla `imagenes_productos`
--
ALTER TABLE `imagenes_productos`
  ADD CONSTRAINT `fk_imagen_producto` FOREIGN KEY (`producto_id`) REFERENCES `productos` (`id`) ON DELETE CASCADE;

--
-- Filtros para la tabla `pedidos`
--
ALTER TABLE `pedidos`
  ADD CONSTRAINT `fk_pedido_usuario` FOREIGN KEY (`usuario_id`) REFERENCES `usuarios` (`id`) ON DELETE SET NULL;

--
-- Filtros para la tabla `productos`
--
ALTER TABLE `productos`
  ADD CONSTRAINT `fk_producto_categoria` FOREIGN KEY (`categoria_id`) REFERENCES `categorias` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
