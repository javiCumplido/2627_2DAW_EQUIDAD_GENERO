<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
    //solo permite el acceso a administradores
if (($_SESSION['admin'] ?? false) !== true) {
    $_SESSION["urlVolver"] = "index.php?controlador=C_Usuario&metodo=mostrarHomeUsuario";
    require __DIR__ . '/v-acceso-denegado.php';
    exit;
}
$tituloActivo = 'Categorias';
$tituloPagina = 'DASHBOARD - Categorías';
require __DIR__ . '/cabecera-admin.php';
?>

        <main class="contenedor">
            <div class="cabecera-seccion">
                <div>
                    <p class="migas">DASHBOARD / INICIO / GESTIÓN DE CATEGORÍAS</p>
                    <h1>Categorías de Juego</h1>
                </div>
                <div>
                    Total: <?php echo count($datos) ?>
                </div>
                <a href="index.php?controlador=C_Cartas&metodo=v_guardarCategoria" class="btn-nuevo">+ Añadir Categoría</a>
            </div>

            <!-- tabla con el listado de categorias y sus botones de accion -->
            <div class="tarjeta-tabla">
                <table class="tabla-datos">
                    <thead>
                        <tr>
                            <th class="col-id">ID</th>
                            <th>Categoría</th>
                            <th class="col-acciones">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!empty($datos)) : ?>
                            <?php foreach ($datos as $fila) : ?>
                                <tr>
                                    <td class="col-id"><?php echo (int)$fila['id_categoria']; ?></td>
                                    <td><?php echo htmlspecialchars($fila['nombre']); ?></td>
                                    <td class="col-acciones">
                                        <div class="grupo-acciones">
                                            <a href="index.php?controlador=C_Cartas&metodo=verCartasCategoria&id=<?php echo (int)$fila['id_categoria']; ?>" class="accion-btn ver">Ver Cartas</a>
                                            <a href="index.php?controlador=C_Cartas&metodo=v_editarCategoria&id=<?php echo (int)$fila['id_categoria']; ?>" class="accion-btn editar">Editar</a>
                                            <form action="index.php?controlador=C_Cartas&metodo=borrarCategoria" method="POST" data-confirmar="¿Seguro que quieres borrar esta categoría?">
                                            <input type="hidden" name="id" value="<?php echo (int) $fila['id_categoria']; ?>">
                                            <button type="submit" class="accion-btn borrar">Borrar</button>
                                        </form>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else : ?>
                            <tr>
                                <td colspan="3" class="mensaje-vacio">No hay categorías creadas todavía.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </main>
        <script src="js/confirmar-borrado.js"></script>
</body>
</html>
