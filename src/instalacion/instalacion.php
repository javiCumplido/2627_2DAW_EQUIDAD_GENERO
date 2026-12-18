<?php

// 127.0.0.1 fuerza conexión TCP y evita fallos de socket en Linux
$host = '127.0.0.1';
$db   = 'Memory_Equidad';
$user = 'root';
$pass = '';

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

try {
    // Conectamos sin BD porque todavía puede no existir
    $conn = new mysqli($host, $user, $pass);
    $conn->set_charset('utf8mb4');
} catch (mysqli_sql_exception $e) {
    die("Error de conexión: " . $e->getMessage());
}

try {
    $conn->query("CREATE DATABASE IF NOT EXISTS `$db` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
    $conn->select_db($db);

    $sqlTablas = "
        CREATE TABLE IF NOT EXISTS Usuario (
            idUsuario SMALLINT UNSIGNED NOT NULL AUTO_INCREMENT,
            Nickname VARCHAR(15) NOT NULL,
            Password VARCHAR(255) NOT NULL,
            foto VARCHAR(255) NULL DEFAULT NULL,
            CONSTRAINT pk_usuario PRIMARY KEY (idUsuario),
            CONSTRAINT uq_usuario_nickname UNIQUE (Nickname)
        ) ENGINE=InnoDB;

        CREATE TABLE IF NOT EXISTS Admin (
            idAdmin SMALLINT UNSIGNED NOT NULL,
            SuperAdmin TINYINT(1) NOT NULL DEFAULT 0,
            CONSTRAINT pk_admin PRIMARY KEY (idAdmin),
            CONSTRAINT fk_admin_usuario FOREIGN KEY (idAdmin)
                REFERENCES Usuario(idUsuario)
                ON DELETE CASCADE
                ON UPDATE CASCADE
        ) ENGINE=InnoDB;

        CREATE TABLE IF NOT EXISTS Jugador (
            idJugador SMALLINT UNSIGNED NOT NULL,
            puntuacionTotal INT UNSIGNED NULL DEFAULT NULL,
            CONSTRAINT pk_jugador PRIMARY KEY (idJugador),
            CONSTRAINT fk_jugador_usuario FOREIGN KEY (idJugador)
                REFERENCES Usuario(idUsuario)
                ON DELETE CASCADE
                ON UPDATE CASCADE
        ) ENGINE=InnoDB;

        CREATE TABLE IF NOT EXISTS Dificultad (
            idDificultad TINYINT UNSIGNED NOT NULL AUTO_INCREMENT,
            Nombre VARCHAR(100) NOT NULL,
            Cuadricula TINYINT UNSIGNED NOT NULL,
            Tiempo SMALLINT UNSIGNED NOT NULL,
            CONSTRAINT pk_dificultad PRIMARY KEY (idDificultad),
            INDEX idx_dificultad_nombre (Nombre)
        ) ENGINE=InnoDB;

        CREATE TABLE IF NOT EXISTS Categoria (
            idCategoria SMALLINT UNSIGNED NOT NULL AUTO_INCREMENT,
            Nombre VARCHAR(150) NOT NULL,
            CONSTRAINT pk_categoria PRIMARY KEY (idCategoria),
            CONSTRAINT uq_categoria_nombre UNIQUE (Nombre)
        ) ENGINE=InnoDB;

        CREATE TABLE IF NOT EXISTS Cartas (
            idCarta SMALLINT UNSIGNED NOT NULL AUTO_INCREMENT,
            Nombre VARCHAR(100) NOT NULL,
            Mensaje VARCHAR(255) NOT NULL DEFAULT 'sin mensaje',
            Foto VARCHAR(255) NOT NULL,
            idCategoria SMALLINT UNSIGNED NOT NULL,
            CONSTRAINT pk_cartas PRIMARY KEY (idCarta),
            CONSTRAINT fk_cartas_categoria FOREIGN KEY (idCategoria)
                REFERENCES Categoria(idCategoria)
                ON DELETE RESTRICT
                ON UPDATE CASCADE,
            INDEX idx_cartas_nombre (Nombre)
        ) ENGINE=InnoDB;

        CREATE TABLE IF NOT EXISTS Cartas_Opuestas (
            idCartaOpuesta SMALLINT UNSIGNED NOT NULL AUTO_INCREMENT,
            Nombre VARCHAR(100) NOT NULL,
            Mensaje VARCHAR(255) NOT NULL DEFAULT 'sin mensaje',
            Foto VARCHAR(255) NOT NULL,
            idCarta SMALLINT UNSIGNED NOT NULL,
            CONSTRAINT pk_cartas_opuestas PRIMARY KEY (idCartaOpuesta),
            CONSTRAINT uq_cartas_opuestas_idcarta UNIQUE (idCarta),
            CONSTRAINT fk_cartas_opuestas_cartas FOREIGN KEY (idCarta)
                REFERENCES Cartas(idCarta)
                ON DELETE CASCADE
                ON UPDATE CASCADE,
            INDEX idx_cartas_opuestas_nombre (Nombre)
        ) ENGINE=InnoDB;

        CREATE TABLE IF NOT EXISTS Partida_Personalizada (
            idPartidaPersonalizada MEDIUMINT NOT NULL AUTO_INCREMENT,
            nombre VARCHAR(150) NOT NULL,
            descripcion VARCHAR(255) NOT NULL DEFAULT 'sin descripcion',
            fechaCreacion DATETIME NOT NULL,
            idAdmin SMALLINT UNSIGNED NOT NULL,
            idCategoria SMALLINT UNSIGNED NOT NULL,
            idDificultad TINYINT UNSIGNED NOT NULL,
            CONSTRAINT pk_partida_personalizada PRIMARY KEY (idPartidaPersonalizada),
            CONSTRAINT fk_pp_admin FOREIGN KEY (idAdmin)
                REFERENCES Admin(idAdmin)
                ON DELETE CASCADE
                ON UPDATE CASCADE,
            CONSTRAINT fk_pp_categoria FOREIGN KEY (idCategoria)
                REFERENCES Categoria(idCategoria)
                ON DELETE CASCADE
                ON UPDATE CASCADE,
            CONSTRAINT fk_pp_dificultad FOREIGN KEY (idDificultad)
                REFERENCES Dificultad(idDificultad)
                ON DELETE CASCADE
                ON UPDATE CASCADE,
            INDEX idx_pp_nombre (nombre),
            INDEX idx_pp_fecha (fechaCreacion)
        ) ENGINE=InnoDB;

        CREATE TABLE IF NOT EXISTS Cartas_Partida (
            idPartidaPersonalizada MEDIUMINT NOT NULL,
            idCarta SMALLINT UNSIGNED NOT NULL,
            CONSTRAINT pk_cartas_partida PRIMARY KEY (idPartidaPersonalizada, idCarta),
            CONSTRAINT fk_cp_partida FOREIGN KEY (idPartidaPersonalizada)
                REFERENCES Partida_Personalizada(idPartidaPersonalizada)
                ON DELETE CASCADE
                ON UPDATE CASCADE,
            CONSTRAINT fk_cp_carta FOREIGN KEY (idCarta)
                REFERENCES Cartas(idCarta)
                ON DELETE CASCADE
                ON UPDATE CASCADE
        ) ENGINE=InnoDB;

        CREATE TABLE IF NOT EXISTS Salas (
            idSala INT NOT NULL AUTO_INCREMENT,
            codigo VARCHAR(100) NOT NULL,
            nombre VARCHAR(120) NOT NULL,
            descripcion VARCHAR(255) NOT NULL DEFAULT 'sin descripcion',
            fechaCreacion DATETIME NOT NULL,
            idPartidaPersonalizada MEDIUMINT NOT NULL,
            CONSTRAINT pk_salas PRIMARY KEY (idSala),
            CONSTRAINT uq_salas_codigo UNIQUE (codigo),
            CONSTRAINT fk_salas_pp FOREIGN KEY (idPartidaPersonalizada)
                REFERENCES Partida_Personalizada(idPartidaPersonalizada)
                ON DELETE CASCADE
                ON UPDATE CASCADE,
            INDEX idx_salas_nombre (nombre),
            INDEX idx_salas_fecha (fechaCreacion)
        ) ENGINE=InnoDB;

        CREATE TABLE IF NOT EXISTS Historial_Partida (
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
            CONSTRAINT chk_historial_estado CHECK (Estado IN ('TERMINADA', 'PAUSADA')),
            CONSTRAINT fk_hp_jugador FOREIGN KEY (idJugador)
                REFERENCES Jugador(idJugador)
                ON DELETE CASCADE
                ON UPDATE CASCADE,
            CONSTRAINT fk_hp_categoria FOREIGN KEY (idCategoria)
                REFERENCES Categoria(idCategoria)
                ON DELETE CASCADE
                ON UPDATE CASCADE,
            CONSTRAINT fk_hp_dificultad FOREIGN KEY (idDificultad)
                REFERENCES Dificultad(idDificultad)
                ON DELETE CASCADE
                ON UPDATE CASCADE,
            CONSTRAINT fk_hp_sala FOREIGN KEY (idSala)
                REFERENCES Salas(idSala)
                ON DELETE SET NULL
                ON UPDATE SET NULL,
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

    $result = $conn->query("SELECT COUNT(*) AS total FROM Usuario");
    $row = $result->fetch_assoc();

    if ($row['total'] == 0) {
        $conn->begin_transaction();

        $stmtUsuario = $conn->prepare("INSERT INTO Usuario (Nickname, Password, foto) VALUES (?, ?, NULL)");
        $stmtAdmin   = $conn->prepare("INSERT INTO Admin (idAdmin, SuperAdmin) VALUES (?, ?)");
        $stmtJugador = $conn->prepare("INSERT INTO Jugador (idJugador, puntuacionTotal) VALUES (?, 0)");

        // Usuarios iniciales (superadmin, admin normal y jugador de prueba)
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

        $stmtDificultad = $conn->prepare("INSERT INTO Dificultad (Nombre, Cuadricula, Tiempo) VALUES (?, ?, ?)");
        $dificultades = [
            ['Fácil', 4, 90],
            ['Medio', 6, 120],
            ['Difícil', 8, 180],
        ];
        foreach ($dificultades as [$nombre, $cuadricula, $tiempo]) {
            $stmtDificultad->bind_param('sii', $nombre, $cuadricula, $tiempo);
            $stmtDificultad->execute();
        }

        $stmtCategoria = $conn->prepare("INSERT INTO Categoria (Nombre) VALUES (?)");
        $categorias = [
            'Igualdad en el hogar',
            'Corresponsabilidad',
            'Ámbito laboral y salarios',
        ];
        $idsCategorias = [];
        foreach ($categorias as $cat) {
            $stmtCategoria->bind_param('s', $cat);
            $stmtCategoria->execute();
            $idsCategorias[$cat] = $conn->insert_id;
        }

        $stmtCarta   = $conn->prepare("INSERT INTO Cartas (Nombre, Mensaje, Foto, idCategoria) VALUES (?, ?, ?, ?)");
        $stmtOpuesta = $conn->prepare("INSERT INTO Cartas_Opuestas (Nombre, Mensaje, Foto, idCarta) VALUES (?, ?, ?, ?)");

        $mazo = [
            [
                'categoria' => 'Igualdad en el hogar',
                'carta'   => ['Reparto equitativo', 'Las tareas domésticas se dividen por igual entre quienes conviven.', 'img/cartas/reparto.jpg'],
                'opuesta' => ['Reparto desigual', 'El peso de la casa recae sobre una sola persona.', 'img/opuestas/reparto_op.jpg'],
            ],
            [
                'categoria' => 'Igualdad en el hogar',
                'carta'   => ['Carga mental compartida', 'Planificar y recordar las tareas es responsabilidad de todos.', 'img/cartas/carga_mental.jpg'],
                'opuesta' => ['Carga mental invisible', 'Una persona organiza todo mientras los demás solo ayudan.', 'img/opuestas/carga_mental_op.jpg'],
            ],
            [
                'categoria' => 'Corresponsabilidad',
                'carta'   => ['Crianza corresponsable', 'Cuidar y educar a los hijos es tarea de toda la familia.', 'img/cartas/crianza.jpg'],
                'opuesta' => ['Crianza asimétrica', 'Se asume que el cuidado corresponde solo a una figura.', 'img/opuestas/crianza_op.jpg'],
            ],
            [
                'categoria' => 'Corresponsabilidad',
                'carta'   => ['Permisos igualitarios', 'Mismo tiempo y derecho para cuidar sin perjudicar la carrera.', 'img/cartas/permisos.jpg'],
                'opuesta' => ['Permisos desiguales', 'Falta de tiempo legal equitativo para el cuidado familiar.', 'img/opuestas/permisos_op.jpg'],
            ],
            [
                'categoria' => 'Ámbito laboral y salarios',
                'carta'   => ['Igual salario por igual valor', 'A mismo puesto y responsabilidad, misma remuneración.', 'img/cartas/salario.jpg'],
                'opuesta' => ['Brecha salarial', 'Diferencia de sueldo por realizar el mismo trabajo.', 'img/opuestas/salario_op.jpg'],
            ],
            [
                'categoria' => 'Ámbito laboral y salarios',
                'carta'   => ['Conciliación real', 'Horarios flexibles accesibles por igual para hombres y mujeres.', 'img/cartas/conciliacion.jpg'],
                'opuesta' => ['Rigidez horaria', 'Dificultades para compaginar trabajo y vida personal.', 'img/opuestas/conciliacion_op.jpg'],
            ],
        ];

        foreach ($mazo as $item) {
            $idCat = $idsCategorias[$item['categoria']];
            [$cNombre, $cMensaje, $cFoto] = $item['carta'];
            $stmtCarta->bind_param('sssi', $cNombre, $cMensaje, $cFoto, $idCat);
            $stmtCarta->execute();
            $idCarta = $conn->insert_id;

            [$oNombre, $oMensaje, $oFoto] = $item['opuesta'];
            $stmtOpuesta->bind_param('sssi', $oNombre, $oMensaje, $oFoto, $idCarta);
            $stmtOpuesta->execute();
        }

        $conn->commit();
    }

    $conn->close();

    $archivo = __FILE__;
    $carpeta = __DIR__;
    $raiz    = dirname(__DIR__);

    // Salimos de instalacion/ antes de borrarla para evitar bloqueos en Windows
    // chdir($raiz);
    //
    // if (file_exists($archivo)) {
    //     if (!is_writable($carpeta)) {
    //         die("Instalación completada, pero la carpeta '$carpeta' no tiene permisos de escritura.");
    //     }
    //     unlink($archivo);
    // }
    //
    // if (is_dir($carpeta)) {
    //     if (!is_writable($raiz)) {
    //         die("Archivo eliminado, pero la raíz '$raiz' no tiene permisos de escritura para borrar 'instalacion'.");
    //     }
    //     rmdir($carpeta);
    // }
    //
    // // Limpia la caché de PHP para evitar que file_exists() siga devolviendo true
    // clearstatcache(true, $archivo);
    // if (!file_exists($archivo)) {
    //     header('Location: ../index.php');
    //     exit;
    // }
    //
    // throw new Exception("No se ha podido eliminar el archivo.");
} catch (Exception $e) {
    if (isset($conn)) {
        @$conn->rollback();
        $conn->close();
    }
    die("Error durante la instalación: " . $e->getMessage());
}
