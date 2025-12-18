-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 18-12-2025 a las 21:11:13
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
-- Base de datos: `registro_visitantes`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `carousel`
--

CREATE TABLE `carousel` (
  `id` int(11) NOT NULL,
  `imagen` varchar(255) NOT NULL,
  `alt_text` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `carousel`
--

INSERT INTO `carousel` (`id`, `imagen`, `alt_text`) VALUES
(1, 'https://cdn.vectorstock.com/i/500p/13/43/spanish-welcome-hand-lettering-vector-42621343.jpg', 'Imagen de Bienvenido al home\r\n');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `usuarios`
--

CREATE TABLE `usuarios` (
  `id_usuario` int(11) NOT NULL,
  `nombre` varchar(50) NOT NULL,
  `apellidos` varchar(80) NOT NULL,
  `telefono` varchar(15) NOT NULL,
  `fecha_nacimiento` date NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `categoria` enum('Admin','Normal') NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `usuarios`
--

INSERT INTO `usuarios` (`id_usuario`, `nombre`, `apellidos`, `telefono`, `fecha_nacimiento`, `email`, `password`, `categoria`) VALUES
(2, 'Estefania ', 'Fuentes Montes', '4612355689', '2004-05-14', 'fani@gmail.com', '$2y$10$o6fYkYGlmXdZWbuQ/udIUe4TZ4o4QdLRmJ7HBij5aJ8SI719R8VwW', 'Admin'),
(3, 'Monserrath', 'Gonzalez Martinez', '4611875495', '2001-05-14', 'fer@gmail.com', '$2y$10$ROME21YFjHm/Uw9lfcG9KOwwzK00KoZnzszeMtPEVvSs42xpTFu4.', 'Normal'),
(4, 'Fernanda', 'Rangel Gonzalez', '4615234543', '2002-02-22', 'ran@gmail.com', '$2y$10$AmR5/OymCyMZ3gfDdzZe.OsdgmFsYP86/4lAOJj.iHjBqcLfGobLK', 'Normal'),
(5, 'Jaciel', 'Landin', '4615226787', '2000-01-25', 'jac@gmail.com', '$2y$10$wYyUX97Ddgkx9kCRpGCXUeZ0v0thc04L4iHOkfcifEXdFXOjVx.CW', 'Normal'),
(6, 'Geraldine', 'Fuentes Montes', '4325677890', '2001-12-14', 'gera@gmail.com', '$2y$10$SiiV8yT2Rz.FqBoa5WXypOtXSv7r/o7PvtV8./jZiJLtQyvCtyLae', 'Admin'),
(7, 'Karla', 'Fuentes Montes', '4611859656', '2004-09-19', 'kar@gmail.com', '$2y$10$xyUT5wnHCipsZzvVUR0a5OoVpJJGBzt/Yd06fVtmSusPAg47fNHmy', 'Normal');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `visitantes`
--

CREATE TABLE `visitantes` (
  `id_visitante` int(11) NOT NULL,
  `nombre` varchar(50) NOT NULL,
  `apellidos` varchar(80) NOT NULL,
  `email` varchar(100) NOT NULL,
  `telefono` varchar(15) NOT NULL,
  `fecha_nacimiento` date NOT NULL,
  `categoria` varchar(30) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `visitantes`
--

INSERT INTO `visitantes` (`id_visitante`, `nombre`, `apellidos`, `email`, `telefono`, `fecha_nacimiento`, `categoria`) VALUES
(4, 'Estefania', 'Fuentes Montes', 'fani@gmail.com', '4611592558', '2002-05-14', 'Admin'),
(6, 'Fernanda', 'Rangel Gonzalez', 'bel@gmail.com', '4567890123', '2001-09-24', 'Normal'),
(8, 'Sandra', 'Macias Lemus', 'san@gmail.com', '4567852785', '2000-05-04', 'Normal'),
(10, 'Elizabeth', 'Montes Contreras', 'eli@gmail.com', '4516957845', '1981-07-11', 'Admin');

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  ADD PRIMARY KEY (`id_usuario`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indices de la tabla `visitantes`
--
ALTER TABLE `visitantes`
  ADD PRIMARY KEY (`id_visitante`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  MODIFY `id_usuario` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT de la tabla `visitantes`
--
ALTER TABLE `visitantes`
  MODIFY `id_visitante` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
