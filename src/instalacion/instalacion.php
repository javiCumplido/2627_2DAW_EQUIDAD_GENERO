<?php

// Instalacion de la base de datos del proyecto: crea la base memory_equidad con las tablas
// y, si esta vacia, los datos iniciales (usuarios, dificultades, categoria y mazo de cartas).
// El esquema es el mismo que el de sql/BBDD_definitiva.sql.

// 127.0.0.1 fuerza conexión TCP y evita fallos de socket en Linux
$host = '127.0.0.1';
$db   = 'memory_equidad';
$user = 'root';
$pass = '';

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

try {
    // conectamos sin base de datos porque todavia puede no existir
    $conn = new mysqli($host, $user, $pass);
    $conn->set_charset('utf8mb4');
} catch (mysqli_sql_exception $e) {
    die("Error de conexión: " . $e->getMessage());
}

try {
    $conn->query("CREATE DATABASE IF NOT EXISTS `$db` CHARACTER SET utf8 COLLATE utf8_general_ci");
    $conn->select_db($db);

    $sqlTablas = "
        CREATE TABLE IF NOT EXISTS usuario (
            idUsuario SMALLINT UNSIGNED NOT NULL AUTO_INCREMENT,
            Nickname VARCHAR(15) NOT NULL,
            Password VARCHAR(255) NOT NULL,
            foto VARCHAR(255) NULL DEFAULT NULL,
            CONSTRAINT pk_usuario PRIMARY KEY (idUsuario),
            CONSTRAINT uq_usuario_nickname UNIQUE (Nickname)
        ) ENGINE=InnoDB;

        CREATE TABLE IF NOT EXISTS admin (
            idAdmin SMALLINT UNSIGNED NOT NULL,
            SuperAdmin BIT(1) NOT NULL DEFAULT b'0',
            CONSTRAINT pk_admin PRIMARY KEY (idAdmin),
            CONSTRAINT fk_admin_usuario FOREIGN KEY (idAdmin)
                REFERENCES usuario(idUsuario)
                ON DELETE CASCADE
                ON UPDATE CASCADE
        ) ENGINE=InnoDB;

        CREATE TABLE IF NOT EXISTS jugador (
            idJugador SMALLINT UNSIGNED NOT NULL,
            puntuacionTotal INT UNSIGNED NULL DEFAULT NULL,
            CONSTRAINT pk_jugador PRIMARY KEY (idJugador),
            CONSTRAINT fk_jugador_usuario FOREIGN KEY (idJugador)
                REFERENCES usuario(idUsuario)
                ON DELETE CASCADE
                ON UPDATE CASCADE
        ) ENGINE=InnoDB;

        CREATE TABLE IF NOT EXISTS dificultad (
            idDificultad TINYINT UNSIGNED NOT NULL AUTO_INCREMENT,
            Nombre VARCHAR(100) NOT NULL,
            Cuadricula TINYINT UNSIGNED NOT NULL,
            Tiempo SMALLINT UNSIGNED NOT NULL,
            CONSTRAINT pk_dificultad PRIMARY KEY (idDificultad),
            INDEX idx_dificultad_nombre (Nombre)
        ) ENGINE=InnoDB;

        CREATE TABLE IF NOT EXISTS categoria (
            idCategoria SMALLINT UNSIGNED NOT NULL AUTO_INCREMENT,
            Nombre VARCHAR(150) NOT NULL,
            CONSTRAINT pk_categoria PRIMARY KEY (idCategoria),
            CONSTRAINT uq_categoria_nombre UNIQUE (Nombre)
        ) ENGINE=InnoDB;

        CREATE TABLE IF NOT EXISTS cartas (
            idCarta SMALLINT UNSIGNED NOT NULL AUTO_INCREMENT,
            Nombre VARCHAR(100) NOT NULL,
            Mensaje VARCHAR(255) NOT NULL DEFAULT 'sin mensaje',
            Foto VARCHAR(255) NOT NULL,
            idCategoria SMALLINT UNSIGNED NOT NULL,
            CONSTRAINT pk_cartas PRIMARY KEY (idCarta),
            CONSTRAINT fk_cartas_categoria FOREIGN KEY (idCategoria)
                REFERENCES categoria(idCategoria)
                ON DELETE CASCADE
                ON UPDATE CASCADE,
            INDEX idx_cartas_nombre (Nombre),
            INDEX fk_cartas_categoria (idCategoria)
        ) ENGINE=InnoDB;

        CREATE TABLE IF NOT EXISTS cartas_opuestas (
            idCartaOpuesta SMALLINT UNSIGNED NOT NULL AUTO_INCREMENT,
            Nombre VARCHAR(100) NOT NULL,
            Mensaje VARCHAR(255) NOT NULL DEFAULT 'sin mensaje',
            Foto VARCHAR(255) NOT NULL,
            idCarta SMALLINT UNSIGNED NOT NULL,
            CONSTRAINT pk_cartas_opuestas PRIMARY KEY (idCartaOpuesta),
            CONSTRAINT uq_cartas_opuestas_idcarta UNIQUE (idCarta),
            CONSTRAINT fk_cartas_opuestas_cartas FOREIGN KEY (idCarta)
                REFERENCES cartas(idCarta)
                ON DELETE CASCADE
                ON UPDATE CASCADE,
            INDEX idx_cartas_opuestas_nombre (Nombre)
        ) ENGINE=InnoDB;

        CREATE TABLE IF NOT EXISTS partida_personalizada (
            idPartidaPersonalizada MEDIUMINT NOT NULL AUTO_INCREMENT,
            nombre VARCHAR(150) NOT NULL,
            descripcion VARCHAR(255) NOT NULL DEFAULT 'sin descripcion',
            fechaCreacion DATETIME NOT NULL,
            idAdmin SMALLINT UNSIGNED NOT NULL,
            idCategoria SMALLINT UNSIGNED NOT NULL,
            idDificultad TINYINT UNSIGNED NOT NULL,
            CONSTRAINT pk_partida_personalizada PRIMARY KEY (idPartidaPersonalizada),
            CONSTRAINT fk_pp_admin FOREIGN KEY (idAdmin)
                REFERENCES admin(idAdmin)
                ON DELETE CASCADE
                ON UPDATE CASCADE,
            CONSTRAINT fk_pp_categoria FOREIGN KEY (idCategoria)
                REFERENCES categoria(idCategoria)
                ON DELETE CASCADE
                ON UPDATE CASCADE,
            CONSTRAINT fk_pp_dificultad FOREIGN KEY (idDificultad)
                REFERENCES dificultad(idDificultad)
                ON DELETE CASCADE
                ON UPDATE CASCADE,
            INDEX idx_pp_nombre (nombre),
            INDEX idx_pp_fecha (fechaCreacion)
        ) ENGINE=InnoDB;

        CREATE TABLE IF NOT EXISTS cartas_partida (
            idPartidaPersonalizada MEDIUMINT NOT NULL,
            idCarta SMALLINT UNSIGNED NOT NULL,
            CONSTRAINT pk_cartas_partida PRIMARY KEY (idPartidaPersonalizada, idCarta),
            CONSTRAINT fk_cp_partida FOREIGN KEY (idPartidaPersonalizada)
                REFERENCES partida_personalizada(idPartidaPersonalizada)
                ON DELETE CASCADE
                ON UPDATE CASCADE,
            CONSTRAINT fk_cp_carta FOREIGN KEY (idCarta)
                REFERENCES cartas(idCarta)
                ON DELETE CASCADE
                ON UPDATE CASCADE,
            INDEX fk_cp_carta (idCarta)
        ) ENGINE=InnoDB;

        CREATE TABLE IF NOT EXISTS salas (
            idSala INT NOT NULL AUTO_INCREMENT,
            codigo VARCHAR(100) NOT NULL,
            nombre VARCHAR(120) NOT NULL,
            descripcion VARCHAR(255) NOT NULL DEFAULT 'sin descripcion',
            fechaCreacion DATETIME NOT NULL,
            idPartidaPersonalizada MEDIUMINT NOT NULL,
            CONSTRAINT pk_salas PRIMARY KEY (idSala),
            CONSTRAINT uq_salas_codigo UNIQUE (codigo),
            CONSTRAINT fk_salas_pp FOREIGN KEY (idPartidaPersonalizada)
                REFERENCES partida_personalizada(idPartidaPersonalizada)
                ON DELETE CASCADE
                ON UPDATE CASCADE,
            INDEX idx_salas_nombre (nombre),
            INDEX idx_salas_fecha (fechaCreacion)
        ) ENGINE=InnoDB;

        CREATE TABLE IF NOT EXISTS historial_partida (
            idPartida INT UNSIGNED NOT NULL AUTO_INCREMENT,
            FechaHora DATETIME NOT NULL,
            Puntuacion SMALLINT UNSIGNED NOT NULL DEFAULT 0,
            Vidas TINYINT UNSIGNED NOT NULL DEFAULT 0,
            TiempoTotal SMALLINT UNSIGNED NOT NULL,
            TiempoRestante SMALLINT UNSIGNED NOT NULL,
            Fallos TINYINT UNSIGNED NOT NULL,
            Estado VARCHAR(100) NOT NULL,
            idJugador SMALLINT UNSIGNED NOT NULL,
            idCategoria SMALLINT UNSIGNED NOT NULL,
            idDificultad TINYINT UNSIGNED NOT NULL,
            idSala INT NULL DEFAULT NULL,
            CONSTRAINT pk_historial_partida PRIMARY KEY (idPartida),
            CONSTRAINT fk_hp_jugador FOREIGN KEY (idJugador)
                REFERENCES jugador(idJugador)
                ON DELETE CASCADE
                ON UPDATE CASCADE,
            CONSTRAINT fk_hp_categoria FOREIGN KEY (idCategoria)
                REFERENCES categoria(idCategoria)
                ON DELETE CASCADE
                ON UPDATE CASCADE,
            CONSTRAINT fk_hp_dificultad FOREIGN KEY (idDificultad)
                REFERENCES dificultad(idDificultad)
                ON DELETE CASCADE
                ON UPDATE CASCADE,
            CONSTRAINT fk_hp_sala FOREIGN KEY (idSala)
                REFERENCES salas(idSala)
                ON DELETE SET NULL
                ON UPDATE SET NULL,
            INDEX fk_hp_jugador (idJugador),
            INDEX fk_hp_categoria (idCategoria),
            INDEX fk_hp_dificultad (idDificultad),
            INDEX fk_hp_sala (idSala),
            INDEX idx_hp_fechahora (FechaHora)
        ) ENGINE=InnoDB;
    ";

    if ($conn->multi_query($sqlTablas)) {
        do {
            if ($res = $conn->store_result()) {
                $res->free();
            }
        } while ($conn->more_results() && $conn->next_result());
    }

    $result = $conn->query("SELECT COUNT(*) AS total FROM usuario");
    $row = $result->fetch_assoc();

    // la base ya tiene usuarios: no se vuelve a sembrar nada
    if ($row['total'] > 0) {
        $conn->close();
        echo "La base de datos ya está instalada.";
        exit;
    }

    $conn->begin_transaction();

    $stmtUsuario = $conn->prepare("INSERT INTO usuario (Nickname, Password, foto) VALUES (?, ?, NULL)");
    $stmtAdmin   = $conn->prepare("INSERT INTO admin (idAdmin, SuperAdmin) VALUES (?, ?)");
    $stmtJugador = $conn->prepare("INSERT INTO jugador (idJugador, puntuacionTotal) VALUES (?, 0)");

    // usuarios iniciales: superadmin, administrador normal y jugador de prueba
    $nick = 'superadmin';
    $hash = password_hash('SuperAdmin2026!', PASSWORD_DEFAULT);
    $stmtUsuario->bind_param('ss', $nick, $hash);
    $stmtUsuario->execute();
    $idUsuario = $conn->insert_id;
    $esSuper = 1;
    $stmtAdmin->bind_param('ii', $idUsuario, $esSuper);
    $stmtAdmin->execute();

    $nick = 'profe_admin';
    $hash = password_hash('Profe2026!', PASSWORD_DEFAULT);
    $stmtUsuario->bind_param('ss', $nick, $hash);
    $stmtUsuario->execute();
    $idUsuario = $conn->insert_id;
    $esSuper = 0;
    $stmtAdmin->bind_param('ii', $idUsuario, $esSuper);
    $stmtAdmin->execute();

    $nick = 'jugador_test';
    $hash = password_hash('Jugador2026!', PASSWORD_DEFAULT);
    $stmtUsuario->bind_param('ss', $nick, $hash);
    $stmtUsuario->execute();
    $idUsuario = $conn->insert_id;
    $stmtJugador->bind_param('i', $idUsuario);
    $stmtJugador->execute();

    $stmtDificultad = $conn->prepare("INSERT INTO dificultad (Nombre, Cuadricula, Tiempo) VALUES (?, ?, ?)");
    $dificultades = [
        ['Fácil', 8, 90],
        ['Normal', 12, 120],
        ['Difícil', 16, 150],
    ];
    foreach ($dificultades as [$nombre, $cuadricula, $tiempo]) {
        $stmtDificultad->bind_param('sii', $nombre, $cuadricula, $tiempo);
        $stmtDificultad->execute();
    }

    $stmtCategoria = $conn->prepare("INSERT INTO categoria (Nombre) VALUES (?)");
    $nombreCategoria = 'Equidad Mujer y Hombre';
    $stmtCategoria->bind_param('s', $nombreCategoria);
    $stmtCategoria->execute();
    $idCategoria = $conn->insert_id;

    // las fotos son las que ya estan en img/uploads
    $stmtCarta   = $conn->prepare("INSERT INTO cartas (Nombre, Mensaje, Foto, idCategoria) VALUES (?, ?, ?, ?)");
    $stmtOpuesta = $conn->prepare("INSERT INTO cartas_opuestas (Nombre, Mensaje, Foto, idCarta) VALUES (?, ?, ?, ?)");
    $mazo = [
        ['Reparto de tareas', 'Tareas compartidas', 'img/uploads/cartas/tareas_compartidas.jpeg', 'Solo limpia ella', 'Solo limpia ella', 'img/uploads/cartasOpuestas/op_tareas_compartidas.jpeg'],
        ['Crianza compartida', 'Crianza compartida', 'img/uploads/cartas/crianza_compartida.jpeg', 'Cuidados solo ella', 'Cuidados solo ella', 'img/uploads/cartasOpuestas/op_crianza_compartida.jpeg'],
        ['Mismo sueldo', 'Igual salario', 'img/uploads/cartas/mismo_sueldo.jpeg', 'Brecha salarial', 'Brecha salarial', 'img/uploads/cartasOpuestas/op_mismo_sueldo.jpeg'],
        ['Cocina compartida', 'Ambos cocinan', 'img/uploads/cartas/cocina_compartida.jpg', 'Cocina solo mujer', 'Cocina solo ella', 'img/uploads/cartasOpuestas/op_cocina_compartida.jpg'],
        ['Liderazgo compartido', 'Mismo liderazgo', 'img/uploads/cartas/liderazgo_compartido.jpg', 'Techo de cristal', 'Techo de cristal', 'img/uploads/cartasOpuestas/op_liderazgo_compartido.jpg'],
        ['Oficios compartidos', 'Ambos construyen', 'img/uploads/cartas/oficios_compartidos.jpg', 'Oficios cerrados', 'Oficio de hombres', 'img/uploads/cartasOpuestas/op_oficios_compartidos.jpg'],
        ['Deporte igualitario', 'Mismo deporte', 'img/uploads/cartas/deporte_igualitario.jpg', 'Deporte desigual', 'Menos apoyo', 'img/uploads/cartasOpuestas/op_deporte_igualitario.jpg'],
        ['Cuidados de mayores', 'Cuidados por igual', 'img/uploads/cartas/cuidados_mayores.jpg', 'Cuidadora única', 'Solo cuida ella', 'img/uploads/cartasOpuestas/op_cuidados_mayores.jpg'],
        ['Emociones libres', 'Ambos sienten', 'img/uploads/cartas/emociones_compartidas.jpg', 'Él no llora', 'Él no debe llorar', 'img/uploads/cartasOpuestas/op_emociones_compartidas.jpg'],
    ];
    foreach ($mazo as [$cNombre, $cMensaje, $cFoto, $oNombre, $oMensaje, $oFoto]) {
        $stmtCarta->bind_param('sssi', $cNombre, $cMensaje, $cFoto, $idCategoria);
        $stmtCarta->execute();
        $idCarta = $conn->insert_id;

        $stmtOpuesta->bind_param('sssi', $oNombre, $oMensaje, $oFoto, $idCarta);
        $stmtOpuesta->execute();
    }

    $conn->commit();
    $conn->close();

    // la instalacion ya no hace falta; se deja el archivo para quien quiera repetirla en otro equipo
    echo "Instalación completada: base de datos '$db' creada con sus tablas y datos iniciales.";
} catch (Exception $e) {
    if (isset($conn)) {
        @$conn->rollback();
        $conn->close();
    }
    die("Error durante la instalación: " . $e->getMessage());
}
