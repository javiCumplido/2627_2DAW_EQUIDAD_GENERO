<!-- la sesion ya viene iniciada desde el controlador de usuario -->
<?php
    //solo permite entrar a administradores (el contenido depende de si es superadmin o no)
if (($_SESSION['admin'] ?? false) !== true) {
    $_SESSION["urlVolver"] = "index.php?controlador=C_Usuario&metodo=mostrarInicioSesionAdmin";
    require __DIR__ . '/v-acceso-denegado.php';
    exit;
}
$esSuperAdmin = ($_SESSION['superAdmin'] ?? false) === true;
$titulo = $esSuperAdmin ? 'Administradores' : 'Jugadores';
$rolMostrado = $esSuperAdmin ? 'Admin' : 'Jugador';
$tituloActivo = 'Usuarios';
$tituloPagina = 'Listado de Usuarios';
require __DIR__ . '/cabecera-admin.php';
?>

        <main class="contenedor">
            <div class="cabecera-seccion">
                <div>
                    <p class="migas">DASHBOARD / USUARIOS / GESTIÓN DE USUARIOS</p>
                    <h1><?php echo $titulo; ?></h1>
                </div>
                <div>
                    Total: <?php echo count($datos) ?>
                </div>
                <?php if ($esSuperAdmin) : ?>
                <a href="index.php?controlador=C_Usuario&metodo=mostrarAnadirAdmin" class="btn-nuevo">+ Añadir Admin</a>
                <?php endif; ?>
            </div>

            <!-- tabla con los usuarios que este admin puede gestionar -->
            <div class="tarjeta-tabla">
                <table class="tabla-datos">
                    <thead>
                        <tr>
                            <th class="col-id">ID</th>
                            <th>Nickname</th>
                            <th>Rol</th>
                            <th class="col-acciones">Acciones</th>
                        </tr>
                    </thead>

                    <tbody>
                        <?php if (!empty($datos)) : ?>
                            <?php foreach ($datos as $fila) : ?>
                                <tr>
                                    <td class="col-id"><?php echo (int)$fila['id']; ?></td>
                                    <td><?php echo htmlspecialchars($fila['nickname']); ?></td>
                                    <td><?php echo $rolMostrado; ?></td>
                                    <td class="col-acciones">
                                        <div class="grupo-acciones">
                                            <form action="index.php?controlador=C_Usuario&metodo=borrarUsuario" method="POST" data-confirmar="¿Seguro que quieres borrar este usuario?">
                                            <input type="hidden" name="id" value="<?php echo (int) $fila['id']; ?>">
                                            <button type="submit" class="accion-btn borrar">Borrar</button>
                                        </form>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else : ?>
                            <tr>
                                <td colspan="4" class="mensaje-vacio">No hay usuarios registrados.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </main>
        <script src="js/confirmar-borrado.js"></script>
</body>
</html>
