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
        <title>Editar Dificultad</title>
        <link rel="stylesheet" href="css/base.css">
        <link rel="icon" href="img/icono.png" type="image/png">
    </head>
    <body>
        <main class="contenedor-formulario">
            <div class="tarjeta-formulario">
                <h1>EDITAR DIFICULTAD</h1>
                <p class="subtitulo-formulario">Modifica los datos de esta dificultad</p>

                <form action="index.php?controlador=C_Dificultad&metodo=modificarDificultad" method="POST">
                    <input type="hidden" name="idDificultad" value="<?php echo (int)$datos['id_dificultad']; ?>">

                    <div class="campo-formulario">
                        <label for="cuadricula">Cuadrícula:</label>
                        <input type="text" name="cuadricula" id="cuadricula" value="<?php echo htmlspecialchars($datos['cuadricula'], ENT_QUOTES, 'UTF-8'); ?>" required>
                    </div>

                    <div class="campo-formulario">
                        <label for="tiempo">Tiempo:</label>
                        <input type="text" name="tiempo" id="tiempo" value="<?php echo htmlspecialchars($datos['tiempo'], ENT_QUOTES, 'UTF-8'); ?>" required>
                    </div>

                    <div class="botones-formulario">
                        <input type="submit" value="Guardar" class="btn-guardar">
                        <a href="index.php?controlador=C_Dificultad&metodo=listarDificultades" class="btn-volver">Volver</a>
                    </div>
                </form>
            </div>
        </main>
    </body>
</html>