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

        <main class="contenedor">
            <div class="cabecera-seccion">
                <div>
                    <p class="migas">ESTADÍSTICAS / GRUPOS</p>
                    <h1>Estadísticas de grupos</h1>
                    <p class="descripcion-tabla">Cada vez que un profesor lanza un juego se crea una sala. Aquí tienes los resultados de los grupos en los que has jugado.</p>
                </div>
            </div>

            <?php if (empty($datos['salas'])) : ?>
                <div class="tarjeta-tabla">
                    <p style="text-align: center; color: rgb(156, 149, 184);">Todavía no has jugado en ninguna sala. Únete con un código desde el panel.</p>
                </div>
            <?php else : ?>
                <!-- 1: ranking por sala -->
                <section class="cabecera-seccion">
                    <div>
                        <h2>Ranking por sala</h2>
                        <p class="descripcion-tabla">Resultados de todos los jugadores de la sala, ordenados por puntuación.</p>
                    </div>
                </section>

                <div class="tarjeta-tabla">
                    <form action="index.php?controlador=C_Estadisticas&metodo=mostrarEstadisticasGrupos" method="GET" class="cabecera-seccion filtro-seccion">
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
                </div>

                <div class="tarjeta-tabla">
                    <?php $sala = $datos['salaElegida']; ?>
                    <p class="descripcion-tabla">
                        Partida: <strong><?php echo htmlspecialchars($sala['nombrePartida']); ?></strong>
                        &nbsp;|&nbsp; Sala: <strong>#<?php echo htmlspecialchars($sala['codigo']); ?></strong>
                        &nbsp;|&nbsp; <?php echo htmlspecialchars($sala['categoria'] ?? '-'); ?> · <?php echo htmlspecialchars($sala['dificultad'] ?? '-'); ?>
                        &nbsp;|&nbsp; Jugadores que la terminaron: <strong><?php echo count($datos['ranking']); ?></strong>
                    </p>
                    <table class="tabla-datos">
                        <thead>
                            <tr>
                                <th class="col-id">Puesto</th>
                                <th>Jugador</th>
                                <th>Puntos</th>
                                <th>Tiempo restante</th>
                                <th>Fallos</th>
                                <th>Fecha</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (!empty($datos['ranking'])) : ?>
                                <?php foreach ($datos['ranking'] as $posicion => $fila) : ?>
                                    <?php $soyYo = (int) $fila['idJugador'] === (int) $_SESSION['id']; ?>
                                    <tr class="<?php echo $posicion === 0 ? 'ganador-ranking' : ''; ?><?php echo $soyYo ? ' fila-propia' : ''; ?>">
                                        <td class="col-id"><?php echo $posicion === 0 ? '🏆 1' : (string) ($posicion + 1); ?></td>
                                        <td><?php echo htmlspecialchars($fila['Nickname']); ?><?php echo $soyYo ? ' <span class="descripcion-tabla">(tú)</span>' : ''; ?></td>
                                        <td><?php echo (int) $fila['Puntuacion']; ?></td>
                                        <td><?php echo (int) $fila['TiempoRestante']; ?> s</td>
                                        <td><?php echo (int) $fila['Fallos']; ?></td>
                                        <td><?php echo htmlspecialchars(substr($fila['FechaHora'], 0, 16)); ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else : ?>
                                <tr>
                                    <td colspan="6" style="text-align: center; color: rgb(156, 149, 184);">Ningún jugador ha terminado todavía esta sala.</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>

                <!-- 2: mejor resultado de cada grupo -->
                <section class="cabecera-seccion">
                    <div>
                        <h2>Mejor resultado de cada grupo</h2>
                        <p class="descripcion-tabla">De cada sala en la que has jugado, el mejor resultado obtenido. Las salas de la misma partida se muestran juntas para comparar los grupos.</p>
                    </div>
                </section>

                <div class="tarjeta-tabla">
                    <table class="tabla-datos">
                        <thead>
                            <tr>
                                <th>Partida personalizada</th>
                                <th>Sala</th>
                                <th>Mejor jugador</th>
                                <th>Puntos</th>
                                <th>Tiempo restante</th>
                                <th>Fallos</th>
                                <th>Terminadas</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (!empty($datos['mejores'])) : ?>
                                <?php $partidaActual = null; ?>
                                <?php foreach ($datos['mejores'] as $fila) : ?>
                                    <?php
                                    $esPrimeraDePartida = $fila['nombrePartida'] !== $partidaActual;
                                    if ($esPrimeraDePartida) {
                                        $partidaActual = $fila['nombrePartida'];
                                    }
                                    ?>
                                    <tr class="<?php echo $esPrimeraDePartida ? 'inicio-grupo' : ''; ?>">
                                        <td><?php echo $esPrimeraDePartida ? htmlspecialchars($fila['nombrePartida']) : ''; ?></td>
                                        <td>Sala #<?php echo htmlspecialchars($fila['codigo']); ?></td>
                                        <td><?php echo htmlspecialchars($fila['mejorJugador']); ?></td>
                                        <td><?php echo (int) $fila['Puntuacion']; ?></td>
                                        <td><?php echo (int) $fila['TiempoRestante']; ?> s</td>
                                        <td><?php echo (int) $fila['Fallos']; ?></td>
                                        <td><?php echo (int) $fila['totalTerminadas']; ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else : ?>
                                <tr>
                                    <td colspan="7" style="text-align: center; color: rgb(156, 149, 184);">Ningún jugador ha terminado todavía una partida de estas salas.</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </main>
    </body>
</html>
