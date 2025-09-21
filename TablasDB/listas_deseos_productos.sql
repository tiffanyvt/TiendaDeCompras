-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 17-05-2025 a las 21:14:11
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
-- Estructura de tabla para la tabla `listas_deseos_productos`
--

CREATE TABLE `listas_deseos_productos` (
  `id_lista` int(11) NOT NULL,
  `id_producto` int(11) NOT NULL,
  `fecha_agregado` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `listas_deseos_productos`
--

INSERT INTO `listas_deseos_productos` (`id_lista`, `id_producto`, `fecha_agregado`) VALUES
(4, 1, '2025-05-14 02:05:53'),
(4, 3, '2025-05-16 01:29:31'),
(4, 4, '2025-05-16 05:29:34'),
(6, 3, '2025-05-16 02:41:09'),
(6, 4, '2025-05-16 06:14:43'),
(7, 3, '2025-05-16 06:18:38');

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `listas_deseos_productos`
--
ALTER TABLE `listas_deseos_productos`
  ADD PRIMARY KEY (`id_lista`,`id_producto`),
  ADD KEY `id_producto` (`id_producto`);

--
-- Restricciones para tablas volcadas
--

--
-- Filtros para la tabla `listas_deseos_productos`
--
ALTER TABLE `listas_deseos_productos`
  ADD CONSTRAINT `listas_deseos_productos_ibfk_1` FOREIGN KEY (`id_lista`) REFERENCES `listas_deseos` (`id_lista`) ON DELETE CASCADE,
  ADD CONSTRAINT `listas_deseos_productos_ibfk_2` FOREIGN KEY (`id_producto`) REFERENCES `productos` (`id_producto`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
