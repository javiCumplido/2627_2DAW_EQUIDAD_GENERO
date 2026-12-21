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
        <title>Editar usuario</title>
        <link rel="stylesheet" href="css/base.css">
        <link rel="stylesheet" href="css/salas.css">
        <link rel="icon" href="img/icono.png" type="image/png">
    </head>
    <body>
        <main class="contenedor-formulario">
            <div class="tarjeta-formulario">
                <h1>EDITAR USUARIO</h1>
                <p class="subtitulo-formulario">Cambia el nickname o la contraseña de <?php echo htmlspecialchars($datos['usuario']['nickname'], ENT_QUOTES, 'UTF-8'); ?></p>
                <form action="index.php?controlador=C_Usuario&metodo=guardarCambiosUsuario" method="POST">
                    <input type="hidden" name="id" value="<?php echo (int) $datos['usuario']['id']; ?>">
                    <div class="campo-formulario">
                        <label for="nickname">Nickname:</label>
                        <input type="text" name="nickname" id="nickname" maxlength="15" required value="<?php echo htmlspecialchars($datos['usuario']['nickname'], ENT_QUOTES, 'UTF-8'); ?>">
                    </div>
                    <div class="campo-formulario">
                        <label for="password">Contraseña nueva (dejar vacía para no cambiarla):</label>
                        <input type="password" name="password" id="password">
                    </div>
                    <div class="botones-formulario">
                        <input type="submit" value="Guardar" class="btn-guardar">
                        <a href="index.php?controlador=C_Usuario&metodo=listarUsuarios" class="btn-volver">Volver</a>
                    </div>
                </form>
            </div>
        </main>
    </body>
</html>