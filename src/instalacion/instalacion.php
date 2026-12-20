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
          `id` smallint(5) unsigned NOT NULL AUTO_INCREMENT,
          `nickname` varchar(15) NOT NULL,
          `password` varchar(255) NOT NULL,
          `foto` varchar(255) DEFAULT NULL,
          PRIMARY KEY (`id`),
          UNIQUE KEY `uq_usuario_nickname` (`nickname`)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;
        
        CREATE TABLE IF NOT EXISTS Admin (
          `id` smallint(5) unsigned NOT NULL,
          `es_super_admin` bit(1) NOT NULL DEFAULT b'0',
          PRIMARY KEY (`id`),
          CONSTRAINT `fk_admin_usuario` FOREIGN KEY (`id`) REFERENCES `Usuario` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;
        
        CREATE TABLE IF NOT EXISTS Jugador (
          `id` smallint(5) unsigned NOT NULL,
          `puntuacion_total` int(10) unsigned DEFAULT NULL,
          PRIMARY KEY (`id`),
          CONSTRAINT `fk_jugador_usuario` FOREIGN KEY (`id`) REFERENCES `Usuario` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;
        
        CREATE TABLE IF NOT EXISTS Dificultad (
          `id` tinyint(3) unsigned NOT NULL AUTO_INCREMENT,
          `nombre` varchar(100) NOT NULL,
          `cuadricula` tinyint(3) unsigned NOT NULL,
          `tiempo` smallint(5) unsigned NOT NULL,
          PRIMARY KEY (`id`),
          KEY `idx_dificultad_nombre` (`nombre`)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;
        
        CREATE TABLE IF NOT EXISTS Categoria (
          `id` smallint(5) unsigned NOT NULL AUTO_INCREMENT,
          `nombre` varchar(150) NOT NULL,
          PRIMARY KEY (`id`),
          UNIQUE KEY `uq_categoria_nombre` (`nombre`)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;
        
        CREATE TABLE IF NOT EXISTS Carta (
          `id` smallint(5) unsigned NOT NULL AUTO_INCREMENT,
          `nombre` varchar(100) NOT NULL,
          `mensaje` varchar(255) NOT NULL,
          `Foto` varchar(255) NOT NULL,
          `id_categoria` smallint(5) unsigned NOT NULL,
          PRIMARY KEY (`id`),
          KEY `idx_cartas_nombre` (`nombre`),
          KEY `fk_cartas_categoria` (`id_categoria`),
          CONSTRAINT `fk_cartas_categoria` FOREIGN KEY (`id_categoria`) REFERENCES `Categoria` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;
        
        CREATE TABLE IF NOT EXISTS CartaOpuesta (
          `id` smallint(5) unsigned NOT NULL AUTO_INCREMENT,
          `nombre` varchar(100) NOT NULL,
          `mensaje` varchar(255) NOT NULL,
          `Foto` varchar(255) NOT NULL,
          `id_carta` smallint(5) unsigned NOT NULL,
          PRIMARY KEY (`id`),
          UNIQUE KEY `uq_cartas_opuestas_idcarta` (`id_carta`),
          KEY `idx_cartas_opuestas_nombre` (`nombre`),
          CONSTRAINT `fk_cartas_opuestas_cartas` FOREIGN KEY (`id_carta`) REFERENCES `Carta` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;
        
        CREATE TABLE IF NOT EXISTS PartidaPersonalizada (
          `id` mediumint(9) NOT NULL AUTO_INCREMENT,
          `nombre` varchar(150) NOT NULL,
          `descripcion` varchar(255) NOT NULL DEFAULT 'sin descripcion',
          `fecha_creacion` datetime NOT NULL,
          `id_admin` smallint(5) unsigned NOT NULL,
          `id_categoria` smallint(5) unsigned NOT NULL,
          `id_dificultad` tinyint(3) unsigned NOT NULL,
          PRIMARY KEY (`id`),
          KEY `fk_pp_admin` (`id_admin`),
          KEY `fk_pp_categoria` (`id_categoria`),
          KEY `fk_pp_dificultad` (`id_dificultad`),
          KEY `idx_pp_nombre` (`nombre`),
          KEY `idx_pp_fecha` (`fecha_creacion`),
          CONSTRAINT `fk_pp_admin` FOREIGN KEY (`id_admin`) REFERENCES `Admin` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
          CONSTRAINT `fk_pp_categoria` FOREIGN KEY (`id_categoria`) REFERENCES `Categoria` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
          CONSTRAINT `fk_pp_dificultad` FOREIGN KEY (`id_dificultad`) REFERENCES `Dificultad` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;
        
        CREATE TABLE IF NOT EXISTS CartaPartida (
          `id_partida_personalizada` mediumint(9) NOT NULL,
          `id_carta` smallint(5) unsigned NOT NULL,
          PRIMARY KEY (`id_partida_personalizada`,`id_carta`),
          KEY `fk_cp_carta` (`id_carta`),
          CONSTRAINT `fk_cp_carta` FOREIGN KEY (`id_carta`) REFERENCES `Carta` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
          CONSTRAINT `fk_cp_partida` FOREIGN KEY (`id_partida_personalizada`) REFERENCES `PartidaPersonalizada` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;
        
        CREATE TABLE IF NOT EXISTS Sala (
          `id` int(11) NOT NULL AUTO_INCREMENT,
          `codigo` varchar(100) NOT NULL,
          `nombre` varchar(120) NOT NULL,
          `descripcion` varchar(255) NOT NULL DEFAULT 'sin descripcion',
          `fecha_creacion` datetime NOT NULL,
          `id_partida_personalizada` mediumint(9) NOT NULL,
          PRIMARY KEY (`id`),
          UNIQUE KEY `uq_salas_codigo` (`codigo`),
          KEY `fk_salas_pp` (`id_partida_personalizada`),
          KEY `idx_salas_nombre` (`nombre`),
          KEY `idx_salas_fecha` (`fecha_creacion`),
          CONSTRAINT `fk_salas_pp` FOREIGN KEY (`id_partida_personalizada`) REFERENCES `PartidaPersonalizada` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;
        
        CREATE TABLE IF NOT EXISTS HistorialPartida (
          `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
          `fecha_hora` datetime NOT NULL,
          `puntuacion` smallint(5) unsigned NOT NULL,
          `vidas` tinyint(3) unsigned NOT NULL,
          `tiempo_total` smallint(5) unsigned NOT NULL,
          `tiempo_restante` smallint(5) unsigned NOT NULL,
          `fallos` tinyint(3) unsigned NOT NULL,
          `estado` varchar(100) NOT NULL,
          `id_jugador` smallint(5) unsigned NOT NULL,
          `id_categoria` smallint(5) unsigned NOT NULL,
          `id_dificultad` tinyint(3) unsigned NOT NULL,
          `id_sala` int(11) DEFAULT NULL,
          PRIMARY KEY (`id`),
          KEY `fk_hp_jugador` (`id_jugador`),
          KEY `fk_hp_categoria` (`id_categoria`),
          KEY `fk_hp_dificultad` (`id_dificultad`),
          KEY `fk_hp_sala` (`id_sala`),
          KEY `idx_hp_fechahora` (`fecha_hora`),
          CONSTRAINT `fk_hp_categoria` FOREIGN KEY (`id_categoria`) REFERENCES `Categoria` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
          CONSTRAINT `fk_hp_dificultad` FOREIGN KEY (`id_dificultad`) REFERENCES `Dificultad` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
          CONSTRAINT `fk_hp_jugador` FOREIGN KEY (`id_jugador`) REFERENCES `Jugador` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
          CONSTRAINT `fk_hp_sala` FOREIGN KEY (`id_sala`) REFERENCES `Sala` (`id`) ON DELETE SET NULL ON UPDATE SET NULL
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;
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

        $stmtUsuario = $conn->prepare("INSERT INTO Usuario (nickname, password, foto) VALUES (?, ?, NULL)");
        $stmtAdmin   = $conn->prepare("INSERT INTO Admin (id, es_super_admin) VALUES (?, ?)");
        $stmtJugador = $conn->prepare("INSERT INTO Jugador (id, puntuacion_total) VALUES (?, 0)");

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

        $stmtDificultad = $conn->prepare("INSERT INTO Dificultad (nombre, cuadricula, tiempo) VALUES (?, ?, ?)");
        $dificultades = [
            ['Fácil', 4, 90],
            ['Medio', 6, 120],
            ['Difícil', 8, 180],
        ];
        foreach ($dificultades as [$nombre, $cuadricula, $tiempo]) {
            $stmtDificultad->bind_param('sii', $nombre, $cuadricula, $tiempo);
            $stmtDificultad->execute();
        }

        $stmtCategoria = $conn->prepare("INSERT INTO Categoria (nombre) VALUES (?)");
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

        $stmtCarta   = $conn->prepare("INSERT INTO Carta (nombre, mensaje, foto, id_categoria) VALUES (?, ?, ?, ?)");
        $stmtOpuesta = $conn->prepare("INSERT INTO CartaOpuesta (nombre, mensaje, foto, id_carta) VALUES (?, ?, ?, ?)");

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
