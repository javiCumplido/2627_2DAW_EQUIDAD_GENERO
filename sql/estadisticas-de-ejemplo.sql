-- Datos de ejemplo para las estadisticas (base con las tablas partida_personalizada, salas e historial_partida vacias).
-- 4 partidas de admin_prueba (id 14), 8 salas y partidas jugadas por los jugadores 1, 2, 9, 10, 11, 12 y 15.
-- Ejecutarlo entero, en orden. Al final recalcula puntuacionTotal desde el historial para que las
-- estadisticas generales y las de grupo cuenten lo mismo.

DELETE FROM historial_partida WHERE idSala IN (1,2,3,4,5,6,7,8);
DELETE FROM salas WHERE idSala IN (1,2,3,4,5,6,7,8);
DELETE FROM partida_personalizada WHERE idPartidaPersonalizada IN (1,2,3,4);

INSERT INTO partida_personalizada (idPartidaPersonalizada, nombre, descripcion, fechaCreacion, idAdmin, idCategoria, idDificultad) VALUES
(1, 'Reparto del trabajo A', 'Partida de ejemplo', '2026-12-18 10:00:00', 14, 1, 1),
(2, 'Cuidados compartidos B', 'Partida de ejemplo', '2026-12-18 10:00:00', 14, 1, 2),
(3, 'Estereotipos hacia el hombre A', 'Partida de ejemplo', '2026-12-18 10:00:00', 14, 2, 2),
(4, 'Liderazgo en equipo C', 'Partida de ejemplo', '2026-12-18 10:00:00', 14, 1, 3);

INSERT INTO cartas_partida (idPartidaPersonalizada, idCarta) VALUES
(1, 1),
(1, 2),
(1, 3),
(1, 4),
(2, 1),
(2, 2),
(2, 3),
(2, 4),
(2, 5),
(2, 6),
(3, 13),
(3, 14),
(3, 15),
(3, 16),
(3, 17),
(3, 18),
(4, 1),
(4, 2),
(4, 3),
(4, 4),
(4, 5),
(4, 6),
(4, 7),
(4, 8);

INSERT INTO salas (idSala, codigo, nombre, descripcion, fechaCreacion, idPartidaPersonalizada) VALUES
(1, 'A1B2C3', 'Grupo 1: Reparto del trabajo A', 'sin descripcion', '2026-12-18 10:00:00', 1),
(2, 'D4E5F6', 'Grupo 2: Reparto del trabajo A', 'sin descripcion', '2026-12-18 10:00:00', 1),
(3, 'G7H8J9', 'Grupo 1: Cuidados compartidos B', 'sin descripcion', '2026-12-18 10:00:00', 2),
(4, 'K1L2M3', 'Grupo 2: Cuidados compartidos B', 'sin descripcion', '2026-12-18 10:00:00', 2),
(5, 'N4P5Q6', 'Grupo 1: Estereotipos hacia el hombre A', 'sin descripcion', '2026-12-18 10:00:00', 3),
(6, 'R7S8T9', 'Grupo 2: Estereotipos hacia el hombre A', 'sin descripcion', '2026-12-18 10:00:00', 3),
(7, 'V1W2X3', 'Grupo 1: Liderazgo en equipo C', 'sin descripcion', '2026-12-18 10:00:00', 4),
(8, 'Y4Z5A6', 'Grupo 2: Liderazgo en equipo C', 'sin descripcion', '2026-12-18 10:00:00', 4);

