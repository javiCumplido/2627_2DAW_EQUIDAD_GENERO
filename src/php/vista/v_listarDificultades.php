<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
    //solo permite entrar a administradores
if (($_SESSION['admin'] ?? false) !== true) {
    $_SESSION["urlVolver"] = "index.php?controlador=C_Usuario&metodo=mostrarHomeUsuario";
    require __DIR__ . '/v_accesoDenegado.php';
    exit;
}
$tituloActivo = 'Dificultades';
$tituloPagina = 'Listado de Dificultades';
require __DIR__ . '/_cabecera_admin.php';
?>

        <main class="contenedor">
            <div class="cabecera-seccion">
                <div>
                    <p class="migas">DASHBOARD / DIFICULTADES / GESTIÓN DE DIFICULTADES</p>
                    <h1>Dificultades</h1>
                </div>
                <div>
                    Total: <?php echo count($datos) ?>
                </div>
            </div>

            <!-- tabla con las dificultades configuradas -->
            <div class="tarjeta-tabla">
                <table class="tabla-datos">
                    <thead>
                        <tr>
                            <th class="col-id">ID</th>
                            <th>Dificultad</th>
                            <th>Cuadrícula</th>
                            <th>Tiempo</th>
                            <th class="col-acciones">Acciones</th>
                        </tr>
                    </thead>

                    <tbody>
                        <?php if (!empty($datos)) : ?>
                            <?php foreach ($datos as $fila) : ?>
                                <tr>
                                    <td class="col-id"><?php echo (int)$fila['idDificultad']; ?></td>
                                    <td><?php echo htmlspecialchars($fila['Nombre']); ?></td>
                                    <td><?php echo htmlspecialchars($fila['Cuadricula']); ?></td>
                                    <td><?php echo htmlspecialchars($fila['Tiempo']); ?></td>
                                    <td class="col-acciones">
                                        <div class="grupo-acciones">
                                            <a href="index.php?controlador=C_Dificultad&metodo=v_modificarDificultad&id=<?php echo (int)$fila['idDificultad']; ?>" class="accion-btn editar">Editar</a>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else : ?>
                            <tr>
                                <td colspan="5" style="text-align: center; color: rgb(156, 149, 184);">No hay dificultades configuradas.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </main>
    </body>
</html>
