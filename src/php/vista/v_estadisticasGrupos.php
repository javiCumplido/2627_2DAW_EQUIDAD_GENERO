<?php
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }

    // bloquea el acceso a administradores y a invitados
    if (($_SESSION['admin'] ?? false) === true || empty($_SESSION['id'])) {
        $_SESSION["urlVolver"] = "index.php?controlador=C_Usuario&metodo=mostrarInicioSesionJugador";
        require __DIR__ . '/v_accesoDenegado.php';
        exit;
    }
?>
<!DOCTYPE html>
<html lang="es">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Memory Equidad - Estadísticas de grupos</title>
        <link rel="stylesheet" href="css/estilos.css">
        <link rel="icon" href="img/icono.png" type="image/png">
    </head>
    <body>
        <header>
            <div id="Icono">
                <a href="index.php?controlador=C_Usuario&metodo=mostrarHomeUsuario">
                    <img src="img/Logotipo.png" alt="Logotipo Memory Equidad">
                </a>
            </div>

            <nav id="Botones">
                <div class="btn">
                    <a href="index.php?controlador=C_Usuario&metodo=mostrarHomeUsuario">Inicio</a>
                </div>
                <div class="btn">
                    <a href="index.php?controlador=C_Usuario&metodo=mostrarEstadisticas">Estadísticas</a>
                </div>
                <div class="btn">
                    <a href="index.php?controlador=C_Estadisticas&metodo=mostrarEstadisticasGrupos" class="activo">Grupos</a>
                </div>
                <div class="btn">
                    <a href="index.php?controlador=C_Usuario&metodo=mostrarSobreNosotros">Sobre nosotros</a>
                </div>
            </nav>

            <div class="acciones-auth">
                <a href="index.php?controlador=C_Usuario&metodo=configurarPerfil" id="Perfil" class="enlace-perfil-header">
                    <span class="avatar-mini">
                        <?php if (!empty($_SESSION["fotoActual"])): ?>
                            <img src="<?php echo htmlspecialchars($_SESSION["fotoActual"]); ?>" alt="Avatar">
                        <?php else: ?>
                            <?php echo strtoupper(substr($_SESSION['nickname'], 0, 1)); ?>
                        <?php endif; ?>
                    </span>
                    <span><?php echo htmlspecialchars($_SESSION['nickname']); ?></span>
                </a>
                <a href="index.php?controlador=C_Usuario&metodo=cerrarSesion" class="btn-auth-login">➜]</a>
            </div>
        </header>

        <hr id="Linea-Separadora">

        <main class="contenedor contenedor-stats-simple ranking-contenido">
            <div class="cabecera-seccion">
                <div>
                    <p class="migas">RANKING POR SALAS</p>
                    <h1>Estadísticas de grupos</h1>
                </div>
            </div>

            <?php if (empty($datos['salas'])) : ?>
                <div class="tarjeta-tabla">
                    <p class="descripcion-tabla" style="text-align: center;">Todavía no has jugado en ninguna sala. Únete con un código desde el panel.</p>
                </div>
            <?php else : ?>
                <!-- resumen del jugador -->
                <section class="tarjetas-resumen">
                    <div class="tarjeta-resumen">
                        <span class="resumen-numero"><?php echo (int) $datos['resumen']['salas']; ?></span>
                        <span class="resumen-texto">Salas jugadas</span>
                    </div>
                    <div class="tarjeta-resumen">
                        <span class="resumen-numero"><?php echo (int) $datos['resumen']['partidas']; ?></span>
                        <span class="resumen-texto">Partidas jugadas</span>
                    </div>
                    <div class="tarjeta-resumen">
                        <span class="resumen-numero"><?php echo (int) $datos['resumen']['victorias']; ?></span>
                        <span class="resumen-texto">Victorias</span>
                    </div>
                </section>

                <!-- filtro de sala -->                <form action="index.php?controlador=C_Estadisticas&metodo=mostrarEstadisticasGrupos" method="GET" class="cabecera-seccion filtro-seccion">
                    <input type="hidden" name="controlador" value="C_Estadisticas">
                    <input type="hidden" name="metodo" value="mostrarEstadisticasGrupos">
                    <div>
                        <label for="idSala"><strong>Sala:</strong></label>
                        <select name="idSala" id="idSala" onchange="this.form.submit()">
                            <?php $partidaActual = null; ?>
                            <?php foreach ($datos['salas'] as $sala) : ?>
                                <?php if ($sala['nombrePartida'] !== $partidaActual) : ?>
                                    <?php if ($partidaActual !== null) : ?></optgroup><?php endif; ?>
                                    <optgroup label="<?php echo htmlspecialchars($sala['nombrePartida']); ?>">
                                    <?php $partidaActual = $sala['nombrePartida']; ?>
                                <?php endif; ?>
                                <option value="<?php echo (int) $sala['idSala']; ?>"<?php echo (int) $sala['idSala'] === (int) $datos['salaElegida']['idSala'] ? ' selected' : ''; ?>>
                                    Sala #<?php echo htmlspecialchars($sala['codigo']); ?> · <?php echo (int) $sala['totalTerminadas']; ?> terminadas
                                </option>
                            <?php endforeach; ?>
                            <?php if ($partidaActual !== null) : ?></optgroup><?php endif; ?>
                        </select>
                    </div>
                </form>

                <?php
                    $sala = $datos['salaElegida'];
                    $ranking = $datos['ranking'];
                    $top3 = array_slice($ranking, 0, 3);
                ?>

                <!-- podio 2º, 1º y 3º en orden visual -->
                <?php if ($top3) : ?>
                    <section class="podio-simple">
                        <?php foreach ([1, 0, 2] as $i) : ?>
                            <?php if (!isset($top3[$i])) continue; ?>
                            <?php
                                $p = $top3[$i];
                                $pos = $i + 1;
                                $soyYo = (int) $p['idJugador'] === (int) $_SESSION['id'];
                            ?>
                            <div class="podio-item podio-<?php echo $pos; ?>">
                                <?php if ($pos === 1) : ?>
                                    <span class="corona-top1" title="Número 1">👑</span>
                                <?php endif; ?>
                                <div class="perfil-avatar-cuadrado cfg-avatar cfg-avatar-grande">
                                    <?php if (!empty($p["foto"])) : ?>
                                        <img src="<?php echo htmlspecialchars($p["foto"]); ?>" alt="Avatar">
                                    <?php else : ?>
                                        <?php echo strtoupper(substr($p['Nickname'], 0, 1)); ?>
                                    <?php endif; ?>
                                </div>
                                <span class="podio-puesto"><?php echo $pos; ?>º</span>
                                <strong class="podio-puntos"><?php echo (int) $p['Puntuacion']; ?> pts</strong>
                                <span class="podio-nombre"><?php echo htmlspecialchars($p['Nickname']); ?><?php echo $soyYo ? ' (tú)' : ''; ?></span>
                            </div>
                        <?php endforeach; ?>
                    </section>
                <?php endif; ?>

                <div class="tarjeta-tabla tarjeta-ranking-tabla">
                    <p class="descripcion-tabla">
                        Partida: <strong><?php echo htmlspecialchars($sala['nombrePartida']); ?></strong>
                        &nbsp;|&nbsp; Sala: <strong>#<?php echo htmlspecialchars($sala['codigo']); ?></strong>
                        &nbsp;|&nbsp; <?php echo htmlspecialchars($sala['categoria'] ?? '-'); ?> · <?php echo htmlspecialchars($sala['dificultad'] ?? '-'); ?>
                    </p>
                    <table class="tabla-datos tabla-estadisticas">
                        <thead>
                            <tr>
                                <th>POS</th>
                                <th>AVATAR</th>
                                <th>NOMBRE</th>
                                <th>PUNTUACIÓN</th>
                                <th>TIEMPO RESTANTE</th>
                                <th>FALLOS</th>
                                <th>FECHA</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if ($ranking) : ?>
                                <?php foreach ($ranking as $i => $p) : ?>
                                    <?php
                                        $pos = $i + 1;
                                        $soyYo = (int) $p['idJugador'] === (int) $_SESSION['id'];
                                    ?>
                                    <tr class="<?php echo $pos === 1 ? 'fila-primero' : ''; ?><?php echo $soyYo ? ' fila-propia' : ''; ?>">
                                        <td><strong><?php echo $pos === 1 ? '1º 👑' : $pos . 'º'; ?></strong></td>
                                        <td>
                                            <span class="avatar-mini">
                                                <?php if (!empty($p["foto"])) : ?>
                                                    <img src="<?php echo htmlspecialchars($p["foto"]); ?>" alt="Avatar">
                                                <?php else : ?>
                                                    <?php echo strtoupper(substr($p['Nickname'], 0, 1)); ?>
                                                <?php endif; ?>
                                            </span>
                                        </td>
                                        <td><?php echo htmlspecialchars($p['Nickname']); ?><?php echo $soyYo ? ' <span class="descripcion-tabla">(tú)</span>' : ''; ?></td>
                                        <td><?php echo (int) $p['Puntuacion']; ?> pts</td>
                                        <td><?php echo (int) $p['TiempoRestante']; ?> s</td>
                                        <td><?php echo (int) $p['Fallos']; ?></td>
                                        <td><?php echo htmlspecialchars(substr($p['FechaHora'], 0, 16)); ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else : ?>
                                <tr>
                                    <td colspan="7" style="text-align: center; color: rgb(156, 149, 184);">Ningún jugador ha terminado todavía esta sala.</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>

                <!-- mejor resultado de cada grupo -->
                <div class="cabecera-seccion">
                    <div>
                        <p class="migas">MEJOR RESULTADO DE CADA GRUPO</p>
                        <h2>Mejor de cada sala</h2>
                        <p class="descripcion-tabla">Las salas que juegan la misma partida se muestran juntas para comparar los grupos.</p>
                    </div>
                </div>

                <div class="tarjeta-tabla tarjeta-ranking-tabla">
                    <table class="tabla-datos tabla-estadisticas">
                        <thead>
                            <tr>
                                <th>PARTIDA</th>
                                <th>SALA</th>
                                <th>AVATAR</th>
                                <th>MEJOR JUGADOR</th>
                                <th>PUNTUACIÓN</th>
                                <th>TIEMPO RESTANTE</th>
                                <th>FALLOS</th>
                                <th>TERMINADAS</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if ($datos['mejores']) : ?>
                                <?php $partidaActual = null; ?>
                                <?php foreach ($datos['mejores'] as $fila) : ?>
                                    <?php $esPrimeraDePartida = $fila['nombrePartida'] !== $partidaActual; ?>
                                    <?php if ($esPrimeraDePartida) : $partidaActual = $fila['nombrePartida']; endif; ?>
                                    <tr class="<?php echo $esPrimeraDePartida ? 'inicio-grupo' : ''; ?>">
                                        <td><?php echo $esPrimeraDePartida ? htmlspecialchars($fila['nombrePartida']) : ''; ?></td>
                                        <td>Sala #<?php echo htmlspecialchars($fila['codigo']); ?></td>
                                        <td>
                                            <span class="avatar-mini">
                                                <?php if (!empty($fila["fotoMejor"])) : ?>
                                                    <img src="<?php echo htmlspecialchars($fila["fotoMejor"]); ?>" alt="Avatar">
                                                <?php else : ?>
                                                    <?php echo strtoupper(substr($fila['mejorJugador'], 0, 1)); ?>
                                                <?php endif; ?>
                                            </span>
                                        </td>
                                        <td><?php echo htmlspecialchars($fila['mejorJugador']); ?></td>
                                        <td><?php echo (int) $fila['Puntuacion']; ?> pts</td>
                                        <td><?php echo (int) $fila['TiempoRestante']; ?> s</td>
                                        <td><?php echo (int) $fila['Fallos']; ?></td>
                                        <td><?php echo (int) $fila['totalTerminadas']; ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else : ?>
                                <tr>
                                    <td colspan="8" style="text-align: center; color: rgb(156, 149, 184);">Ningún jugador ha terminado todavía una partida de estas salas.</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
                <!-- resultados del jugador en cada sala -->
                <div class="cabecera-seccion">
                    <div>
                        <p class="migas">RESULTADOS POR SALA</p>
                        <h2>Mis resultados por sala</h2>
                        <p class="descripcion-tabla">Tu resultado y tu puesto en cada sala en la que has jugado.</p>
                    </div>
                </div>

                <div class="tarjeta-tabla tarjeta-ranking-tabla">
                    <table class="tabla-datos tabla-estadisticas">
                        <thead>
                            <tr>
                                <th>PARTIDA</th>
                                <th>SALA</th>
                                <th>MIS PUNTOS</th>
                                <th>MI PUESTO</th>
                                <th>TIEMPO RESTANTE</th>
                                <th>FALLOS</th>
                                <th>ESTADO</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($datos['resultados'] as $fila) : ?>
                                <?php $terminada = $fila['Estado'] === 'TERMINADA'; ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($fila['nombrePartida']); ?></td>
                                    <td>Sala #<?php echo htmlspecialchars($fila['codigo']); ?></td>
                                    <td><?php echo $terminada ? ((int) $fila['Puntuacion'] . ' pts') : '-'; ?></td>
                                    <td><?php echo $terminada ? ((int) $fila['puesto'] . 'º de ' . (int) $fila['totalTerminadas']) : '-'; ?></td>
                                    <td><?php echo $terminada ? ((int) $fila['TiempoRestante'] . ' s') : '-'; ?></td>
                                    <td><?php echo $terminada ? (int) $fila['Fallos'] : '-'; ?></td>
                                    <td><span class="estado-<?php echo $terminada ? 'terminada' : 'pausada'; ?>"><?php echo $terminada ? 'Terminada' : 'En pausa'; ?></span></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>

                <!-- partidas por salas: cuantas veces se ha lanzado cada partida y como han ido sus salas -->
                <div class="cabecera-seccion">
                    <div>
                        <p class="migas">PARTIDAS POR SALAS</p>
                        <h2>Partidas por salas</h2>
                        <p class="descripcion-tabla">Cada sala es un lanzamiento de la partida. Compara cómo han ido los distintos grupos.</p>
                    </div>
                </div>

                <div class="tarjeta-tabla tarjeta-ranking-tabla">
                    <table class="tabla-datos tabla-estadisticas">
                        <thead>
                            <tr>
                                <th>PARTIDA</th>
                                <th>SALAS LANZADAS</th>
                                <th>JUGADORES</th>
                                <th>TERMINADAS</th>
                                <th>MEDIA DE PUNTOS</th>
                                <th>MEJOR RESULTADO</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($datos['partidasPorSalas'] as $fila) : ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($fila['nombrePartida']); ?></td>
                                    <td><?php echo (int) $fila['salas']; ?></td>
                                    <td><?php echo (int) $fila['jugadores']; ?></td>
                                    <td><?php echo (int) $fila['terminadas']; ?></td>
                                    <td><?php echo $fila['mediaPuntos'] !== null ? ((int) $fila['mediaPuntos'] . ' pts') : '-'; ?></td>
                                    <td><?php echo $fila['mejorPuntos'] !== null ? ((int) $fila['mejorPuntos'] . ' pts') : '-'; ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </main>    </body>
</html>
