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
        <title>Nuevo usuario</title>
        <link rel="stylesheet" href="css/base.css">
        <link rel="stylesheet" href="css/salas.css">
        <link rel="icon" href="img/icono.png" type="image/png">
    </head>
    <body>
        <main class="contenedor-formulario">
            <div class="tarjeta-formulario">
                <h1>NUEVO USUARIO</h1>
                <p class="subtitulo-formulario">Introduce los datos del usuario que quieres dar de alta</p>
                <form action="index.php?controlador=C_Usuario&metodo=guardarUsuario" method="POST">
                    <div class="campo-formulario">
                        <label for="nickname">Nickname:</label>
                        <input type="text" name="nickname" id="nickname" maxlength="15" required>
                    </div>
                    <div class="campo-formulario">
                        <label for="password">Contraseña:</label>
                        <input type="password" name="password" id="password" required>
                    </div>
                    <?php if (!empty($datos['esSuperAdmin'])) : ?>
                    <div class="campo-formulario">
                        <label for="rol">Tipo de usuario:</label>
                        <select name="rol" id="rol" required>
                            <option value="jugador">Jugador</option>
                            <option value="admin">Administrador</option>
                        </select>
                    </div>
                    <?php endif; ?>
                    <div class="botones-formulario">
                        <input type="submit" value="Guardar" class="btn-guardar">
                        <a href="index.php?controlador=C_Usuario&metodo=listarUsuarios" class="btn-volver">Volver</a>
                    </div>
                </form>
            </div>
        </main>
    </body>
</html>