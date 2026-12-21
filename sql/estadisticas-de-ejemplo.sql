-- Datos de ejemplo para las estadisticas: 4 partidas personalizadas de admin_prueba (id 14),
-- 8 salas y partidas jugadas por los jugadores 1, 2, 9, 10, 11, 12 y 15 (jugador_prueba).
-- Al final recalcula puntuacionTotal de todos los jugadores desde el historial, para que el ranking
-- general y las estadisticas de grupo cuenten lo mismo. Se puede repetir sin duplicar nada.

DELETE h FROM historial_partida h JOIN salas s ON s.idSala = h.idSala WHERE s.codigo IN ('A1B2C3', 'D4E5F6', 'G7H8J9', 'K1L2M3', 'N4P5Q6', 'R7S8T9', 'V1W2X3', 'Y4Z5A6');
DELETE FROM salas WHERE codigo IN ('A1B2C3', 'D4E5F6', 'G7H8J9', 'K1L2M3', 'N4P5Q6', 'R7S8T9', 'V1W2X3', 'Y4Z5A6');
DELETE FROM partida_personalizada WHERE nombre IN ('Reparto del trabajo A', 'Cuidados compartidos B', 'Estereotipos hacia el hombre A', 'Liderazgo en equipo C');

INSERT INTO partida_personalizada (nombre, descripcion, fechaCreacion, idAdmin, idCategoria, idDificultad) VALUES
('Reparto del trabajo A', 'Partida de ejemplo', '2026-12-18 10:00:00', 14, 1, 1),
('Cuidados compartidos B', 'Partida de ejemplo', '2026-12-18 10:00:00', 14, 1, 2),
('Estereotipos hacia el hombre A', 'Partida de ejemplo', '2026-12-18 10:00:00', 14, 2, 2),
('Liderazgo en equipo C', 'Partida de ejemplo', '2026-12-18 10:00:00', 14, 1, 3);

INSERT INTO cartas_partida (idPartidaPersonalizada, idCarta) VALUES
((SELECT idPartidaPersonalizada FROM partida_personalizada WHERE nombre = 'Reparto del trabajo A'), 1),
((SELECT idPartidaPersonalizada FROM partida_personalizada WHERE nombre = 'Reparto del trabajo A'), 2),
((SELECT idPartidaPersonalizada FROM partida_personalizada WHERE nombre = 'Reparto del trabajo A'), 3),
((SELECT idPartidaPersonalizada FROM partida_personalizada WHERE nombre = 'Reparto del trabajo A'), 4),
((SELECT idPartidaPersonalizada FROM partida_personalizada WHERE nombre = 'Cuidados compartidos B'), 1),
((SELECT idPartidaPersonalizada FROM partida_personalizada WHERE nombre = 'Cuidados compartidos B'), 2),
((SELECT idPartidaPersonalizada FROM partida_personalizada WHERE nombre = 'Cuidados compartidos B'), 3),
((SELECT idPartidaPersonalizada FROM partida_personalizada WHERE nombre = 'Cuidados compartidos B'), 4),
((SELECT idPartidaPersonalizada FROM partida_personalizada WHERE nombre = 'Cuidados compartidos B'), 5),
((SELECT idPartidaPersonalizada FROM partida_personalizada WHERE nombre = 'Cuidados compartidos B'), 6),
((SELECT idPartidaPersonalizada FROM partida_personalizada WHERE nombre = 'Estereotipos hacia el hombre A'), 13),
((SELECT idPartidaPersonalizada FROM partida_personalizada WHERE nombre = 'Estereotipos hacia el hombre A'), 14),
((SELECT idPartidaPersonalizada FROM partida_personalizada WHERE nombre = 'Estereotipos hacia el hombre A'), 15),
((SELECT idPartidaPersonalizada FROM partida_personalizada WHERE nombre = 'Estereotipos hacia el hombre A'), 16),
((SELECT idPartidaPersonalizada FROM partida_personalizada WHERE nombre = 'Estereotipos hacia el hombre A'), 17),
((SELECT idPartidaPersonalizada FROM partida_personalizada WHERE nombre = 'Estereotipos hacia el hombre A'), 18),
((SELECT idPartidaPersonalizada FROM partida_personalizada WHERE nombre = 'Liderazgo en equipo C'), 1),
((SELECT idPartidaPersonalizada FROM partida_personalizada WHERE nombre = 'Liderazgo en equipo C'), 2),
((SELECT idPartidaPersonalizada FROM partida_personalizada WHERE nombre = 'Liderazgo en equipo C'), 3),
((SELECT idPartidaPersonalizada FROM partida_personalizada WHERE nombre = 'Liderazgo en equipo C'), 4),
((SELECT idPartidaPersonalizada FROM partida_personalizada WHERE nombre = 'Liderazgo en equipo C'), 5),
((SELECT idPartidaPersonalizada FROM partida_personalizada WHERE nombre = 'Liderazgo en equipo C'), 6),
((SELECT idPartidaPersonalizada FROM partida_personalizada WHERE nombre = 'Liderazgo en equipo C'), 7),
((SELECT idPartidaPersonalizada FROM partida_personalizada WHERE nombre = 'Liderazgo en equipo C'), 8);

