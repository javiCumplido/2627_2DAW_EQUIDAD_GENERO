<?php
    //solo permite entrar a administradores
if (($_SESSION['admin'] ?? false) !== true) {
    $_SESSION["urlVolver"] = "index.php?controlador=C_Usuario&metodo=mostrarInicioSesionAdmin";
    require __DIR__ . '/v-acceso-denegado.php';
    exit;
}
$tituloActivo = 'Partidas';
$tituloPagina = 'Partidas personalizadas';
require __DIR__ . '/cabecera-admin.php';
?>
    <main class="contenedor">
        <div class="cabecera-seccion">
            <div>
                <p class="migas">DASHBOARD / PARTIDAS</p>
                <h1>Partidas personalizadas</h1>
            </div>
            <div>
                Total: <?php echo count($datos['partidas']); ?>
            </div>
            <?php if (!$datos['esSuperAdmin']) : ?>
            <a href="index.php?controlador=C_PartidasPersonalizadas&metodo=mostrarCrearPartida" class="btn-nuevo">+ Nueva partida</a>
            <?php endif; ?>
        </div>

        <div class="tarjeta-tabla">
            <table class="tabla-datos">
                <thead>
                    <tr>
                        <th class="col-id">ID</th>
                        <th>Nombre</th>
                        <?php if ($datos['esSuperAdmin']) :
                            ?><th>Administrador</th><?php
                        endif; ?>
                        <th>Categoría</th>
                        <th>Dificultad</th>
                        <th>Cartas</th>
                        <th>Salas</th>
                        <th class="col-acciones">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($datos['partidas'])) : ?>
                        <?php foreach ($datos['partidas'] as $partida) : ?>
                            <tr>
                                <td class="col-id"><?php echo (int) $partida['id_partida_personalizada']; ?></td>
                                <td>
                                    <?php echo htmlspecialchars($partida['nombre']); ?>
                                    <div class="descripcion-tabla"><?php echo htmlspecialchars($partida['descripcion'] ?? ''); ?></div>
                                </td>
                                <?php if ($datos['esSuperAdmin']) :
                                    ?><td><?php echo htmlspecialchars($partida['nombreAdmin'] ?? '-'); ?></td><?php
                                endif; ?>
                                <td><?php echo htmlspecialchars($partida['categoria'] ?? '-'); ?></td>
                                <td><?php echo htmlspecialchars($partida['dificultad'] ?? '-'); ?></td>
                                <td><?php echo (int) $partida['totalCartas']; ?></td>
                                <td><?php echo (int) $partida['totalSalas']; ?></td>
                                <td class="col-acciones">
                                    <div class="grupo-acciones">
                                        <a href="index.php?controlador=C_PartidasPersonalizadas&metodo=mostrarEditarPartida&idPartida=<?php echo (int) $partida['id_partida_personalizada']; ?>" class="accion-btn editar">Editar</a>
                                        <a href="index.php?controlador=C_Sala&metodo=listarSalas&idPartida=<?php echo (int) $partida['id_partida_personalizada']; ?>" class="accion-btn ver">Salas</a>
                                        <form action="index.php?controlador=C_PartidasPersonalizadas&metodo=borrarPartida" method="POST"
                                              data-confirmar="¿Seguro que quieres borrar esta partida? Se borrarán también sus salas.">
                                            <input type="hidden" name="idPartida" value="<?php echo (int) $partida['id_partida_personalizada']; ?>">
                                            <button type="submit" class="accion-btn borrar">Borrar</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else : ?>
                        <tr>
                            <td colspan="<?php echo $datos['esSuperAdmin'] ? 8 : 7; ?>" class="mensaje-vacio"><?php echo $datos['esSuperAdmin'] ? 'Ningún administrador ha creado todavía una partida personalizada.' : 'No has creado ninguna partida personalizada.'; ?></td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </main>
    <script src="js/confirmar-borrado.js"></script>
</body>
</html>
