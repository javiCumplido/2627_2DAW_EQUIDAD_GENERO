-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Servidor: localhost
-- Tiempo de generación: 09-12-2026 a las 12:24:43
-- Versión del servidor: 10.4.28-MariaDB
-- Versión de PHP: 8.2.4
SET
  SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";

START TRANSACTION;

SET
  time_zone = "+00:00";

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;

/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;

/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;

/*!40101 SET NAMES utf8mb4 */;

--
-- Base de datos: `Prueba_Cartas`
--
-- --------------------------------------------------------
--
-- Estructura de tabla para la tabla `Cartas`
--
CREATE TABLE `Cartas` (
  `idCarta` int(11) NOT NULL,
  `idCategoria` int(11) NOT NULL,
  `nombre` varchar(100) NOT NULL,
  `mensaje` varchar(200) NOT NULL,
  `foto` varchar(100) NOT NULL
) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `Cartas`
--
INSERT INTO
  `Cartas` (
    `idCarta`,
    `idCategoria`,
    `nombre`,
    `mensaje`,
    `foto`
  )
VALUES
  (
    22,
    76,
    'Carta Corresponsabilidad',
    'Corresponsabilidad',
    'nose'
  ),
  (23, 97, 'asd', 'asd', 'asd'),
  (24, 100, 'asd', 'asd', 'asd'),
  (25, 76, 'asd', 'asd', 'asd'),
  (26, 76, 'asd', 'asd', 'asd'),
  (27, 95, 'asd', 'asd', 'asd'),
  (28, 71, 'asd', 'asd', 'asd'),
  (29, 71, 'asd', 'asd', 'asd'),
  (30, 71, 'a', 'a', 'a'),
  (31, 72, 'a', 'a', 'a'),
  (32, 76, 'asd', 'asd', 'asd'),
  (33, 71, ' ', ' ', ' ');

-- --------------------------------------------------------
--
-- Estructura de tabla para la tabla `CartasOpuestas`
--
CREATE TABLE `CartasOpuestas` (
  `idCartaOpuesta` int(11) NOT NULL,
  `idCarta` int(11) NOT NULL,
  `nombre` varchar(100) NOT NULL,
  `mensaje` varchar(200) NOT NULL,
  `foto` varchar(100) NOT NULL
) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `CartasOpuestas`
--
INSERT INTO
  `CartasOpuestas` (
    `idCartaOpuesta`,
    `idCarta`,
    `nombre`,
    `mensaje`,
    `foto`
  )
VALUES
  (7, 28, 'd', 's', 's'),
  (8, 22, 'asdasd', 'd', 'ddd');

-- --------------------------------------------------------
--
-- Estructura de tabla para la tabla `Categorias`
--
CREATE TABLE `Categorias` (
  `idCategoria` int(11) NOT NULL,
  `nombre` varchar(100) NOT NULL
) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `Categorias`
--
INSERT INTO
  `Categorias` (`idCategoria`, `nombre`)
VALUES
  (71, 'Acoso laboral'),
  (70, 'Acoso sexual'),
  (100, 'Autonomía personal'),
  (95, 'Brecha digital de género'),
  (68, 'Brecha salarial'),
  (97, 'Coeducación'),
  (77, 'Conciliación familiar'),
  (76, 'Corresponsabilidad'),
  (88, 'Derechos de las mujeres'),
  (72, 'Discriminación'),
  (102, 'Discriminación laboral'),
  (85, 'Diversidad'),
  (78, 'Educación igualitaria'),
  (84, 'Empoderamiento femenino'),
  (98, 'Equidad laboral'),
  (65, 'Estereotipos de género'),
  (75, 'Feminismo'),
  (64, 'Igualdad de género'),
  (79, 'Igualdad de oportunidades'),
  (101, 'Igualdad en el deporte'),
  (67, 'Igualdad salarial'),
  (87, 'Inclusión'),
  (90, 'Lenguaje inclusivo'),
  (89, 'Libertad de elección'),
  (73, 'Machismo'),
  (94, 'Maternidad'),
  (74, 'Micromachismos'),
  (82, 'Mujeres en el deporte'),
  (80, 'Mujeres en la ciencia'),
  (83, 'Mujeres en la política'),
  (81, 'Mujeres en la tecnología'),
  (99, 'Participación social'),
  (93, 'Paternidad responsable'),
  (91, 'Prejuicios'),
  (96, 'Representación femenina'),
  (86, 'Respeto'),
  (66, 'Roles de género'),
  (92, 'Trabajo doméstico'),
  (69, 'Violencia de género'),
  (103, 'Violencia psicológica');

--
-- Índices para tablas volcadas
--
--
-- Indices de la tabla `Cartas`
--
ALTER TABLE `Cartas`
ADD PRIMARY KEY (`idCarta`),
ADD KEY `fk_idCategoria_cascada` (`idCategoria`);

--
-- Indices de la tabla `CartasOpuestas`
--
ALTER TABLE `CartasOpuestas`
ADD PRIMARY KEY (`idCartaOpuesta`),
ADD UNIQUE KEY `idCarta` (`idCarta`);

--
-- Indices de la tabla `Categorias`
--
ALTER TABLE `Categorias`
ADD PRIMARY KEY (`idCategoria`),
ADD UNIQUE KEY `nombre` (`nombre`);

--
-- AUTO_INCREMENT de las tablas volcadas
--
--
-- AUTO_INCREMENT de la tabla `Cartas`
--
ALTER TABLE `Cartas`
MODIFY `idCarta` int(11) NOT NULL AUTO_INCREMENT,
AUTO_INCREMENT = 35;

--
-- AUTO_INCREMENT de la tabla `CartasOpuestas`
--
ALTER TABLE `CartasOpuestas`
MODIFY `idCartaOpuesta` int(11) NOT NULL AUTO_INCREMENT,
AUTO_INCREMENT = 9;

--
-- AUTO_INCREMENT de la tabla `Categorias`
--
ALTER TABLE `Categorias`
MODIFY `idCategoria` int(11) NOT NULL AUTO_INCREMENT,
AUTO_INCREMENT = 141;

--
-- Restricciones para tablas volcadas
--
--
-- Filtros para la tabla `Cartas`
--
ALTER TABLE `Cartas`
ADD CONSTRAINT `fk_idCategoria_cascada` FOREIGN KEY (`idCategoria`) REFERENCES `Categorias` (`idCategoria`) ON DELETE CASCADE;

--
-- Filtros para la tabla `CartasOpuestas`
--
ALTER TABLE `CartasOpuestas`
ADD CONSTRAINT `fk_idCarta_cascada` FOREIGN KEY (`idCarta`) REFERENCES `Cartas` (`idCarta`) ON DELETE CASCADE;

COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;

/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;

/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