INSERT INTO historial_partida (idPartida, FechaHora, Puntuacion, Vidas, TiempoTotal, TiempoRestante, Fallos, Estado, idJugador, idCategoria, idDificultad, idSala) VALUES
(1, '2026-12-15 09:00:00', 525, 0, 90, 25, 0, 'TERMINADA', 1, 1, 1, 1),
(2, '2026-12-15 09:10:00', 350, 0, 90, 11, 1, 'TERMINADA', 2, 1, 1, 1),
(3, '2026-12-15 09:20:00', 300, 0, 90, 7, 2, 'TERMINADA', 9, 1, 1, 1),
(4, '2026-12-16 10:00:00', 530, 0, 90, 26, 0, 'TERMINADA', 10, 1, 1, 2),
(5, '2026-12-16 10:10:00', 350, 0, 90, 11, 1, 'TERMINADA', 11, 1, 1, 2),
(6, '2026-12-16 10:20:00', 300, 0, 90, 7, 2, 'TERMINADA', 12, 1, 1, 2),
(7, '2026-12-16 10:30:00', 250, 0, 90, 3, 3, 'PAUSADA', 15, 1, 1, 2),
(8, '2026-12-17 11:00:00', 735, 0, 120, 27, 0, 'TERMINADA', 2, 1, 2, 3),
(9, '2026-12-17 11:10:00', 550, 0, 120, 11, 1, 'TERMINADA', 9, 1, 2, 3),
(10, '2026-12-17 11:20:00', 500, 0, 120, 7, 2, 'TERMINADA', 10, 1, 2, 3),
(11, '2026-12-17 11:30:00', 450, 0, 120, 3, 3, 'TERMINADA', 11, 1, 2, 3),
(12, '2026-12-17 11:40:00', 400, 0, 120, 3, 4, 'TERMINADA', 12, 1, 2, 3),
(13, '2026-12-18 12:00:00', 740, 0, 120, 28, 0, 'TERMINADA', 11, 1, 2, 4),
(14, '2026-12-18 12:10:00', 550, 0, 120, 11, 1, 'TERMINADA', 12, 1, 2, 4),
(15, '2026-12-18 12:20:00', 500, 0, 120, 7, 2, 'TERMINADA', 15, 1, 2, 4),
(16, '2026-12-19 13:00:00', 745, 0, 120, 29, 0, 'TERMINADA', 9, 2, 2, 5),
(17, '2026-12-19 13:10:00', 550, 0, 120, 11, 1, 'TERMINADA', 10, 2, 2, 5),
(18, '2026-12-19 13:20:00', 500, 0, 120, 7, 2, 'TERMINADA', 11, 2, 2, 5),
(19, '2026-12-19 13:30:00', 450, 0, 120, 3, 3, 'PAUSADA', 12, 2, 2, 5),
(20, '2026-12-20 14:00:00', 750, 0, 120, 30, 0, 'TERMINADA', 1, 2, 2, 6),
(21, '2026-12-20 14:10:00', 550, 0, 120, 11, 1, 'TERMINADA', 2, 2, 2, 6),
(22, '2026-12-20 14:20:00', 500, 0, 120, 7, 2, 'TERMINADA', 9, 2, 2, 6),
(23, '2026-12-20 14:30:00', 450, 0, 120, 3, 3, 'TERMINADA', 10, 2, 2, 6),
(24, '2026-12-20 14:40:00', 400, 0, 120, 3, 4, 'TERMINADA', 11, 2, 2, 6),
(25, '2026-12-21 15:00:00', 955, 0, 150, 31, 0, 'TERMINADA', 10, 1, 3, 7),
(26, '2026-12-21 15:10:00', 750, 0, 150, 11, 1, 'TERMINADA', 11, 1, 3, 7),
(27, '2026-12-21 15:20:00', 700, 0, 150, 7, 2, 'TERMINADA', 12, 1, 3, 7),
(28, '2026-12-22 16:00:00', 960, 0, 150, 32, 0, 'TERMINADA', 2, 1, 3, 8),
(29, '2026-12-22 16:10:00', 750, 0, 150, 11, 1, 'TERMINADA', 9, 1, 3, 8),
(30, '2026-12-22 16:20:00', 700, 0, 150, 7, 2, 'TERMINADA', 10, 1, 3, 8),
(31, '2026-12-22 16:30:00', 650, 0, 150, 3, 3, 'PAUSADA', 11, 1, 3, 8);

-- el ranking general pasa a ser la suma de las partidas terminadas de cada jugador
UPDATE jugador j SET puntuacionTotal = (SELECT COALESCE(SUM(Puntuacion), 0) FROM historial_partida h WHERE h.idJugador = j.idJugador AND h.Estado = 'TERMINADA');

