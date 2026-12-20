<?php
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
    $mensajeError =$_SESSION["error"] ?? "No se ha podido completar la acción.";
    unset($_SESSION["error"]);

    $urlVolver =$_SESSION["urlVolver"] ?? "index.php?controlador=C_Usuario&metodo=mostrarInicioSesionJugador";
    unset($_SESSION["urlVolver"]);
?>
<!DOCTYPE html>
<html lang="es">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Error</title>
        <link rel="stylesheet" href="css/base.css">
        <link rel="icon" href="img/icono.png" type="image/png">
    </head>
    <body>
        <main class="contenedor-formulario contenedor-login">
            <section class="tarjeta-formulario tarjeta-mensaje">
                <div class="icono-estado error">!</div>

                <h1>Algo ha salido mal</h1>
                <p class="subtitulo-formulario">
                    <?php echo htmlspecialchars($mensajeError, ENT_QUOTES, 'UTF-8'); ?>
                </p>

                <a href="<?php echo htmlspecialchars($urlVolver, ENT_QUOTES, 'UTF-8'); ?>" class="btn-guardar btn-bloque enlace-boton">
                    Volver a intentarlo
                </a>
            </section>
        </main>
    </body>
</html>