-- Usuarios de prueba para memory_equidad. Si ya existen, los vuelve a crear con estas contrasennas.
--   superadmin:     super_prueba    SuperPrueba26!
--   admin normal:   admin_prueba    AdminPrueba26!
--   jugador:        jugador_prueba  JugadorPrueba26!
-- Las contrasennas van cifradas con password_hash (bcrypt), igual que el registro de la web.

DELETE FROM usuario WHERE Nickname IN ('super_prueba', 'admin_prueba', 'jugador_prueba');

INSERT INTO usuario (Nickname, Password, foto) VALUES
('super_prueba',   '$2y$10$3Kx2VIkr5pKJQVRKkPPJSu/spA/4rzEwuHmgunDxfr3DckRV96Gku', NULL),
('admin_prueba',   '$2y$10$exCGisbTAHGexpvJFGEdZ.serZ/6g9QWxebuSoV.UqX6ksNXE6kES', NULL),
('jugador_prueba', '$2y$10$/lORR4NNQx9IMMNVneKnReV8fAWvPEms4oaIzDbyk9el5unteO92G', NULL);

INSERT INTO admin (idAdmin, SuperAdmin)
SELECT idUsuario, 1 FROM usuario WHERE Nickname = 'super_prueba';

INSERT INTO admin (idAdmin, SuperAdmin)
SELECT idUsuario, 0 FROM usuario WHERE Nickname = 'admin_prueba';

INSERT INTO jugador (idJugador, puntuacionTotal)
SELECT idUsuario, 0 FROM usuario WHERE Nickname = 'jugador_prueba';
