<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
    //solo permite el acceso a administradores
if (($_SESSION['admin'] ?? false) !== true) {
    $_SESSION["urlVolver"] = "index.php?controlador=C_Usuario&metodo=mostrarHomeUsuario";
    require __DIR__ . '/v_accesoDenegado.php';
    exit;
}
?>
<!DOCTYPE html>
<html lang="es">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>DASHBOARD - Categorías</title>
        <link rel="stylesheet" href="../css/base.css">
        <link rel="stylesheet" href="../css/portada.css">
        <link rel="icon" href="img/icono.png" type="image/png">
    </head>
    <body>
        <header>
            <div id="Icono">
                <a href="index.php?controlador=C_Cartas&metodo=inicio">
                    <img src="img/Logotipo.png" alt="Logotipo Memory Equidad">
                </a>
            </div>

            <nav id="Botones">
                <div class="btn">
                    <a href="index.php?controlador=C_PartidasPersonalizadas&metodo=mostrarListarPartidasPersonalizadas" class="activo">Partidas</a>
                </div>
                <div class="btn">
                    <a href="index.php?controlador=C_Usuario&metodo=listarUsuarios">Usuarios</a>
                </div>
                <div class="btn">
                    <a href="index.php?controlador=C_Cartas&metodo=inicio" class="activo">Categorías</a>
                </div>
                <div class="btn">
                    <a href="index.php?controlador=C_Dificultad&metodo=listarDificultades">Dificultades</a>
                </div>
            </nav>

            <div class="acciones-auth">
                <div id="Perfil">
                    <?php echo htmlspecialchars($_SESSION["nickname"] ?? "Invitado"); ?>
                </div>
                <a href="index.php?controlador=C_Usuario&metodo=cerrarSesion" class="btn-auth-login">➜]</a>
            </div>
        </header>

        <hr id="Linea-Separadora">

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
                                    <td class="col-id"><?php echo (int)$fila['idCategoria']; ?></td>
                                    <td><?php echo htmlspecialchars($fila['Nombre']); ?></td>
                                    <td class="col-acciones">
                                        <div class="grupo-acciones">
                                            <a href="index.php?controlador=C_Cartas&metodo=verCartasCategoria&id=<?php echo (int)$fila['idCategoria']; ?>" class="accion-btn ver">Ver Cartas</a>
                                            <a href="index.php?controlador=C_Cartas&metodo=v_editarCategoria&id=<?php echo (int)$fila['idCategoria']; ?>" class="accion-btn editar">Editar</a>
                                            <a href="index.php?controlador=C_Cartas&metodo=borrarCategoria&id=<?php echo (int)$fila['idCategoria']; ?>" class="accion-btn borrar" onclick="return confirm('¿Seguro que quieres borrar esta categoría?');">Borrar</a>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else : ?>
                            <tr>
                                <td colspan="3" style="text-align: center; color: rgb(156, 149, 184);">No hay categorías creadas todavía.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </main>
    </body>
</html>
