<?php
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
    $urlDestino =$_SESSION['urlDestino'] ?? 'index.php';
    $mensaje =$_SESSION["mensaje"] ?? "Operación realizada correctamente. Redirigiendo...";
    unset($_SESSION["mensaje"]);
?>
<!DOCTYPE html>
<html lang="es">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Operación completada</title>
        <link rel="stylesheet" href="css/base.css">
        <link rel="icon" href="img/icono.png" type="image/png">
    </head>
    <body>
        <main class="contenedor-formulario contenedor-login">
            <section class="tarjeta-formulario tarjeta-mensaje">
                <div class="icono-estado exito">&#10003;</div>

                <h1>¡Todo listo!</h1>
                <p class="subtitulo-formulario">
                    <?php echo htmlspecialchars($mensaje, ENT_QUOTES, 'UTF-8'); ?>
                </p>

                <a id="btn-continuar" href="<?php echo htmlspecialchars($urlDestino, ENT_QUOTES, 'UTF-8'); ?>" class="btn-guardar btn-bloque enlace-boton">
                    Continuar ahora
                </a>
            </section>
        </main>

        <script>
            setTimeout(() => {
                const btn = document.getElementById("btn-continuar");
                if (btn) btn.click();
            }, 3000);
        </script>
    </body>
</html>