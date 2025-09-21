-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 17-05-2025 a las 21:14:13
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
-- Estructura de tabla para la tabla `listas_deseos`
--

CREATE TABLE `listas_deseos` (
  `id_lista` int(11) NOT NULL,
  `nombre_lista` varchar(255) NOT NULL,
  `descripcion` text DEFAULT NULL,
  `estadolista` tinyint(1) NOT NULL DEFAULT 1 COMMENT '0 = lista privada. 1 = lista pública.',
  `id_usuario` int(11) NOT NULL,
  `fecha_creacion` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `listas_deseos`
--

INSERT INTO `listas_deseos` (`id_lista`, `nombre_lista`, `descripcion`, `estadolista`, `id_usuario`, `fecha_creacion`) VALUES
(4, 'Lo ocupo', '123a', 1, 4, '2025-05-14 02:05:53'),
(6, 'Cumple', 'para el cumple', 0, 4, '2025-05-16 02:11:18'),
(7, '12456', 'hgfdsa', 1, 4, '2025-05-16 02:12:09');

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `listas_deseos`
--
ALTER TABLE `listas_deseos`
  ADD PRIMARY KEY (`id_lista`),
  ADD KEY `id_usuario` (`id_usuario`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `listas_deseos`
--
ALTER TABLE `listas_deseos`
  MODIFY `id_lista` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- Restricciones para tablas volcadas
--

--
-- Filtros para la tabla `listas_deseos`
--
ALTER TABLE `listas_deseos`
  ADD CONSTRAINT `listas_deseos_ibfk_1` FOREIGN KEY (`id_usuario`) REFERENCES `usuarios` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
