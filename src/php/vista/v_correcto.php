<!DOCTYPE html>
<html lang="es">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Operación completada</title>
        <link rel="stylesheet" href="css/estilos.css"/>
        <!-- He añadido un tiempo de espera, si el usuario no le da al boton de siguiente despues de 3 segundos se ira a esa url -->
        <meta http-equiv="refresh" content="3;url=index.php?controlador=C_Sala&metodo=mostrarPerfil2">
        <link rel="icon" href="img/icono.png" type="image/png">
    </head>
    <body>
        <main class="contenedor-formulario contenedor-login">
            <section class="tarjeta-formulario tarjeta-mensaje">
                <div class="icono-estado exito">&#10003;</div>

                <h1>¡Todo listo!</h1>
                <p class="subtitulo-formulario">
                    <?php
                        if(!empty($_SESSION["mensaje"])){
                            echo $_SESSION["mensaje"];
                            unset($_SESSION["mensaje"]);
                        }else{
                            echo "Operación realizada correctamente. Redirigiendo al inicio...";
                        }
                    ?>
                </p>

                <a href="index.php?controlador=C_Sala&metodo=mostrarPerfil2" class="btn-guardar btn-bloque enlace-boton">
                    Ir al inicio ahora
                </a>
            </section>
        </main>
    </body>
</html>