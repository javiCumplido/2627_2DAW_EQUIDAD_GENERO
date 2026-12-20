-- Migracion de nombres de la base de datos Memory_Equidad a las normas del equipo:
-- tablas en PascalCase singular (relaciones en orden alfabetico), campos en snake_case,
-- clave primaria `id` y claves foraneas `id_<tabla>`. Renombra; no recrea ni pierde datos.
-- Antes de ejecutarla: copia de seguridad con mysqldump.

RENAME TABLE usuario TO Usuario;
RENAME TABLE admin TO Admin;
RENAME TABLE jugador TO Jugador;
RENAME TABLE categoria TO Categoria;
RENAME TABLE dificultad TO Dificultad;
RENAME TABLE cartas TO Carta;
RENAME TABLE cartas_opuestas TO CartaOpuesta;
RENAME TABLE partida_personalizada TO PartidaPersonalizada;
RENAME TABLE cartas_partida TO CartaPartida;
RENAME TABLE salas TO Sala;
RENAME TABLE historial_partida TO HistorialPartida;

ALTER TABLE Usuario
    CHANGE COLUMN idUsuario id SMALLINT UNSIGNED NOT NULL AUTO_INCREMENT,
    CHANGE COLUMN Nickname nickname VARCHAR(15) NOT NULL,
    CHANGE COLUMN Password password VARCHAR(255) NOT NULL;

ALTER TABLE Admin
    CHANGE COLUMN idAdmin id SMALLINT UNSIGNED NOT NULL,
    CHANGE COLUMN SuperAdmin es_super_admin BIT(1) NOT NULL DEFAULT b'0';

ALTER TABLE Jugador
    CHANGE COLUMN idJugador id SMALLINT UNSIGNED NOT NULL,
    CHANGE COLUMN puntuacionTotal puntuacion_total INT UNSIGNED NULL;

ALTER TABLE Categoria
    CHANGE COLUMN idCategoria id SMALLINT UNSIGNED NOT NULL AUTO_INCREMENT,
    CHANGE COLUMN Nombre nombre VARCHAR(150) NOT NULL;

ALTER TABLE Dificultad
    CHANGE COLUMN idDificultad id TINYINT UNSIGNED NOT NULL AUTO_INCREMENT,
    CHANGE COLUMN Nombre nombre VARCHAR(100) NOT NULL,
    CHANGE COLUMN Cuadricula cuadricula TINYINT UNSIGNED NOT NULL,
    CHANGE COLUMN Tiempo tiempo SMALLINT UNSIGNED NOT NULL;

ALTER TABLE Carta
    CHANGE COLUMN idCarta id SMALLINT UNSIGNED NOT NULL AUTO_INCREMENT,
    CHANGE COLUMN Nombre nombre VARCHAR(100) NOT NULL,
    CHANGE COLUMN Mensaje mensaje VARCHAR(255) NOT NULL,
    CHANGE COLUMN idCategoria id_categoria SMALLINT UNSIGNED NOT NULL;

ALTER TABLE CartaOpuesta
    CHANGE COLUMN idCartaOpuesta id SMALLINT UNSIGNED NOT NULL AUTO_INCREMENT,
    CHANGE COLUMN Nombre nombre VARCHAR(100) NOT NULL,
    CHANGE COLUMN Mensaje mensaje VARCHAR(255) NOT NULL,
    CHANGE COLUMN idCarta id_carta SMALLINT UNSIGNED NOT NULL;

ALTER TABLE PartidaPersonalizada
    CHANGE COLUMN idPartidaPersonalizada id MEDIUMINT NOT NULL AUTO_INCREMENT,
    CHANGE COLUMN fechaCreacion fecha_creacion DATETIME NOT NULL,
    CHANGE COLUMN idAdmin id_admin SMALLINT UNSIGNED NOT NULL,
    CHANGE COLUMN idCategoria id_categoria SMALLINT UNSIGNED NOT NULL,
    CHANGE COLUMN idDificultad id_dificultad TINYINT UNSIGNED NOT NULL;

ALTER TABLE CartaPartida
    CHANGE COLUMN idPartidaPersonalizada id_partida_personalizada MEDIUMINT NOT NULL,
    CHANGE COLUMN idCarta id_carta SMALLINT UNSIGNED NOT NULL;

ALTER TABLE Sala
    CHANGE COLUMN idSala id INT NOT NULL AUTO_INCREMENT,
    CHANGE COLUMN fechaCreacion fecha_creacion DATETIME NOT NULL,
    CHANGE COLUMN idPartidaPersonalizada id_partida_personalizada MEDIUMINT NOT NULL;

ALTER TABLE HistorialPartida
    CHANGE COLUMN idPartida id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    CHANGE COLUMN FechaHora fecha_hora DATETIME NOT NULL,
    CHANGE COLUMN Puntuacion puntuacion SMALLINT UNSIGNED NOT NULL,
    CHANGE COLUMN Vidas vidas TINYINT UNSIGNED NOT NULL,
    CHANGE COLUMN TiempoTotal tiempo_total SMALLINT UNSIGNED NOT NULL,
    CHANGE COLUMN TiempoRestante tiempo_restante SMALLINT UNSIGNED NOT NULL,
    CHANGE COLUMN Fallos fallos TINYINT UNSIGNED NOT NULL,
    CHANGE COLUMN Estado estado VARCHAR(100) NOT NULL,
    CHANGE COLUMN idJugador id_jugador SMALLINT UNSIGNED NOT NULL,
    CHANGE COLUMN idCategoria id_categoria SMALLINT UNSIGNED NOT NULL,
    CHANGE COLUMN idDificultad id_dificultad TINYINT UNSIGNED NOT NULL,
    CHANGE COLUMN idSala id_sala INT NULL;
