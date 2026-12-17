-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 18-12-2026 a las 00:21:01
-- Versión del servidor: 10.11.19-MariaDB
-- Versión de PHP: 8.5.13

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de datos: `base_productos`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `tablaproductos`
--

CREATE TABLE `tablaproductos` (
  `id` int(11) NOT NULL COMMENT 'id de producto',
  `nombre` varchar(100) NOT NULL,
  `precio` float UNSIGNED DEFAULT NULL,
  `stock` int(10) UNSIGNED DEFAULT NULL,
  `codigo` int(10) UNSIGNED DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `tablaproductos`
--

INSERT INTO `tablaproductos` (`id`, `nombre`, `precio`, `stock`, `codigo`) VALUES
(22, 'Piano', 2000, 14, NULL),
(25, 'Guitarra eléctrica', 420000, 5, NULL),
(26, 'Violín ', 245000, 7, NULL),
(30, 'Armónica', 120000, 10, NULL),
(31, 'Guitarra criolla', 185000, 8, NULL),
(32, 'Bajo ', 245000, 7, NULL),
(33, 'Saxofón', 1850000, 3, NULL),
(35, 'Ukelele ', 65000, 12, NULL),
(37, 'Flauta', 123000, 8, NULL),
(38, 'Bateria', 300000, 40, NULL);

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `tablaproductos`
--
ALTER TABLE `tablaproductos`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `tablaproductos`
--
ALTER TABLE `tablaproductos`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT COMMENT 'id de producto', AUTO_INCREMENT=40;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
