<?php
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
    $urlVolver =$_SESSION["urlVolver"] ?? "index.php?controlador=C_Usuario&metodo=mostrarHomeUsuario";
    unset($_SESSION["urlVolver"]);
?>
<!DOCTYPE html>
<html lang="es">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Acceso restringido</title>
        <link rel="stylesheet" href="css/base.css">
        <link rel="icon" href="img/icono.png" type="image/png">
    </head>
    <body>
        <main class="contenedor-formulario contenedor-login">
            <section class="tarjeta-formulario tarjeta-mensaje">
                <div class="icono-estado error">&#9940;</div>

                <h1>Acceso restringido</h1>
                <p class="subtitulo-formulario">
                    No tienes permisos para acceder a esta página.
                </p>

                <a href="<?php echo htmlspecialchars($urlVolver, ENT_QUOTES, 'UTF-8'); ?>" class="btn-guardar btn-bloque enlace-boton">
                    Volver al inicio
                </a>
            </section>
        </main>
    </body>
</html>