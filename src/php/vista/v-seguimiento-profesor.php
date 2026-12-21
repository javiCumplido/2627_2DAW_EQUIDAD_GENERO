<?php
    //solo permite entrar a administradores
if (($_SESSION['admin'] ?? false) !== true) {
    $_SESSION["urlVolver"] = "index.php?controlador=C_Usuario&metodo=mostrarInicioSesionAdmin";
    require __DIR__ . '/v-acceso-denegado.php';
    exit;
}
$tituloActivo = 'Salas';
$tituloPagina = 'Seguimiento de sala';
require __DIR__ . '/cabecera-admin.php';
?>
    <main class="contenedor">
        <div class="cabecera-seccion">
            <div>
                <p class="migas">DASHBOARD / SALAS / SEGUIMIENTO</p>
                <h1>Sala #<?php echo htmlspecialchars($datos['sala']['codigo']); ?></h1>
                <p>
                    Partida: <strong><?php echo htmlspecialchars($datos['sala']['nombrePartida']); ?></strong>
                    &nbsp;|&nbsp; <?php echo htmlspecialchars($datos['sala']['categoria'] ?? '-'); ?>
                    &nbsp;|&nbsp; <?php echo htmlspecialchars($datos['sala']['dificultad'] ?? '-'); ?>
                    &nbsp;|&nbsp; <?php echo (int) $datos['sala']['tiempo']; ?> s
                </p>
            </div>
            <div>
                Jugadores: <?php echo count($datos['historial']); ?>
            </div>
            <a href="index.php?controlador=C_Sala&metodo=listarSalas&idPartida=<?php echo (int) $datos['sala']['id_partida_personalizada']; ?>" class="btn-volver">Volver a las salas</a>
        </div>

        <div class="tarjeta-tabla">
            <table class="tabla-datos">
                <thead>
                    <tr>
                        <th class="col-id">ID</th>
                        <th>Jugador</th>
                        <th class="col-estado">Estado</th>
                        <th>Puntos</th>
                        <th>Tiempo restante</th>
                        <th>Fallos</th>
                        <th>Fecha</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($datos['historial'])) : ?>
                        <?php foreach ($datos['historial'] as $fila) : ?>
                            <tr>
                                <td class="col-id"><?php echo (int) $fila['id_partida']; ?></td>
                                <td><?php echo htmlspecialchars($fila['nickname']); ?></td>
                                <td class="col-estado">
                                    <span class="badge-estado<?php echo $fila['estado'] === 'TERMINADA' ? '-jugando' : ''; ?>">
                                        <?php echo $fila['estado'] === 'TERMINADA' ? 'Terminada' : 'Jugando'; ?>
                                    </span>
                                </td>
                                <td><?php echo (int) $fila['puntuacion']; ?></td>
                                <td><?php echo (int) $fila['tiempo_restante']; ?> s</td>
                                <td><?php echo (int) $fila['fallos']; ?></td>
                                <td><?php echo htmlspecialchars($fila['fecha_hora']); ?></td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else : ?>
                        <tr>
                            <td colspan="7" class="mensaje-vacio">Todavía no se ha unido ningún jugador a esta sala.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </main>
</body>
</html>
