<!DOCTYPE html>
<html lang="es">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Error</title>
        <link rel="stylesheet" href="css/estilos.css"/>
        <link rel="icon" href="img/icono.png" type="image/png">
    </head>
    <body>
        <main class="contenedor-formulario contenedor-login">
            <section class="tarjeta-formulario tarjeta-mensaje">
                <div class="icono-estado error">!</div>

                <h1>Algo ha salido mal</h1>
                <p class="subtitulo-formulario">
                    <?php
                        //muestra el error guardado en sesion y luego lo limpia
                        if(!empty($_SESSION["error"])){
                            echo $_SESSION["error"];
                            unset($_SESSION["error"]);
                        }else{
                            echo "No se ha podido completar la acción.";
                        }
                    ?>
                </p>

                <?php
                    //recoge la url de retorno desde la sesion y la limpia
                    $urlVolver = $_SESSION["urlVolver"] ?? "index.php?controlador=C_Usuario&metodo=mostrarInicioSesionJugador";
                    unset($_SESSION["urlVolver"]);
                ?>
                <a href="<?php echo $urlVolver; ?>" class="btn-guardar btn-bloque enlace-boton">
                    Volver a intentarlo
                </a>
            </section>
        </main>
    </body>
</html>