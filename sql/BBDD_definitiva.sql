-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 20-12-2026 a las 21:23:42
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
-- Base de datos: `memory_equidad`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `admin`
--

CREATE TABLE `admin` (
  `idAdmin` smallint(5) UNSIGNED NOT NULL,
  `SuperAdmin` bit(1) NOT NULL DEFAULT b'0'
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

--
-- Volcado de datos para la tabla `admin`
--

INSERT INTO `admin` (`idAdmin`, `SuperAdmin`) VALUES
(4, b'1');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `cartas`
--

CREATE TABLE `cartas` (
  `idCarta` smallint(5) UNSIGNED NOT NULL,
  `Nombre` varchar(100) NOT NULL,
  `Mensaje` varchar(255) NOT NULL DEFAULT 'sin mensaje',
  `Foto` varchar(255) NOT NULL,
  `idCategoria` smallint(5) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

--
-- Volcado de datos para la tabla `cartas`
--

INSERT INTO `cartas` (`idCarta`, `Nombre`, `Mensaje`, `Foto`, `idCategoria`) VALUES
(1, 'Reparto de tareas', 'Tareas compartidas', 'img/uploads/cartas/tareas_compartidas.jpeg', 1),
(2, 'Crianza compartida', 'Crianza compartida', 'img/uploads/cartas/crianza_compartida.jpeg', 1),
(3, 'Mismo sueldo', 'Igual salario', 'img/uploads/cartas/mismo_sueldo.jpeg', 1),
(4, 'Cocina compartida', 'Ambos cocinan', 'img/uploads/cartas/cocina_compartida.jpg', 1),
(5, 'Liderazgo compartido', 'Mismo liderazgo', 'img/uploads/cartas/liderazgo_compartido.jpg', 1),
(6, 'Oficios compartidos', 'Ambos construyen', 'img/uploads/cartas/oficios_compartidos.jpg', 1),
(7, 'Deporte igualitario', 'Mismo deporte', 'img/uploads/cartas/deporte_igualitario.jpg', 1),
(8, 'Cuidados de mayores', 'Cuidados por igual', 'img/uploads/cartas/cuidados_mayores.jpg', 1),
(9, 'Emociones libres', 'Ambos sienten', 'img/uploads/cartas/emociones_compartidas.jpg', 1),
(13, 'Paternidad activa', 'Ambos cuidan', 'img/uploads/cartas/paternidad_activa.jpg', 2),
(14, 'Emociones libres', 'Hablar está bien', 'img/uploads/cartas/salud_mental_hombre.jpg', 2),
(15, 'Educación sin rol', 'Ambos educan', 'img/uploads/cartas/educador_infantil.jpg', 2),
(16, 'Pedir ayuda', 'Apoyo mutuo', 'img/uploads/cartas/pedir_ayuda_hombre.jpg', 2),
(17, 'Juego libre', 'Jugar sin roles', 'img/uploads/cartas/juego_libre_nino.jpg', 2),
(18, 'Enfermería igual', 'Cuidar es de todos', 'img/uploads/cartas/enfermero_igualdad.jpg', 2),
(19, 'Floristería igual', 'Oficios sin género', 'img/uploads/cartas/florista_igualdad.jpg', 2),
(20, 'Cuidado compartido', 'Crianza en equipo', 'img/uploads/cartas/cuidado_compartido.jpg', 2),
(21, 'Cocina compartida', 'Cocinar es de ambos', 'img/uploads/cartas/cocina_compartida.jpg', 2);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `cartas_opuestas`
--

CREATE TABLE `cartas_opuestas` (
  `idCartaOpuesta` smallint(5) UNSIGNED NOT NULL,
  `Nombre` varchar(100) NOT NULL,
  `Mensaje` varchar(255) NOT NULL DEFAULT 'sin mensaje',
  `Foto` varchar(255) NOT NULL,
  `idCarta` smallint(5) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

--
-- Volcado de datos para la tabla `cartas_opuestas`
--

INSERT INTO `cartas_opuestas` (`idCartaOpuesta`, `Nombre`, `Mensaje`, `Foto`, `idCarta`) VALUES
(1, 'Solo limpia ella', 'Solo limpia ella', 'img/uploads/cartasOpuestas/op_tareas_compartidas.jpeg', 1),
(2, 'Cuidados solo ella', 'Cuidados solo ella', 'img/uploads/cartasOpuestas/op_crianza_compartida.jpeg', 2),
(3, 'Brecha salarial', 'Brecha salarial', 'img/uploads/cartasOpuestas/op_mismo_sueldo.jpeg', 3),
(4, 'Cocina solo mujer', 'Cocina solo ella', 'img/uploads/cartasOpuestas/op_cocina_compartida.jpg', 4),
(5, 'Techo de cristal', 'Techo de cristal', 'img/uploads/cartasOpuestas/op_liderazgo_compartido.jpg', 5),
(6, 'Oficios cerrados', 'Oficio de hombres', 'img/uploads/cartasOpuestas/op_oficios_compartidos.jpg', 6),
(7, 'Deporte desigual', 'Menos apoyo', 'img/uploads/cartasOpuestas/op_deporte_igualitario.jpg', 7),
(8, 'Cuidadora única', 'Solo cuida ella', 'img/uploads/cartasOpuestas/op_cuidados_mayores.jpg', 8),
(9, 'Él no llora', 'Él no debe llorar', 'img/uploads/cartasOpuestas/op_emociones_compartidas.jpg', 9),
(13, 'Paternidad juzgada', 'Lo miran mal', 'img/uploads/cartasOpuestas/op_paternidad_activa.jpg', 13),
(14, 'Estereotipo emocional', 'No puedes llorar', 'img/uploads/cartasOpuestas/op_salud_mental_hombre.jpg', 14),
(15, 'Prejuicio laboral', 'Desconfían de él', 'img/uploads/cartasOpuestas/op_educador_infantil.jpg', 15),
(16, 'Estigma mental', 'Juzgado por ir a terapia', 'img/uploads/cartasOpuestas/op_pedir_ayuda_hombre.jpg', 16),
(17, 'Juegos con género', 'Eso es de niñas', 'img/uploads/cartasOpuestas/op_juego_libre_nino.jpg', 17),
(18, 'Prejuicio sanitario', 'Cuestionan su trabajo', 'img/uploads/cartasOpuestas/op_enfermero_igualdad.jpg', 18),
(19, 'Presión económica', 'Él debe pagarlo todo', 'img/uploads/cartasOpuestas/op_florista_igualdad.jpg', 19),
(20, 'Paternidad señalada', 'Se ríen de él', 'img/uploads/cartasOpuestas/op_cuidado_compartido.jpg', 20),
(21, 'Burlas en la cocina', 'Se burlan si cocina', 'img/uploads/cartasOpuestas/op_cocina_compartida2.jpg', 21);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `cartas_partida`
--

CREATE TABLE `cartas_partida` (
  `idPartidaPersonalizada` mediumint(9) NOT NULL,
  `idCarta` smallint(5) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `categoria`
--

CREATE TABLE `categoria` (
  `idCategoria` smallint(5) UNSIGNED NOT NULL,
  `Nombre` varchar(150) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

--
-- Volcado de datos para la tabla `categoria`
--

INSERT INTO `categoria` (`idCategoria`, `Nombre`) VALUES
(1, 'Equidad Mujer y Hombre'),
(2, 'Estereotipos hacia el hombre');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `dificultad`
--

CREATE TABLE `dificultad` (
  `idDificultad` tinyint(3) UNSIGNED NOT NULL,
  `Nombre` varchar(100) NOT NULL,
  `Cuadricula` tinyint(3) UNSIGNED NOT NULL,
  `Tiempo` smallint(5) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

--
-- Volcado de datos para la tabla `dificultad`
--

INSERT INTO `dificultad` (`idDificultad`, `Nombre`, `Cuadricula`, `Tiempo`) VALUES
(1, 'Fácil', 8, 90),
(2, 'Normal', 12, 120),
(3, 'Difícil', 16, 150);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `historial_partida`
--

CREATE TABLE `historial_partida` (
  `idPartida` int(10) UNSIGNED NOT NULL,
  `FechaHora` datetime NOT NULL,
  `Puntuacion` smallint(5) UNSIGNED NOT NULL DEFAULT 0,
  `Vidas` tinyint(3) UNSIGNED NOT NULL DEFAULT 0,
  `TiempoTotal` smallint(5) UNSIGNED NOT NULL,
  `TiempoRestante` smallint(5) UNSIGNED NOT NULL,
  `Fallos` tinyint(3) UNSIGNED NOT NULL,
  `Estado` varchar(100) NOT NULL,
  `idJugador` smallint(5) UNSIGNED NOT NULL,
  `idCategoria` smallint(5) UNSIGNED NOT NULL,
  `idDificultad` tinyint(3) UNSIGNED NOT NULL,
  `idSala` int(11) DEFAULT NULL
) ;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `jugador`
--

CREATE TABLE `jugador` (
  `idJugador` smallint(5) UNSIGNED NOT NULL,
  `puntuacionTotal` int(10) UNSIGNED DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

--
-- Volcado de datos para la tabla `jugador`
--

INSERT INTO `jugador` (`idJugador`, `puntuacionTotal`) VALUES
(1, 0),
(2, 8650);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `partida_personalizada`
--

CREATE TABLE `partida_personalizada` (
  `idPartidaPersonalizada` mediumint(9) NOT NULL,
  `nombre` varchar(150) NOT NULL,
  `descripcion` varchar(255) NOT NULL DEFAULT 'sin descripcion',
  `fechaCreacion` datetime NOT NULL,
  `idAdmin` smallint(5) UNSIGNED NOT NULL,
  `idCategoria` smallint(5) UNSIGNED NOT NULL,
  `idDificultad` tinyint(3) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `salas`
--

CREATE TABLE `salas` (
  `idSala` int(11) NOT NULL,
  `codigo` varchar(100) NOT NULL,
  `nombre` varchar(120) NOT NULL,
  `descripcion` varchar(255) NOT NULL DEFAULT 'sin descripcion',
  `fechaCreacion` datetime NOT NULL,
  `idPartidaPersonalizada` mediumint(9) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `usuario`
--

CREATE TABLE `usuario` (
  `idUsuario` smallint(5) UNSIGNED NOT NULL,
  `Nickname` varchar(15) NOT NULL,
  `Password` varchar(255) NOT NULL,
  `foto` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

--
-- Volcado de datos para la tabla `usuario`
--

INSERT INTO `usuario` (`idUsuario`, `Nickname`, `Password`, `foto`) VALUES
(1, '2', '$2y$10$6xHl9r3VsWi6dyaC9dWBmeMIkRb14N2XkELpSQkj/bjWhYskp7Uy6', NULL),
(2, 'Ivanchu', '$2y$10$LFxAJ/tcBWG0ZiwcDvU29e.5WVycKLiHzNjNsw.ZEUEPJAqEk32/2', 'img/uploads/perfiles/avatar_6b28055c0f4898.47120496.png'),
(4, 'AdminNuevo', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', NULL);

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `admin`
--
ALTER TABLE `admin`
  ADD PRIMARY KEY (`idAdmin`);

--
-- Indices de la tabla `cartas`
--
ALTER TABLE `cartas`
  ADD PRIMARY KEY (`idCarta`),
  ADD KEY `idx_cartas_nombre` (`Nombre`),
  ADD KEY `fk_cartas_categoria` (`idCategoria`);

--
-- Indices de la tabla `cartas_opuestas`
--
ALTER TABLE `cartas_opuestas`
  ADD PRIMARY KEY (`idCartaOpuesta`),
  ADD UNIQUE KEY `uq_cartas_opuestas_idcarta` (`idCarta`),
  ADD KEY `idx_cartas_opuestas_nombre` (`Nombre`);

--
-- Indices de la tabla `cartas_partida`
--
ALTER TABLE `cartas_partida`
  ADD PRIMARY KEY (`idPartidaPersonalizada`,`idCarta`),
  ADD KEY `fk_cp_carta` (`idCarta`);

--
-- Indices de la tabla `categoria`
--
ALTER TABLE `categoria`
  ADD PRIMARY KEY (`idCategoria`),
  ADD UNIQUE KEY `uq_categoria_nombre` (`Nombre`);

--
-- Indices de la tabla `dificultad`
--
ALTER TABLE `dificultad`
  ADD PRIMARY KEY (`idDificultad`),
  ADD KEY `idx_dificultad_nombre` (`Nombre`);

--
-- Indices de la tabla `historial_partida`
--
ALTER TABLE `historial_partida`
  ADD PRIMARY KEY (`idPartida`),
  ADD KEY `fk_hp_jugador` (`idJugador`),
  ADD KEY `fk_hp_categoria` (`idCategoria`),
  ADD KEY `fk_hp_dificultad` (`idDificultad`),
  ADD KEY `fk_hp_sala` (`idSala`),
  ADD KEY `idx_hp_fechahora` (`FechaHora`);

--
-- Indices de la tabla `jugador`
--
ALTER TABLE `jugador`
  ADD PRIMARY KEY (`idJugador`);

--
-- Indices de la tabla `partida_personalizada`
--
ALTER TABLE `partida_personalizada`
  ADD PRIMARY KEY (`idPartidaPersonalizada`),
  ADD KEY `fk_pp_admin` (`idAdmin`),
  ADD KEY `fk_pp_categoria` (`idCategoria`),
  ADD KEY `fk_pp_dificultad` (`idDificultad`),
  ADD KEY `idx_pp_nombre` (`nombre`),
  ADD KEY `idx_pp_fecha` (`fechaCreacion`);

--
-- Indices de la tabla `salas`
--
ALTER TABLE `salas`
  ADD PRIMARY KEY (`idSala`),
  ADD UNIQUE KEY `uq_salas_codigo` (`codigo`),
  ADD KEY `fk_salas_pp` (`idPartidaPersonalizada`),
  ADD KEY `idx_salas_nombre` (`nombre`),
  ADD KEY `idx_salas_fecha` (`fechaCreacion`);

--
-- Indices de la tabla `usuario`
--
ALTER TABLE `usuario`
  ADD PRIMARY KEY (`idUsuario`),
  ADD UNIQUE KEY `uq_usuario_nickname` (`Nickname`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `cartas`
--
ALTER TABLE `cartas`
  MODIFY `idCarta` smallint(5) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=28;

--
-- AUTO_INCREMENT de la tabla `cartas_opuestas`
--
ALTER TABLE `cartas_opuestas`
  MODIFY `idCartaOpuesta` smallint(5) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=28;

--
-- AUTO_INCREMENT de la tabla `categoria`
--
ALTER TABLE `categoria`
  MODIFY `idCategoria` smallint(5) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT de la tabla `dificultad`
--
ALTER TABLE `dificultad`
  MODIFY `idDificultad` tinyint(3) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT de la tabla `historial_partida`
--
ALTER TABLE `historial_partida`
  MODIFY `idPartida` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `partida_personalizada`
--
ALTER TABLE `partida_personalizada`
  MODIFY `idPartidaPersonalizada` mediumint(9) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `salas`
--
ALTER TABLE `salas`
  MODIFY `idSala` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `usuario`
--
ALTER TABLE `usuario`
  MODIFY `idUsuario` smallint(5) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- Restricciones para tablas volcadas
--

--
-- Filtros para la tabla `admin`
--
ALTER TABLE `admin`
  ADD CONSTRAINT `fk_admin_usuario` FOREIGN KEY (`idAdmin`) REFERENCES `usuario` (`idUsuario`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Filtros para la tabla `cartas`
--
ALTER TABLE `cartas`
  ADD CONSTRAINT `fk_cartas_categoria` FOREIGN KEY (`idCategoria`) REFERENCES `categoria` (`idCategoria`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Filtros para la tabla `cartas_opuestas`
--
ALTER TABLE `cartas_opuestas`
  ADD CONSTRAINT `fk_cartas_opuestas_cartas` FOREIGN KEY (`idCarta`) REFERENCES `cartas` (`idCarta`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Filtros para la tabla `cartas_partida`
--
ALTER TABLE `cartas_partida`
  ADD CONSTRAINT `fk_cp_carta` FOREIGN KEY (`idCarta`) REFERENCES `cartas` (`idCarta`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_cp_partida` FOREIGN KEY (`idPartidaPersonalizada`) REFERENCES `partida_personalizada` (`idPartidaPersonalizada`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Filtros para la tabla `historial_partida`
--
ALTER TABLE `historial_partida`
  ADD CONSTRAINT `fk_hp_categoria` FOREIGN KEY (`idCategoria`) REFERENCES `categoria` (`idCategoria`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_hp_dificultad` FOREIGN KEY (`idDificultad`) REFERENCES `dificultad` (`idDificultad`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_hp_jugador` FOREIGN KEY (`idJugador`) REFERENCES `jugador` (`idJugador`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_hp_sala` FOREIGN KEY (`idSala`) REFERENCES `salas` (`idSala`) ON DELETE SET NULL ON UPDATE SET NULL;

--
-- Filtros para la tabla `jugador`
--
ALTER TABLE `jugador`
  ADD CONSTRAINT `fk_jugador_usuario` FOREIGN KEY (`idJugador`) REFERENCES `usuario` (`idUsuario`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Filtros para la tabla `partida_personalizada`
--
ALTER TABLE `partida_personalizada`
  ADD CONSTRAINT `fk_pp_admin` FOREIGN KEY (`idAdmin`) REFERENCES `admin` (`idAdmin`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_pp_categoria` FOREIGN KEY (`idCategoria`) REFERENCES `categoria` (`idCategoria`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_pp_dificultad` FOREIGN KEY (`idDificultad`) REFERENCES `dificultad` (`idDificultad`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Filtros para la tabla `salas`
--
ALTER TABLE `salas`
  ADD CONSTRAINT `fk_salas_pp` FOREIGN KEY (`idPartidaPersonalizada`) REFERENCES `partida_personalizada` (`idPartidaPersonalizada`) ON DELETE CASCADE ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
