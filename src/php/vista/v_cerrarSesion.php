<?php
    $urlDestino = "index.php";
?>
<!DOCTYPE html>
<html lang="es">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Operación completada</title>
        <link rel="stylesheet" href="css/estilos.css"/>
        <!-- He añadido un tiempo de espera, si el usuario no le da al boton de siguiente despues de 3 segundos se ira a esa url -->
        <meta http-equiv="refresh" content="3;url=<?php echo htmlspecialchars($urlDestino); ?>">
        <link rel="icon" href="img/icono.png" type="image/png">
    </head>
    <body>
        <main class="contenedor-formulario contenedor-login">
            <section class="tarjeta-formulario tarjeta-mensaje">
                <div class="icono-estado exito">&#10003;</div>

                <h1>Sesión cerrada correctamente</h1>
                <p class="subtitulo-formulario">
                    Operación realizada correctamente. Redirigiendo...
                </p>

                <a href="<?php echo htmlspecialchars($urlDestino); ?>" class="btn-guardar btn-bloque enlace-boton">
                    Continuar ahora
                </a>
            </section>
        </main>
    </body>
</html>