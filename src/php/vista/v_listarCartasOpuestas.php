<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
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
        <title>Listado de Cartas Opuestas</title>
        <link rel="stylesheet" href="css/base.css">
        <link rel="icon" href="img/icono.png" type="image/png">
    </head>
    <body>
        <header>
            <div id="Icono">
                <a href="index.php?controlador=C_Cartas&metodo=inicio"><img src="img/Logotipo.png" alt="Logotipo Memory Equidad"></a>
            </div>

            <nav id="Botones">
                <div class="btn">
                    <a href="index.php?controlador=C_PartidasPersonalizadas&metodo=mostrarListarPartidasPersonalizadas">Partidas</a>
                </div>
                <div class="btn">
                    <a href="index.php?controlador=C_Usuario&metodo=listarUsuarios">Usuarios</a>
                </div>
                <div class="btn">
                    <a href="index.php?controlador=C_Cartas&metodo=inicio">Categorías</a>
                </div>
                <div class="btn">
                    <a href="index.php?controlador=C_Dificultad&metodo=listarDificultades" class="activo">Dificultades</a>
                </div>
            </nav>

            <div class="acciones-auth">
                <div id="Perfil">
                    <?php echo htmlspecialchars($_SESSION["nickname"] ?? "Invitado", ENT_QUOTES, 'UTF-8'); ?>
                </div>
                <a href="index.php?controlador=C_Usuario&metodo=cerrarSesion" class="btn-auth-login">➜]</a>
            </div>
        </header>

        <hr id="Linea-Separadora">

        <main class="contenedor">
            <div class="cabecera-seccion">
                <div>
                    <p class="migas">DASHBOARD / CATEGORÍAS / CARTAS / GESTIÓN DE OPUESTAS</p>
                    <h1>Cartas Opuestas</h1>
                </div>
                <div>
                    Total: <?php echo count($datos); ?>
                </div>
                <a href="index.php?controlador=C_Cartas&metodo=listarCartas" class="btn-nuevo">+ Añadir Carta Opuesta</a>
            </div>

            <div class="tarjeta-tabla">
                <table class="tabla-datos">
                    <thead>
                        <tr>
                            <th class="col-id">ID</th>
                            <th>Nombre</th>
                            <th>Mensaje</th>
                            <th>Foto</th>
                            <th class="col-acciones">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($datos as $fila) : ?>
                            <tr>
                                <td class="col-id"><?php echo (int)$fila['id_carta_opuesta']; ?></td>
                                <td><?php echo htmlspecialchars($fila['nombre'], ENT_QUOTES, 'UTF-8'); ?></td>
                                <td><?php echo htmlspecialchars($fila['mensaje'], ENT_QUOTES, 'UTF-8'); ?></td>
                                <td><?php echo htmlspecialchars($fila['foto'], ENT_QUOTES, 'UTF-8'); ?></td>
                                <td class="col-acciones">
                                    <div class="grupo-acciones">
                                        <a href="index.php?controlador=C_Cartas&metodo=v_editarCartaOpuesta&id=<?php echo (int)$fila['id_carta_opuesta']; ?>" class="accion-btn editar">Editar</a>
                                        <form action="index.php?controlador=C_Cartas&metodo=borrarCartaOpuesta" method="POST" class="form-borrar" data-confirmar="¿Seguro que quieres borrar esta carta opuesta?">
                                              <input type="hidden" name="id" value="<?php echo (int) $fila['id_carta_opuesta']; ?>">
                                              <button type="submit" class="accion-btn borrar">Borrar</button>
                                            </form>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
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