INSERT INTO salas (codigo, nombre, descripcion, fechaCreacion, idPartidaPersonalizada) VALUES
('A1B2C3', 'Grupo 1: Reparto del trabajo A', 'sin descripcion', '2026-12-18 10:00:00', (SELECT idPartidaPersonalizada FROM partida_personalizada WHERE nombre = 'Reparto del trabajo A')),
('D4E5F6', 'Grupo 2: Reparto del trabajo A', 'sin descripcion', '2026-12-18 10:00:00', (SELECT idPartidaPersonalizada FROM partida_personalizada WHERE nombre = 'Reparto del trabajo A')),
('G7H8J9', 'Grupo 1: Cuidados compartidos B', 'sin descripcion', '2026-12-18 10:00:00', (SELECT idPartidaPersonalizada FROM partida_personalizada WHERE nombre = 'Cuidados compartidos B')),
('K1L2M3', 'Grupo 2: Cuidados compartidos B', 'sin descripcion', '2026-12-18 10:00:00', (SELECT idPartidaPersonalizada FROM partida_personalizada WHERE nombre = 'Cuidados compartidos B')),
('N4P5Q6', 'Grupo 1: Estereotipos hacia el hombre A', 'sin descripcion', '2026-12-18 10:00:00', (SELECT idPartidaPersonalizada FROM partida_personalizada WHERE nombre = 'Estereotipos hacia el hombre A')),
('R7S8T9', 'Grupo 2: Estereotipos hacia el hombre A', 'sin descripcion', '2026-12-18 10:00:00', (SELECT idPartidaPersonalizada FROM partida_personalizada WHERE nombre = 'Estereotipos hacia el hombre A')),
('V1W2X3', 'Grupo 1: Liderazgo en equipo C', 'sin descripcion', '2026-12-18 10:00:00', (SELECT idPartidaPersonalizada FROM partida_personalizada WHERE nombre = 'Liderazgo en equipo C')),
('Y4Z5A6', 'Grupo 2: Liderazgo en equipo C', 'sin descripcion', '2026-12-18 10:00:00', (SELECT idPartidaPersonalizada FROM partida_personalizada WHERE nombre = 'Liderazgo en equipo C'));

