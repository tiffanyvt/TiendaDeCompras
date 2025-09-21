-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 17-05-2025 a las 21:14:08
-- Versión del servidor: 10.4.32-MariaDB
-- Versión de PHP: 8.0.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de datos: `capa_db`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `productos`
--

CREATE TABLE `productos` (
  `id_producto` int(11) NOT NULL,
  `nombre` varchar(255) NOT NULL,
  `descripcion` text NOT NULL,
  `categoria` varchar(100) NOT NULL,
  `tipo_venta` enum('venta','cotizacion') NOT NULL,
  `precio` decimal(10,2) DEFAULT NULL,
  `cantidad` int(11) NOT NULL DEFAULT 0,
  `valoracion` decimal(3,1) DEFAULT 0.0,
  `video` varchar(255) DEFAULT NULL,
  `fecha_creacion` timestamp NOT NULL DEFAULT current_timestamp(),
  `estado` enum('pendiente','autorizado','rechazado') DEFAULT 'pendiente',
  `vendedor` int(11) NOT NULL,
  `id_adminautorizado` int(11) DEFAULT NULL,
  `borrar` tinyint(1) NOT NULL DEFAULT 0 COMMENT '0 = Activo, 1 = Eliminado'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `productos`
--

INSERT INTO `productos` (`id_producto`, `nombre`, `descripcion`, `categoria`, `tipo_venta`, `precio`, `cantidad`, `valoracion`, `video`, `fecha_creacion`, `estado`, `vendedor`, `id_adminautorizado`, `borrar`) VALUES
(1, 'Audifonos', 'Audifonos negros etc etc', 'Tecnología', 'venta', 6500.00, 6, 0.0, '../videos/video1.mp4', '2025-05-12 23:17:45', 'autorizado', 1, 2, 0),
(2, 'Mesa', 'Mesa blanca', 'Electrodomésticos', 'cotizacion', NULL, 1, 0.0, '../videos/inmyplace.mp4', '2025-05-12 23:33:45', 'autorizado', 1, 2, 1),
(3, 'Balon', 'Balon de futbol Lorem ipsum', 'Deportes', 'venta', 95.00, 1, 3.0, '../videos/rig1.mp4', '2025-05-12 23:34:49', 'autorizado', 1, 2, 0),
(4, 'Cinturon', 'cinturon bonito y de moda', 'Moda', 'cotizacion', NULL, 19, 4.5, '../videos/video1.mp4', '2025-05-16 02:59:06', 'autorizado', 8, 2, 0),
(8, 'Labial', 'Labial rojo, de marca', 'Moda', 'cotizacion', NULL, 1, 0.0, '../videos/springintosummer.mp4', '2025-05-16 04:21:23', 'pendiente', 1, NULL, 0),
(9, 'Mini Refrigerador', 'Chido', 'Electrodomésticos', 'venta', 3900.00, 13, 0.0, '../videos/inmyplace - copia.mp4', '2025-05-16 04:42:57', 'pendiente', 1, NULL, 0);

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `productos`
--
ALTER TABLE `productos`
  ADD PRIMARY KEY (`id_producto`),
  ADD KEY `fk_productos_vendedor` (`vendedor`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `productos`
--
ALTER TABLE `productos`
  MODIFY `id_producto` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- Restricciones para tablas volcadas
--

--
-- Filtros para la tabla `productos`
--
ALTER TABLE `productos`
  ADD CONSTRAINT `fk_productos_vendedor` FOREIGN KEY (`vendedor`) REFERENCES `usuarios` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
