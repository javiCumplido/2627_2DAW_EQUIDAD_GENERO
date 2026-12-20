<?php
    //solo permite entrar a administradores
if (($_SESSION['admin'] ?? false) !== true) {
    $_SESSION["urlVolver"] = "index.php?controlador=C_Usuario&metodo=mostrarInicioSesionAdmin";
    require __DIR__ . '/v_accesoDenegado.php';
    exit;
}
$tituloActivo = 'Partidas';
$tituloPagina = 'Salas de ' . $datos['partida']['nombre'];
require __DIR__ . '/_cabecera_admin.php';
?>
    <main class="contenedor">
        <div class="cabecera-seccion">
            <div>
                <p class="migas">DASHBOARD / PARTIDAS / SALAS</p>
                <h1>Salas de «<?php echo htmlspecialchars($datos['partida']['nombre']); ?>»</h1>
                <p class="descripcion-tabla"><?php echo htmlspecialchars($datos['partida']['categoria'] ?? '-'); ?> · <?php echo htmlspecialchars($datos['partida']['dificultad'] ?? '-'); ?></p>
            </div>
            <div>
                Total: <?php echo count($datos['salas']); ?>
            </div>
        </div>

        <!-- añadir una sala nueva a esta partida -->
        <div class="tarjeta-tabla">
            <form action="index.php?controlador=C_Sala&metodo=crearSala" method="POST" class="cabecera-seccion filtro-seccion">
                <input type="hidden" name="idPartida" value="<?php echo (int) $datos['partida']['idPartidaPersonalizada']; ?>">
                <button type="submit" class="btn-nuevo">+ Añadir sala a esta partida</button>
                <a href="index.php?controlador=C_PartidasPersonalizadas&metodo=mostrarListarPartidasPersonalizadas" class="btn-volver">Volver a partidas</a>
            </form>
        </div>

        <div class="tarjeta-tabla">
            <table class="tabla-datos">
                <thead>
                    <tr>
                        <th class="col-id">ID</th>
                        <th>Código</th>
                        <th>Categoría</th>
                        <th>Dificultad</th>
                        <th>Jugadores</th>
                        <th>Creada</th>
                        <th class="col-acciones">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($datos['salas'])) : ?>
                        <?php foreach ($datos['salas'] as $sala) : ?>
                            <tr>
                                <td class="col-id"><?php echo (int) $sala['idSala']; ?></td>
                                <td><span class="codigo-sala"><?php echo htmlspecialchars($sala['codigo']); ?></span></td>
                                <td><?php echo htmlspecialchars($sala['categoria'] ?? '-'); ?></td>
                                <td><?php echo htmlspecialchars($sala['dificultad'] ?? '-'); ?></td>
                                <td><?php echo (int) $sala['totalJugadores']; ?> (<?php echo (int) $sala['totalTerminadas']; ?> terminadas)</td>
                                <td><?php echo htmlspecialchars(substr($sala['fechaCreacion'], 0, 16)); ?></td>
                                <td class="col-acciones">
                                    <div class="grupo-acciones">
                                        <a href="index.php?controlador=C_Sala&metodo=mostrarSeguimiento&idSala=<?php echo (int) $sala['idSala']; ?>" class="accion-btn">Seguimiento</a>
                                        <form action="index.php?controlador=C_Sala&metodo=borrarSala" method="POST"
                                              onsubmit="return confirm('¿Seguro que quieres borrar la sala #<?php echo htmlspecialchars($sala['codigo']); ?>?');">
                                            <input type="hidden" name="idSala" value="<?php echo (int) $sala['idSala']; ?>">
                                            <button type="submit" class="accion-btn borrar">Borrar</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else : ?>
                        <tr>
                            <td colspan="7" style="text-align: center; color: rgb(156, 149, 184);">Esta partida aún no tiene salas.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </main>
</body>
</html>