INSERT INTO historial_partida (FechaHora, Puntuacion, Vidas, TiempoTotal, TiempoRestante, Fallos, Estado, idJugador, idCategoria, idDificultad, idSala) VALUES
('2026-12-15 09:00:00', 525, 0, 90, 25, 0, 'TERMINADA', 1, 1, 1, (SELECT idSala FROM salas WHERE codigo = 'A1B2C3')),
('2026-12-15 09:10:00', 350, 0, 90, 11, 1, 'TERMINADA', 2, 1, 1, (SELECT idSala FROM salas WHERE codigo = 'A1B2C3')),
('2026-12-15 09:20:00', 300, 0, 90, 7, 2, 'TERMINADA', 9, 1, 1, (SELECT idSala FROM salas WHERE codigo = 'A1B2C3')),
('2026-12-16 10:00:00', 530, 0, 90, 26, 0, 'TERMINADA', 10, 1, 1, (SELECT idSala FROM salas WHERE codigo = 'D4E5F6')),
('2026-12-16 10:10:00', 350, 0, 90, 11, 1, 'TERMINADA', 11, 1, 1, (SELECT idSala FROM salas WHERE codigo = 'D4E5F6')),
('2026-12-16 10:20:00', 300, 0, 90, 7, 2, 'TERMINADA', 12, 1, 1, (SELECT idSala FROM salas WHERE codigo = 'D4E5F6')),
('2026-12-16 10:30:00', 250, 0, 90, 3, 3, 'PAUSADA', 15, 1, 1, (SELECT idSala FROM salas WHERE codigo = 'D4E5F6')),
('2026-12-17 11:00:00', 735, 0, 120, 27, 0, 'TERMINADA', 2, 1, 2, (SELECT idSala FROM salas WHERE codigo = 'G7H8J9')),
('2026-12-17 11:10:00', 550, 0, 120, 11, 1, 'TERMINADA', 9, 1, 2, (SELECT idSala FROM salas WHERE codigo = 'G7H8J9')),
('2026-12-17 11:20:00', 500, 0, 120, 7, 2, 'TERMINADA', 10, 1, 2, (SELECT idSala FROM salas WHERE codigo = 'G7H8J9')),
('2026-12-17 11:30:00', 450, 0, 120, 3, 3, 'TERMINADA', 11, 1, 2, (SELECT idSala FROM salas WHERE codigo = 'G7H8J9')),
('2026-12-17 11:40:00', 400, 0, 120, 3, 4, 'TERMINADA', 12, 1, 2, (SELECT idSala FROM salas WHERE codigo = 'G7H8J9')),
('2026-12-18 12:00:00', 740, 0, 120, 28, 0, 'TERMINADA', 11, 1, 2, (SELECT idSala FROM salas WHERE codigo = 'K1L2M3')),
('2026-12-18 12:10:00', 550, 0, 120, 11, 1, 'TERMINADA', 12, 1, 2, (SELECT idSala FROM salas WHERE codigo = 'K1L2M3')),
('2026-12-18 12:20:00', 500, 0, 120, 7, 2, 'TERMINADA', 15, 1, 2, (SELECT idSala FROM salas WHERE codigo = 'K1L2M3')),
('2026-12-19 13:00:00', 745, 0, 120, 29, 0, 'TERMINADA', 9, 2, 2, (SELECT idSala FROM salas WHERE codigo = 'N4P5Q6')),
('2026-12-19 13:10:00', 550, 0, 120, 11, 1, 'TERMINADA', 10, 2, 2, (SELECT idSala FROM salas WHERE codigo = 'N4P5Q6')),
('2026-12-19 13:20:00', 500, 0, 120, 7, 2, 'TERMINADA', 11, 2, 2, (SELECT idSala FROM salas WHERE codigo = 'N4P5Q6')),
('2026-12-19 13:30:00', 450, 0, 120, 3, 3, 'PAUSADA', 12, 2, 2, (SELECT idSala FROM salas WHERE codigo = 'N4P5Q6')),
('2026-12-20 14:00:00', 750, 0, 120, 30, 0, 'TERMINADA', 1, 2, 2, (SELECT idSala FROM salas WHERE codigo = 'R7S8T9')),
('2026-12-20 14:10:00', 550, 0, 120, 11, 1, 'TERMINADA', 2, 2, 2, (SELECT idSala FROM salas WHERE codigo = 'R7S8T9')),
('2026-12-20 14:20:00', 500, 0, 120, 7, 2, 'TERMINADA', 9, 2, 2, (SELECT idSala FROM salas WHERE codigo = 'R7S8T9')),
('2026-12-20 14:30:00', 450, 0, 120, 3, 3, 'TERMINADA', 10, 2, 2, (SELECT idSala FROM salas WHERE codigo = 'R7S8T9')),
('2026-12-20 14:40:00', 400, 0, 120, 3, 4, 'TERMINADA', 11, 2, 2, (SELECT idSala FROM salas WHERE codigo = 'R7S8T9')),
('2026-12-21 15:00:00', 955, 0, 150, 31, 0, 'TERMINADA', 10, 1, 3, (SELECT idSala FROM salas WHERE codigo = 'V1W2X3')),
('2026-12-21 15:10:00', 750, 0, 150, 11, 1, 'TERMINADA', 11, 1, 3, (SELECT idSala FROM salas WHERE codigo = 'V1W2X3')),
('2026-12-21 15:20:00', 700, 0, 150, 7, 2, 'TERMINADA', 12, 1, 3, (SELECT idSala FROM salas WHERE codigo = 'V1W2X3')),
('2026-12-22 16:00:00', 960, 0, 150, 32, 0, 'TERMINADA', 2, 1, 3, (SELECT idSala FROM salas WHERE codigo = 'Y4Z5A6')),
('2026-12-22 16:10:00', 750, 0, 150, 11, 1, 'TERMINADA', 9, 1, 3, (SELECT idSala FROM salas WHERE codigo = 'Y4Z5A6')),
('2026-12-22 16:20:00', 700, 0, 150, 7, 2, 'TERMINADA', 10, 1, 3, (SELECT idSala FROM salas WHERE codigo = 'Y4Z5A6')),
('2026-12-22 16:30:00', 650, 0, 150, 3, 3, 'PAUSADA', 11, 1, 3, (SELECT idSala FROM salas WHERE codigo = 'Y4Z5A6'));

-- el ranking general pasa a ser la suma de las partidas terminadas de cada jugador
UPDATE jugador j SET puntuacionTotal = (SELECT COALESCE(SUM(h.Puntuacion), 0) FROM historial_partida h WHERE h.idJugador = j.idJugador AND h.Estado = 'TERMINADA');

