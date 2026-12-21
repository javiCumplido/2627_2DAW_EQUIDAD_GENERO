-- Trae a memory_equidad los datos que se crearon en Memory_Equidad (la base migrada) mientras se uso esa.
-- Copia solo las filas cuyo id no existe ya; no borra ni modifica nada. Hacer antes una copia con mysqldump.

INSERT INTO memory_equidad.usuario (idUsuario, Nickname, Password, foto)
SELECT id, nickname, password, foto FROM Memory_Equidad.Usuario u
WHERE NOT EXISTS (SELECT 1 FROM memory_equidad.usuario x WHERE x.idUsuario = u.id);

INSERT INTO memory_equidad.jugador (idJugador, puntuacionTotal)
SELECT id, puntuacion_total FROM Memory_Equidad.Jugador j
WHERE NOT EXISTS (SELECT 1 FROM memory_equidad.jugador x WHERE x.idJugador = j.id)
  AND EXISTS (SELECT 1 FROM memory_equidad.usuario u WHERE u.idUsuario = j.id);

INSERT INTO memory_equidad.admin (idAdmin, SuperAdmin)
SELECT id, es_super_admin FROM Memory_Equidad.Admin a
WHERE NOT EXISTS (SELECT 1 FROM memory_equidad.admin x WHERE x.idAdmin = a.id)
  AND EXISTS (SELECT 1 FROM memory_equidad.usuario u WHERE u.idUsuario = a.id);

INSERT INTO memory_equidad.partida_personalizada (idPartidaPersonalizada, nombre, descripcion, fechaCreacion, idAdmin, idCategoria, idDificultad)
SELECT id, nombre, COALESCE(descripcion, 'sin descripcion'), fecha_creacion, id_admin, id_categoria, id_dificultad FROM Memory_Equidad.PartidaPersonalizada p
WHERE NOT EXISTS (SELECT 1 FROM memory_equidad.partida_personalizada x WHERE x.idPartidaPersonalizada = p.id)
  AND EXISTS (SELECT 1 FROM memory_equidad.admin a WHERE a.idAdmin = p.id_admin);

INSERT INTO memory_equidad.cartas_partida (idPartidaPersonalizada, idCarta)
SELECT id_partida_personalizada, id_carta FROM Memory_Equidad.CartaPartida cp
WHERE EXISTS (SELECT 1 FROM memory_equidad.partida_personalizada p WHERE p.idPartidaPersonalizada = cp.id_partida_personalizada)
  AND NOT EXISTS (SELECT 1 FROM memory_equidad.cartas_partida x WHERE x.idPartidaPersonalizada = cp.id_partida_personalizada AND x.idCarta = cp.id_carta);

INSERT INTO memory_equidad.historial_partida (idPartida, FechaHora, Puntuacion, Vidas, TiempoTotal, TiempoRestante, Fallos, Estado, idJugador, idCategoria, idDificultad, idSala)
SELECT id, fecha_hora, puntuacion, vidas, tiempo_total, tiempo_restante, fallos, estado, id_jugador, id_categoria, id_dificultad, NULL FROM Memory_Equidad.HistorialPartida h
WHERE EXISTS (SELECT 1 FROM memory_equidad.jugador j WHERE j.idJugador = h.id_jugador)
  AND EXISTS (SELECT 1 FROM memory_equidad.categoria ca WHERE ca.idCategoria = h.id_categoria)
  AND EXISTS (SELECT 1 FROM memory_equidad.dificultad d WHERE d.idDificultad = h.id_dificultad)
  AND NOT EXISTS (SELECT 1 FROM memory_equidad.historial_partida x WHERE x.idPartida = h.id);
