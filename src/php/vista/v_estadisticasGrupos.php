<?php
    //solo permite entrar a administradores
if (($_SESSION['admin'] ?? false) !== true) {
    $_SESSION["urlVolver"] = "index.php?controlador=C_Usuario&metodo=mostrarInicioSesionAdmin";
    require __DIR__ . '/v_accesoDenegado.php';
    exit;
}
$tituloActivo = 'Estadisticas';
$tituloPagina = 'Estadísticas de grupos';
require __DIR__ . '/_cabecera_admin.php';
?>
    <main class="contenedor">
        <div class="cabecera-seccion">
            <div>
                <p class="migas">DASHBOARD / ESTADÍSTICAS</p>
                <h1>Estadísticas de grupos</h1>
            </div>
        </div>

        <!-- 1: ranking por sala -->
        <section class="cabecera-seccion">
            <div>
                <h2>Ranking por sala</h2>
                <p class="descripcion-tabla">Resultados de los jugadores de una sala ordenados por puntuación. Cada vez que lanzas el juego se crea una sala nueva.</p>
            </div>
        </section>

        <?php if (empty($datos['salas'])) : ?>
            <div class="tarjeta-tabla">
                <p style="text-align: center; color: rgb(156, 149, 184);">Todavía no hay salas. Crea una partida y añádele una sala para ver estadísticas.</p>
            </div>
        <?php else : ?>
            <div class="tarjeta-tabla">
                <form action="index.php?controlador=C_Estadisticas&metodo=mostrarEstadisticasGrupos" method="GET" class="cabecera-seccion">
                    <input type="hidden" name="controlador" value="C_Estadisticas">
                    <input type="hidden" name="metodo" value="mostrarEstadisticasGrupos">
                    <div>
                        <label for="idSala"><strong>Sala:</strong></label>
                        <select name="idSala" id="idSala" onchange="this.form.submit()">
                            <?php $partidaActual = null; ?>
                            <?php foreach ($datos['salas'] as $sala) : ?>
                                <?php $nombrePartida = $sala['nombrePartida'] . ($datos['esSuperAdmin'] ? ' (' . ($sala['nombreAdmin'] ?? '') . ')' : ''); ?>
                                <?php if ($nombrePartida !== $partidaActual) : ?>
                                    <?php if ($partidaActual !== null) : ?></optgroup><?php endif; ?>
                                    <optgroup label="<?php echo htmlspecialchars($nombrePartida); ?>">
                                    <?php $partidaActual = $nombrePartida; ?>
                                <?php endif; ?>
                                <option value="<?php echo (int) $sala['idSala']; ?>"<?php echo (int) $sala['idSala'] === (int) $datos['salaElegida']['idSala'] ? ' selected' : ''; ?>>
                                    Sala #<?php echo htmlspecialchars($sala['codigo']); ?> · <?php echo (int) $sala['totalTerminadas']; ?> terminadas · <?php echo htmlspecialchars(substr($sala['fechaCreacion'], 0, 16)); ?>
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
                                <tr<?php echo $posicion === 0 ? ' class="ganador-ranking"' : ''; ?>>
                                    <td class="col-id"><?php echo $posicion === 0 ? '🏆 1' : (string) ($posicion + 1); ?></td>
                                    <td><?php echo htmlspecialchars($fila['Nickname']); ?><?php echo $posicion === 0 ? ' <span class="descripcion-tabla">(ganador)</span>' : ''; ?></td>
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
                    <p class="descripcion-tabla">De cada sala, el mejor resultado obtenido. Las salas que juegan la misma partida personalizada se muestran juntas para comparar los grupos.</p>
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
                                <tr<?php echo $esPrimeraDePartida ? ' class="inicio-grupo"' : ''; ?>>
                                    <td>
                                        <?php if ($esPrimeraDePartida) : ?>
                                            <?php echo htmlspecialchars($fila['nombrePartida']); ?>
                                        <?php endif; ?>
                                    </td>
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
