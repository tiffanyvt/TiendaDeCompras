-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 17-05-2025 a las 21:14:30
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
-- Estructura de tabla para la tabla `chat`
--

CREATE TABLE `chat` (
  `id` int(11) NOT NULL,
  `producto_id` int(11) NOT NULL,
  `remitente_id` int(11) NOT NULL,
  `destinatario_id` int(11) NOT NULL,
  `mensaje` text NOT NULL,
  `fecha_hora` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `chat`
--

INSERT INTO `chat` (`id`, `producto_id`, `remitente_id`, `destinatario_id`, `mensaje`, `fecha_hora`) VALUES
(1, 4, 4, 8, 'Hola', '2025-05-17 05:04:13'),
(2, 4, 8, 4, 'Que tal?', '2025-05-17 05:05:58'),
(3, 4, 4, 8, 'Quiero más informes', '2025-05-17 05:06:07'),
(4, 4, 8, 4, 'Okay', '2025-05-17 05:06:13'),
(5, 4, 4, 8, 'a', '2025-05-17 05:15:49'),
(6, 4, 4, 8, 'e', '2025-05-17 05:15:49'),
(7, 4, 4, 8, 'i', '2025-05-17 05:15:50'),
(8, 4, 9, 8, 'Hola que tal', '2025-05-17 05:35:17'),
(9, 4, 9, 8, 'Quisiera saber más de las cotizaciones para el cinturon', '2025-05-17 05:35:25'),
(10, 4, 8, 9, 'hola', '2025-05-17 05:42:51'),
(11, 4, 8, 9, 'e', '2025-05-17 05:44:51'),
(12, 4, 8, 9, 'ok', '2025-05-17 06:11:43'),
(13, 4, 8, 9, 'Entonces quedamos en que el precio es de 50 y cantidad 1 no?', '2025-05-17 17:35:52'),
(14, 4, 9, 8, 'Si asi es', '2025-05-17 17:37:03'),
(15, 4, 8, 9, 'O', '2025-05-17 17:37:08'),
(16, 4, 8, 9, 'OK', '2025-05-17 17:37:10');

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `chat`
--
ALTER TABLE `chat`
  ADD PRIMARY KEY (`id`),
  ADD KEY `producto_id` (`producto_id`),
  ADD KEY `remitente_id` (`remitente_id`),
  ADD KEY `destinatario_id` (`destinatario_id`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `chat`
--
ALTER TABLE `chat`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- Restricciones para tablas volcadas
--

--
-- Filtros para la tabla `chat`
--
ALTER TABLE `chat`
  ADD CONSTRAINT `chat_ibfk_1` FOREIGN KEY (`producto_id`) REFERENCES `productos` (`id_producto`) ON DELETE CASCADE,
  ADD CONSTRAINT `chat_ibfk_2` FOREIGN KEY (`remitente_id`) REFERENCES `usuarios` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `chat_ibfk_3` FOREIGN KEY (`destinatario_id`) REFERENCES `usuarios` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
