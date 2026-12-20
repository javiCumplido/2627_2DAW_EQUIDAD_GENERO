-- Pasa la descripcion de partidas y salas a NULL en vez del texto 'sin descripcion'.
-- Cambia columnas y renombra valores; no pierde datos.
-- Antes de ejecutarla: copia de seguridad con mysqldump.

ALTER TABLE PartidaPersonalizada
    MODIFY COLUMN descripcion VARCHAR(255) NULL DEFAULT NULL;

ALTER TABLE Sala
    MODIFY COLUMN descripcion VARCHAR(255) NULL DEFAULT NULL;

UPDATE PartidaPersonalizada SET descripcion = NULL WHERE descripcion = 'sin descripcion';
UPDATE Sala SET descripcion = NULL WHERE descripcion = 'sin descripcion';
