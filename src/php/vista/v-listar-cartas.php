<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
    //solo permite entrar a administradores
if (($_SESSION['admin'] ?? false) !== true) {
    $_SESSION["urlVolver"] = "index.php?controlador=C_Usuario&metodo=mostrarHomeUsuario";
    require __DIR__ . '/v-acceso-denegado.php';
    exit;
}
$tituloActivo = 'Categorias';
$tituloPagina = 'Listado de Cartas';
require __DIR__ . '/cabecera-admin.php';
?>

        <main class="contenedor">
            <div class="cabecera-seccion">
                <div>
                    <p class="migas">DASHBOARD / CATEGORÍAS / GESTIÓN DE CARTAS</p>
                    <h1>Cartas de la Categoría</h1>
                </div>
                <div>
                    Total: <?php echo count($datos) ?>
                </div>
                <a href="index.php?controlador=C_Cartas&metodo=listarCategorias" class="btn-nuevo">+ Añadir Carta</a>
            </div>

            <!-- tabla con las cartas normales y sus acciones -->
            <div class="tarjeta-tabla">
                <table class="tabla-datos">
                    <thead>
                        <tr>
                            <th class="col-id">ID</th>
                            <th>Nombre</th>
                            <th>Mensaje</th>
                            <th>Foto</th>
                            <th class="col-acciones" colspan="3">Acciones</th>
                        </tr>
                    </thead>

                    <tbody>
                        <?php if (!empty($datos)) : ?>
                            <?php foreach ($datos as $fila) : ?>
                            <tr>
                                <td class="col-id"><?php echo (int) $fila['id_carta']; ?></td>
                                <td><?php echo htmlspecialchars($fila['nombre']); ?></td>
                                <td><?php echo htmlspecialchars($fila['mensaje']); ?></td>
                                <td><?php echo htmlspecialchars($fila['foto']); ?></td>
                                <td class="col-acciones">
                                    <div class="grupo-acciones">
                                        <a href="index.php?controlador=C_Cartas&metodo=v_editarCarta&id=<?php echo (int) $fila['id_carta']; ?>" class="accion-btn editar">Editar</a>
                                        <form action="index.php?controlador=C_Cartas&metodo=borrarCarta" method="POST" data-confirmar="¿Seguro que quieres borrar esta carta?">
                                            <input type="hidden" name="id" value="<?php echo (int) $fila['id_carta']; ?>">
                                            <button type="submit" class="accion-btn borrar">Borrar</button>
                                        </form>
                                        <a href="index.php?controlador=C_Cartas&metodo=verCartasOpuestas&id=<?php echo (int) $fila['id_carta']; ?>" class="accion-btn ver">Ver Opuestas</a>
                                    </div>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        <?php else : ?>
                            <tr><td colspan="5" class="mensaje-vacio">Esta categoría todavía no tiene cartas.</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>

            <div class="botones-formulario">
                <a href="index.php?controlador=C_Cartas&metodo=inicio" class="btn-volver">Volver a Categorías</a>
            </div>
        </main>
        <script src="js/confirmar-borrado.js"></script>
</body>
</html>
